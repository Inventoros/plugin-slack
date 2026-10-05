<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack;

use Illuminate\Console\Application as Artisan;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Route;
use Inventoros\Plugins\Slack\Console\FlushCommand;
use Inventoros\Plugins\Slack\Console\PruneCommand;
use Inventoros\Plugins\Slack\Events\HookListeners;
use Inventoros\Plugins\Slack\Http\Controllers\ActionsController;
use Inventoros\Plugins\Slack\Http\Controllers\InteractionController;
use Inventoros\Plugins\Slack\Http\Controllers\PageProps;
use Inventoros\Plugins\Slack\Notify\Formatter;
use Inventoros\Plugins\Slack\Notify\Transport;
use Inventoros\Plugins\Slack\Slack\BlockKitFormatter;
use Inventoros\Plugins\Slack\Slack\SlackTransport;
use Inventoros\Plugins\Slack\Support\Permissions;

/**
 * Everything the plugin registers with Inventoros, in one place.
 *
 * Called once per application by the closure Plugin.php returns. Nothing here
 * may query the database at registration time: this runs on every request,
 * and before the installer has created any tables.
 */
final class SlackPlugin
{
    public const SLUG = 'slack';

    /**
     * Prefix of every route name the plugin registers (core never uses plg.*).
     */
    public const ROUTE = 'plg.'.self::SLUG.'.';

    /**
     * URI of the plugin's pages and web routes (core never uses /p/).
     */
    public const URI = 'p/'.self::SLUG;

    /**
     * @param  array<string, mixed>  $manifest
     */
    public function __construct(
        private readonly string $slug,
        private readonly array $manifest,
        private readonly string $path,
    ) {}

    public function register(): void
    {
        $this->registerTranslations();
        $this->registerBindings();
        $this->registerPermissions();
        $this->registerRoutes();
        $this->registerPages();
        $this->registerNavigation();
        HookListeners::register();
        $this->registerCommands();
        $this->registerSchedule();
    }

    /**
     * Server strings (Slack messages, flash messages) live in
     * lang/{locale}/messages.php: __('slack::messages.key').
     */
    private function registerTranslations(): void
    {
        app('translator')->addNamespace(self::SLUG, $this->path.'/lang');
    }

    /**
     * The chat-specific halves of the Notify layer.
     */
    private function registerBindings(): void
    {
        app()->bind(Formatter::class, BlockKitFormatter::class);
        app()->bind(Transport::class, SlackTransport::class);
    }

    private function registerPermissions(): void
    {
        if (! Permissions::canRegister()) {
            return;
        }

        foreach (Permissions::definitions() as $name => [$label, $description]) {
            register_permission($name, $label, $description, 'Slack');
        }
    }

    /**
     * Writes are web-group routes under /p/slack/actions (session, CSRF,
     * two-factor), never on a URI a page uses. Slack's interactivity
     * requests come to /webhooks/plugins/slack/interactions/{connection},
     * outside the web group (no session, no CSRF): the Slack signature is
     * the authentication there. That address is the one 1.0.0 showed, so
     * the Request URL already saved in a Slack app keeps working.
     */
    private function registerRoutes(): void
    {
        Route::middleware(['web', 'auth', 'throttle:120,1'])
            ->prefix(self::URI.'/actions')
            ->name(self::ROUTE.'actions.')
            ->group(function (): void {
                Route::post('connections', [ActionsController::class, 'storeConnection'])->name('connections.store');
                Route::put('connections/{connection}', [ActionsController::class, 'updateConnection'])->whereNumber('connection')->name('connections.update');
                Route::delete('connections/{connection}', [ActionsController::class, 'destroyConnection'])->whereNumber('connection')->name('connections.destroy');
                Route::post('connections/{connection}/verify', [ActionsController::class, 'verifyConnection'])->whereNumber('connection')->name('connections.verify');

                Route::post('channels', [ActionsController::class, 'storeChannel'])->name('channels.store');
                Route::put('channels/{channel}', [ActionsController::class, 'updateChannel'])->whereNumber('channel')->name('channels.update');
                Route::delete('channels/{channel}', [ActionsController::class, 'destroyChannel'])->whereNumber('channel')->name('channels.destroy');
                Route::post('channels/{channel}/test', [ActionsController::class, 'testChannel'])->whereNumber('channel')->name('channels.test');

                Route::post('rules', [ActionsController::class, 'storeRule'])->name('rules.store');
                Route::put('rules/{rule}', [ActionsController::class, 'updateRule'])->whereNumber('rule')->name('rules.update');
                Route::delete('rules/{rule}', [ActionsController::class, 'destroyRule'])->whereNumber('rule')->name('rules.destroy');

                Route::post('deliveries/{delivery}/resend', [ActionsController::class, 'resend'])->whereNumber('delivery')->name('deliveries.resend');
                Route::post('deliveries/resend-dead', [ActionsController::class, 'resendDead'])->name('deliveries.resend-dead');

                Route::post('links', [ActionsController::class, 'requestLink'])->name('links.store');
                Route::delete('links/{link}', [ActionsController::class, 'destroyLink'])->whereNumber('link')->name('links.destroy');
            });

        Route::post('webhooks/plugins/'.self::SLUG.'/interactions/{connection}', InteractionController::class)
            ->middleware('throttle:120,1')
            ->whereNumber('connection')
            ->name(self::ROUTE.'webhooks.interactions');
    }

    private function registerPages(): void
    {
        register_page(self::ROUTE.'settings', 'Plugin::'.self::SLUG.'/Settings', [
            'uri' => self::URI,
            'title' => 'Slack',
            'permission' => Permissions::manage(),
            'props' => fn ($request, $user) => PageProps::settings($user),
        ]);

        register_page(self::ROUTE.'rules', 'Plugin::'.self::SLUG.'/Rules', [
            'uri' => self::URI.'/rules',
            'title' => 'Slack rules',
            'permission' => Permissions::manage(),
            'props' => fn ($request, $user) => PageProps::rules($user),
        ]);

        register_page(self::ROUTE.'log', 'Plugin::'.self::SLUG.'/DeliveryLog', [
            'uri' => self::URI.'/log',
            'title' => 'Slack delivery log',
            'permission' => Permissions::viewLog(),
            'props' => fn ($request, $user) => PageProps::log($request, $user),
        ]);

        // Any signed-in user may link their own Slack account.
        register_page(self::ROUTE.'account', 'Plugin::'.self::SLUG.'/Account', [
            'uri' => self::URI.'/account',
            'title' => 'My Slack account',
            'props' => fn ($request, $user) => PageProps::account($request, $user),
        ]);
    }

    private function registerNavigation(): void
    {
        register_menu_item([
            'label' => 'Slack',
            'label_key' => 'plugins.'.self::SLUG.'.nav.title',
            'route' => self::ROUTE.'settings',
            'permission' => Permissions::manage(),
            'position' => 900,
            'active_routes' => [self::ROUTE.'settings', self::ROUTE.'rules'],
        ]);

        if (Permissions::canRegister()) {
            register_menu_item([
                'label' => 'Slack log',
                'label_key' => 'plugins.'.self::SLUG.'.nav.slackLog',
                'route' => self::ROUTE.'log',
                'permission' => Permissions::VIEW_LOG,
                'position' => 901,
            ]);
        }
    }

    private function registerCommands(): void
    {
        if (! app()->runningInConsole()) {
            return;
        }

        Artisan::starting(static function (Artisan $artisan): void {
            $artisan->resolveCommands(self::commands());
        });
    }

    /**
     * @return array<int, class-string>
     */
    public static function commands(): array
    {
        return [FlushCommand::class, PruneCommand::class];
    }

    /**
     * slack:flush every minute (digests, quiet hours, stalled retries);
     * slack:prune daily.
     */
    private function registerSchedule(): void
    {
        $define = static function (Schedule $schedule): void {
            $schedule->command('slack:flush')->everyMinute()->withoutOverlapping(5);
            $schedule->command('slack:prune')->dailyAt('04:30')->withoutOverlapping();
        };

        if (app()->resolved(Schedule::class)) {
            $define(app(Schedule::class));

            return;
        }

        app()->afterResolving(Schedule::class, $define);
    }
}
