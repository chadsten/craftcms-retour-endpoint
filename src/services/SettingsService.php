<?php

namespace chadsten\retourendpoint\services;

use craft\base\Component;

use chadsten\retourendpoint\Plugin;

/**
 * Settings Service
 *
 * Provides helper methods for accessing and managing plugin settings.
 */
class SettingsService extends Component
{
    /**
     * Get the list of available fields for CSV export
     * with human-readable labels
     * Matches Retour's FileController.php EXPORT_REDIRECTS_CSV_FIELDS constant
     *
     * @return array Field key => label pairs
     */
    public function getAvailableFields(): array
    {
        return [
            'redirectSrcUrl' => \Craft::t('retour-endpoint', 'Legacy URL Pattern'),
            'redirectDestUrl' => \Craft::t('retour-endpoint', 'Redirect To'),
            'redirectMatchType' => \Craft::t('retour-endpoint', 'Match Type'),
            'redirectHttpCode' => \Craft::t('retour-endpoint', 'HTTP Status'),
            'siteId' => \Craft::t('retour-endpoint', 'Site ID'),
            'redirectSrcMatch' => \Craft::t('retour-endpoint', 'Legacy URL Match Type'),
            'hitCount' => \Craft::t('retour-endpoint', 'Hits'),
            'associatedElementId' => \Craft::t('retour-endpoint', 'Short Link Element ID'),
            'hitLastTime' => \Craft::t('retour-endpoint', 'Last Hit'),
            'priority' => \Craft::t('retour-endpoint', 'Priority'),
        ];
    }

    /**
     * Validate that selected fields are in the allowed list
     *
     * @param array $fields The fields to validate
     * @return bool Whether all fields are valid
     */
    public function validateFields(array $fields): bool
    {
        $availableFields = array_keys($this->getAvailableFields());

        foreach ($fields as $field) {
            if (!in_array($field, $availableFields, true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get the default fields for CSV export
     *
     * @return array Default field names
     */
    public function getDefaultFields(): array
    {
        return ['redirectSrcUrl', 'redirectDestUrl', 'redirectHttpCode'];
    }
}
