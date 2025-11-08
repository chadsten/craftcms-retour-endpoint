<?php

namespace chadsten\retourendpoint\controllers;

use Craft;
use craft\web\Controller;
use yii\web\Response;
use Exception;

use chadsten\retourendpoint\Plugin;

/**
 * Settings Controller
 *
 * Handles Control Panel settings page and settings management.
 */
class SettingsController extends Controller
{
    /**
     * Display the settings page
     *
     * @return Response The rendered settings template
     */
    public function actionIndex(): Response
    {
        $plugin = Plugin::getInstance();
        $settings = $plugin->getSettings();
        $settingsService = $plugin->settingsService;

        // Generate example URL for the CSV endpoint
        $exampleUrl = $this->_generateExampleUrl();

        return $this->renderTemplate('retour-endpoint/settings', [
            'settings' => $settings,
            'availableFields' => $settingsService->getAvailableFields(),
            'exampleUrl' => $exampleUrl,
        ]);
    }

    /**
     * Save plugin settings
     *
     * @return Response|null Redirect response or null
     */
    public function actionSave(): ?Response
    {
        $this->requirePostRequest();

        $plugin = Plugin::getInstance();
        $settings = $plugin->getSettings();

        // Get POST data
        $postData = Craft::$app->getRequest()->getBodyParam('settings', []);

        // Update settings
        $settings->enabled = (bool)($postData['enabled'] ?? true);
        $settings->fields = $postData['fields'] ?? ['redirectSrcUrl', 'redirectDestUrl', 'redirectHttpCode'];

        // Validate settings
        if (!$settings->validate()) {
            Craft::$app->getSession()->setError(Craft::t('retour-endpoint', 'Could not save settings.'));

            return $this->renderTemplate('retour-endpoint/settings', [
                'settings' => $settings,
                'availableFields' => $plugin->settingsService->getAvailableFields(),
                'exampleUrl' => $this->_generateExampleUrl(),
            ]);
        }

        // Save settings
        if (!Craft::$app->getPlugins()->savePluginSettings($plugin, $settings->toArray())) {
            Craft::$app->getSession()->setError(Craft::t('retour-endpoint', 'Could not save settings.'));

            return $this->renderTemplate('retour-endpoint/settings', [
                'settings' => $settings,
                'availableFields' => $plugin->settingsService->getAvailableFields(),
                'exampleUrl' => $this->_generateExampleUrl(),
            ]);
        }

        Craft::$app->getSession()->setNotice(Craft::t('retour-endpoint', 'Settings saved.'));

        return $this->redirectToPostedUrl();
    }

    /**
     * Generate example URL for the CSV endpoint
     *
     * @return string The static endpoint URL
     */
    private function _generateExampleUrl(): string
    {
        try {
            $site = Craft::$app->getSites()->getPrimarySite();
            if ($site && $site->getBaseUrl()) {
                $siteUrl = $site->getBaseUrl();
                return rtrim($siteUrl, '/') . '/actions/retour-endpoint/export/csv';
            }
        } catch (Exception $e) {
            Craft::error('Error generating example URL: ' . $e->getMessage(), __METHOD__);
        }

        // Fallback to a relative URL if we can't get the site URL
        return '/actions/retour-endpoint/export/csv';
    }
}
