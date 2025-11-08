<?php

namespace chadsten\retourendpoint\models;

use craft\base\Model;

/**
 * Retour Endpoint Settings Model
 *
 * Stores configuration for the CSV export endpoint including
 * field selection and endpoint enable/disable state.
 */
class Settings extends Model
{
    /**
     * @var bool Enable or disable the public endpoint
     * Default: true (enabled by default)
     */
    public bool $enabled = true;

    /**
     * @var array The fields to include in the CSV export
     * Default fields: redirectSrcUrl, redirectDestUrl, redirectHttpCode
     */
    public array $fields = ['redirectSrcUrl', 'redirectDestUrl', 'redirectHttpCode'];

    /**
     * Define validation rules for settings
     */
    public function rules(): array
    {
        return [
            [['enabled'], 'boolean'],
            [['fields'], 'required'],
            [['fields'], 'validateFields'],
        ];
    }

    /**
     * Custom validator for fields array
     * Ensures only whitelisted fields are included
     * Matches Retour's FileController.php EXPORT_REDIRECTS_CSV_FIELDS constant
     */
    public function validateFields($attribute, $params): void
    {
        $allowedFields = [
            'redirectSrcUrl',
            'redirectDestUrl',
            'redirectMatchType',
            'redirectHttpCode',
            'siteId',
            'redirectSrcMatch',
            'hitCount',
            'associatedElementId',
            'hitLastTime',
            'priority',
        ];

        foreach ($this->$attribute as $field) {
            if (!in_array($field, $allowedFields, true)) {
                $this->addError($attribute, "Invalid field: {$field}. Allowed fields are: " . implode(', ', $allowedFields));
            }
        }
    }

    /**
     * Define attribute labels for the settings form
     */
    public function attributeLabels(): array
    {
        return [
            'enabled' => 'Enable Public Endpoint',
            'fields' => 'CSV Fields',
        ];
    }
}
