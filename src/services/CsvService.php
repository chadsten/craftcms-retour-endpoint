<?php

namespace chadsten\retourendpoint\services;

use craft\base\Component;
use nystudio107\retour\Retour;

use chadsten\retourendpoint\Plugin;

/**
 * CSV Service
 *
 * Handles CSV generation from Retour redirect data.
 * Retrieves redirects and formats them according to configured fields.
 */
class CsvService extends Component
{
    /**
     * Generate CSV content from Retour redirects
     *
     * @return string The CSV content
     */
    public function generateCsv(): string
    {
        $settings = Plugin::getInstance()->getSettings();

        // Get all static redirects from Retour
        $redirects = Retour::getInstance()->redirects->getAllStaticRedirects();

        // Create CSV content
        $output = fopen('php://temp', 'r+');

        // Write headers - use field names directly
        fputcsv($output, $settings->fields);

        // Write redirect data
        foreach ($redirects as $redirect) {
            $row = [];
            foreach ($settings->fields as $field) {
                $value = $redirect[$field] ?? '';

                // Format boolean values
                if (is_bool($value)) {
                    $value = $value ? '1' : '0';
                }

                $row[] = $value;
            }
            fputcsv($output, $row);
        }

        // Get CSV content
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }

    /**
     * Validate that CSV generation is possible
     *
     * @return array ['success' => bool, 'message' => string]
     */
    public function validateCsvGeneration(): array
    {
        // Check if Retour plugin is installed and enabled
        if (!class_exists('nystudio107\retour\Retour')) {
            return [
                'success' => false,
                'message' => 'Retour plugin is not installed or enabled.',
            ];
        }

        // Check if Retour instance is available
        $retourInstance = Retour::getInstance();
        if (!$retourInstance) {
            return [
                'success' => false,
                'message' => 'Retour plugin instance is not available.',
            ];
        }

        // Check if redirects service is available
        if (!$retourInstance->redirects) {
            return [
                'success' => false,
                'message' => 'Retour redirects service is not available.',
            ];
        }

        return [
            'success' => true,
            'message' => 'CSV generation validation passed.',
        ];
    }
}
