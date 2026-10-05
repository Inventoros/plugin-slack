<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Tests\Feature;

use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use Inventoros\Plugins\Slack\SlackPlugin;
use Inventoros\Plugins\Slack\Tests\TestCase;

/**
 * Every route the plugin adds lives in its own namespace, which core never
 * uses: names plg.{slug}.*, URIs under /p/{slug}/, /api/v1/plugins/{slug}/
 * or /webhooks/plugins/{slug}/. Core refuses to activate a plugin whose
 * routes collide with the application's, so this is what keeps it
 * installable next to any core version and any other plugin.
 */
final class RouteConventionTest extends TestCase
{
    /**
     * @return array<string, RoutingRoute> name => route
     */
    private function pluginRoutes(): array
    {
        $routes = [];

        foreach (Route::getRoutes()->getRoutes() as $route) {
            $name = (string) $route->getName();
            $controller = (string) ($route->getAction('controller') ?? '');

            if (str_starts_with($name, 'plg.'.SlackPlugin::SLUG.'.')
                || str_starts_with($controller, 'Inventoros\\Plugins\\Slack\\')) {
                $routes[$name] = $route;
            }
        }

        ksort($routes);

        return $routes;
    }

    public function test_the_plugin_registers_exactly_these_routes(): void
    {
        $uris = array_map(
            fn (RoutingRoute $route) => implode('|', array_diff($route->methods(), ['HEAD'])).' '.$route->uri(),
            $this->pluginRoutes(),
        );

        $this->assertSame([
        'plg.slack.account' => 'GET p/slack/account',
        'plg.slack.actions.channels.destroy' => 'DELETE p/slack/actions/channels/{channel}',
        'plg.slack.actions.channels.store' => 'POST p/slack/actions/channels',
        'plg.slack.actions.channels.test' => 'POST p/slack/actions/channels/{channel}/test',
        'plg.slack.actions.channels.update' => 'PUT p/slack/actions/channels/{channel}',
        'plg.slack.actions.connections.destroy' => 'DELETE p/slack/actions/connections/{connection}',
        'plg.slack.actions.connections.store' => 'POST p/slack/actions/connections',
        'plg.slack.actions.connections.update' => 'PUT p/slack/actions/connections/{connection}',
        'plg.slack.actions.connections.verify' => 'POST p/slack/actions/connections/{connection}/verify',
        'plg.slack.actions.deliveries.resend' => 'POST p/slack/actions/deliveries/{delivery}/resend',
        'plg.slack.actions.deliveries.resend-dead' => 'POST p/slack/actions/deliveries/resend-dead',
        'plg.slack.actions.links.destroy' => 'DELETE p/slack/actions/links/{link}',
        'plg.slack.actions.links.store' => 'POST p/slack/actions/links',
        'plg.slack.actions.rules.destroy' => 'DELETE p/slack/actions/rules/{rule}',
        'plg.slack.actions.rules.store' => 'POST p/slack/actions/rules',
        'plg.slack.actions.rules.update' => 'PUT p/slack/actions/rules/{rule}',
        'plg.slack.log' => 'GET p/slack/log',
        'plg.slack.rules' => 'GET p/slack/rules',
        'plg.slack.settings' => 'GET p/slack',
        'plg.slack.webhooks.interactions' => 'POST webhooks/plugins/slack/interactions/{connection}',
        ], $uris);
    }

    public function test_every_plugin_route_is_named_and_placed_in_the_plugin_namespace(): void
    {
        $slug = SlackPlugin::SLUG;
        $namespaces = ["p/{$slug}/", "api/v1/plugins/{$slug}/", "webhooks/plugins/{$slug}/"];

        $this->assertNotEmpty($this->pluginRoutes());

        foreach ($this->pluginRoutes() as $name => $route) {
            $this->assertStringStartsWith("plg.{$slug}.", $name, 'route names are plg.{slug}.*');

            $uri = trim($route->uri(), '/').'/';
            $this->assertTrue(
                collect($namespaces)->contains(fn (string $prefix) => str_starts_with($uri, $prefix)),
                "/{$route->uri()} must sit under /p/{$slug}/, /api/v1/plugins/{$slug}/ or /webhooks/plugins/{$slug}/",
            );
        }
    }

    public function test_nothing_is_left_at_the_old_unprefixed_uris(): void
    {
        $this->actingAs($this->admin)->get('/'.SlackPlugin::SLUG)->assertNotFound();

        foreach (array_keys($this->pluginRoutes()) as $name) {
            $this->assertFalse(Route::has(substr($name, strlen('plg.'))), "the old route name {$name} without plg. is gone");
        }
    }

    public function test_the_menu_items_carry_translation_keys_every_locale_defines(): void
    {
        $prefix = 'plugins.'.SlackPlugin::SLUG.'.';

        $items = collect($this->actingAs($this->admin)->get(route('dashboard'))->viewData('page')['props']['pluginMenuItems'])
            ->filter(fn (array $item) => str_starts_with((string) ($item['route'] ?? ''), 'plg.'.SlackPlugin::SLUG.'.'))
            ->values();

        $this->assertNotEmpty($items, 'the plugin adds a menu item');

        foreach (glob(dirname(__DIR__, 2).'/ui/src/locales/*.json') as $file) {
            $messages = json_decode((string) file_get_contents($file), true);

            foreach ($items as $item) {
                $this->assertStringStartsWith($prefix, (string) ($item['label_key'] ?? ''), "{$item['label']} has a label_key under {$prefix}");
                $this->assertIsString(
                    data_get($messages, substr($item['label_key'], strlen($prefix))),
                    "{$item['label_key']} is missing from ".basename($file),
                );
            }
        }
    }
}
