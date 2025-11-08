<?php

namespace chadsten\retourendpoint;

use Craft;
use craft\base\Plugin as BasePlugin;
use craft\helpers\UrlHelper;
use craft\web\UrlManager;
use craft\events\RegisterUrlRulesEvent;
use craft\events\RegisterCpNavItemsEvent;
use craft\web\twig\variables\Cp;
use yii\base\Event;

use chadsten\retourendpoint\models\Settings;
use chadsten\retourendpoint\services\CsvService;
use chadsten\retourendpoint\services\SettingsService;

/**
 * Retour Endpoint Plugin
 *
 * Provides a public CSV endpoint for Retour redirect data export.
 *
 * @property CsvService $csvService
 * @property SettingsService $settingsService
 * @property Settings $settings
 */
class Plugin extends BasePlugin
{
    /**
     * @var string Plugin schema version
     */
    public string $schemaVersion = '1.0.0';

    /**
     * @var bool Plugin has Control Panel settings
     */
    public bool $hasCpSettings = true;

    /**
     * Initialize plugin
     */
    public function init(): void
    {
        parent::init();

        // Register services
        $this->setComponents([
            'csvService' => CsvService::class,
            'settingsService' => SettingsService::class,
        ]);

        // Register site routes
        Event::on(
            UrlManager::class,
            UrlManager::EVENT_REGISTER_SITE_URL_RULES,
            function (RegisterUrlRulesEvent $event) {
                $event->rules['actions/retour-endpoint/export/csv'] = 'retour-endpoint/export/csv';
            }
        );

        // Register Control Panel routes
        Event::on(
            UrlManager::class,
            UrlManager::EVENT_REGISTER_CP_URL_RULES,
            function (RegisterUrlRulesEvent $event) {
                $event->rules['retour-endpoint/settings'] = 'retour-endpoint/settings/index';
            }
        );

        // Register CP navigation item
        Event::on(
            Cp::class,
            Cp::EVENT_REGISTER_CP_NAV_ITEMS,
            function (RegisterCpNavItemsEvent $event) {
                // Find the Retour nav item
                $retourIndex = null;
                foreach ($event->navItems as $index => $item) {
                    // Check if this is the Retour plugin nav item
                    if (isset($item['url']) && strpos($item['url'], 'retour') !== false && strpos($item['url'], 'retour-endpoint') === false) {
                        $retourIndex = $index;
                        break;
                    }
                }

                $newNavItem = [
                    'url' => 'retour-endpoint/settings',
                    'label' => 'Retour Endpoint',
                    'icon' => '@chadsten/retourendpoint/icon-mask.svg',
                ];

                // Insert after Retour if found, otherwise append
                if ($retourIndex !== null) {
                    array_splice($event->navItems, $retourIndex + 1, 0, [$newNavItem]);
                } else {
                    $event->navItems[] = $newNavItem;
                }
            }
        );

        // Log plugin initialization
        Craft::info(
            'Retour Endpoint plugin loaded',
            __METHOD__
        );
    }

    /**
     * Create settings model
     *
     * @return Settings The settings model
     */
    protected function createSettingsModel(): Settings
    {
        return new Settings();
    }

    /**
     * Return settings response for Control Panel
     *
     * @return mixed The settings response
     */
    public function getSettingsResponse(): mixed
    {
        return Craft::$app->getResponse()->redirect(
            UrlHelper::cpUrl('retour-endpoint/settings')
        );
    }

    /**
     * Get plugin display name
     *
     * @return string The plugin name
     */
    public static function pluginName(): string
    {
        return 'Retour Endpoint';
    }
}
