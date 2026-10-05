<?php

declare(strict_types=1);

namespace Inventoros\Plugins\Slack\Tests\Feature;

use App\Services\Plugins\PluginRequirements;
use Inventoros\Plugins\Slack\SlackPlugin;
use Inventoros\Plugins\Slack\Tests\TestCase;

final class ManifestTest extends TestCase
{
    /**
     * @return array<string, mixed>
     */
    private function manifest(): array
    {
        $manifest = json_decode((string) file_get_contents(dirname(__DIR__, 2).'/plugin.json'), true);
        $this->assertIsArray($manifest, 'plugin.json must be a JSON object');

        return $manifest;
    }

    public function test_the_folder_is_named_after_the_slug(): void
    {
        $this->assertSame(SlackPlugin::SLUG, basename(dirname(__DIR__, 2)));
        $this->assertMatchesRegularExpression('/^[a-z0-9][a-z0-9-]{0,63}$/', SlackPlugin::SLUG, 'marketplace slug rule');
    }

    public function test_the_manifest_has_the_required_fields_and_a_semantic_version(): void
    {
        $manifest = $this->manifest();

        foreach (['name', 'description', 'version', 'author', 'requires', 'requires_php', 'main_file'] as $field) {
            $this->assertNotEmpty($manifest[$field] ?? null, "plugin.json needs \"{$field}\"");
        }

        $this->assertMatchesRegularExpression('/^\d+\.\d+\.\d+(-[0-9A-Za-z.-]+)?$/', $manifest['version']);
        $this->assertSame('Inventoros\\Plugins\\Slack', $manifest['inventoros']['namespace']);
        $this->assertSame('plg_slack_', $manifest['inventoros']['table_prefix']);
    }

    public function test_this_inventoros_meets_the_declared_requirements(): void
    {
        PluginRequirements::assertMet($this->manifest(), 'Slack');
        $this->addToAssertionCount(1);
    }

    public function test_the_ui_bundle_is_built(): void
    {
        $ui = $this->manifest()['ui'];
        $dist = dirname(__DIR__, 2).'/dist/';

        $this->assertFileExists($dist.$ui['entry'], 'run: cd ui && npm ci && npm run build');
        foreach ($ui['styles'] as $style) {
            $this->assertFileExists($dist.$style);
        }
    }

    public function test_the_ui_bundle_carries_every_locale(): void
    {
        // The browser bundle must ship every locale file, not just English:
        // a page opened in French or German shows English otherwise.
        $flatten = function (array $tree) use (&$flatten): array {
            $values = [];
            foreach ($tree as $value) {
                $values = array_merge($values, is_array($value) ? $flatten($value) : [(string) $value]);
            }

            return $values;
        };

        $bundle = (string) file_get_contents(dirname(__DIR__, 2).'/dist/'.$this->manifest()['ui']['entry']);
        $locales = [];
        foreach (glob(dirname(__DIR__, 2).'/ui/src/locales/*.json') as $file) {
            $locales[basename($file, '.json')] = $flatten(json_decode((string) file_get_contents($file), true));
        }

        $this->assertGreaterThan(1, count($locales));

        foreach ($locales as $locale => $values) {
            $others = array_merge(...array_values(array_diff_key($locales, [$locale => true])));
            $own = array_values(array_filter(
                array_unique(array_diff($values, $others)),
                fn (string $value) => mb_strlen($value) > 3 && strpbrk($value, '"{}'.chr(39).chr(10).chr(92)) === false,
            ));

            $this->assertNotEmpty($own, "{$locale}.json has strings of its own");

            foreach (array_slice($own, 0, 5) as $value) {
                $this->assertStringContainsString($value, $bundle, "dist bundle is missing the {$locale} locale (run: cd ui && npm run build)");
            }
        }
    }

    public function test_every_table_the_plugin_creates_carries_its_prefix(): void
    {
        foreach (glob(dirname(__DIR__, 2).'/database/migrations/*.php') as $file) {
            $this->assertStringContainsString('_plg_slack_', basename($file), 'migration file names carry the prefix');

            preg_match_all("/Schema::create\\('([^']+)'/", (string) file_get_contents($file), $matches);
            foreach ($matches[1] as $table) {
                $this->assertStringStartsWith('plg_slack_', $table);
            }
        }
    }
}
