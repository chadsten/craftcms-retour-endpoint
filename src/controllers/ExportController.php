<?php

namespace chadsten\retourendpoint\controllers;

use craft\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use RuntimeException;

use chadsten\retourendpoint\Plugin;

/**
 * Export Controller
 *
 * Handles public CSV export endpoint for Retour redirect data.
 * This controller provides the public-facing CSV download functionality.
 */
class ExportController extends Controller
{
    /**
     * @var array Allow anonymous access to the CSV endpoint
     */
    protected array|bool|int $allowAnonymous = ['csv'];

    /**
     * Public CSV export endpoint
     *
     * Generates and returns CSV file with Retour redirect data
     * based on plugin settings.
     *
     * @return Response The CSV file response
     */
    public function actionCsv(): Response
    {
        $plugin = Plugin::getInstance();
        $csvService = $plugin->csvService;

        // Check if endpoint is enabled
        if (!$plugin->getSettings()->enabled) {
            throw new NotFoundHttpException('Endpoint not found');
        }

        // Validate CSV generation is possible
        $validation = $csvService->validateCsvGeneration();
        if (!$validation['success']) {
            return $this->asJson([
                'error' => $validation['message'],
            ])->setStatusCode(500);
        }

        try {
            // Generate CSV content
            $csvContent = $csvService->generateCsv();

            // Use static filename
            $filename = 'redirects.csv';

            // Return CSV response
            $response = $this->response;
            $response->format = Response::FORMAT_RAW;
            $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
            $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            $response->data = $csvContent;

            return $response;
        } catch (RuntimeException $e) {
            return $this->asJson([
                'error' => 'Failed to generate CSV: ' . $e->getMessage(),
            ])->setStatusCode(500);
        }
    }
}
