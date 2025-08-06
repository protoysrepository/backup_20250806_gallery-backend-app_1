<?php
// app\Http\Controllers\Api\AnalyticsController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\RunRealtimeReportRequest;
use Google\Analytics\Data\V1beta\RunReportRequest;
use Google\Analytics\Data\V1beta\Dimension;
use Google\Analytics\Data\V1beta\Metric;
use Google\Analytics\Data\V1beta\DateRange;

class AnalyticsController extends Controller
{
    /**
     * Get realtime Google Analytics data
     */
    public function realtime()
    {
        try {
            $propertyId = env('GA_PROPERTY_ID');
            $credentialsPath = base_path(env('GA4_CREDENTIAL_PATH'));

            $client = new BetaAnalyticsDataClient([
                'credentials' => $credentialsPath,
            ]);

            $request = new RunRealtimeReportRequest([
                'property' => "properties/{$propertyId}",
                'dimensions' => [
                    new Dimension(['name' => 'minutesAgo']),
                    new Dimension(['name' => 'eventName']),
                ],
                'metrics' => [
                    new Metric(['name' => 'eventCount']),
                ],
            ]);

            $response = $client->runRealtimeReport($request);

            $targetEvents = [
                'download_gallery',
                'share_line',
                'share_facebook',
                'share_instagram',
                'share_tiktok',
            ];

            $allEvents = [];
            $filteredEvents = [];

            foreach ($response->getRows() as $row) {
                $minutesAgo = $row->getDimensionValues()[0]->getValue();
                $eventName = $row->getDimensionValues()[1]->getValue();
                $eventCount = (int) $row->getMetricValues()[0]->getValue();
                $item = compact('minutesAgo', 'eventName', 'eventCount');

                $allEvents[] = $item;
                if (in_array($eventName, $targetEvents)) {
                    $filteredEvents[] = $item;
                }
            }

            $data = [
                'propertyId'   => $propertyId,
                'allEvents'    => $allEvents,
                'targetEvents' => $filteredEvents,
            ];

            return $this->successResponse($data, 'Realtime GA4 data fetched');
        } catch (\Throwable $e) {
            Log::error('GA4 Analytics Realtime Error: ' . $e->getMessage());
            return $this->errorResponse('Failed to fetch realtime analytics data', $e);
        }
    }

    /**
     * Get historical GA4 data (daily)
     */
    public function daily(Request $request)
    {
        try {
            $propertyId = env('GA_PROPERTY_ID');
            $credentialsPath = base_path(env('GA4_CREDENTIAL_PATH'));

            $client = new BetaAnalyticsDataClient([
                'credentials' => $credentialsPath,
            ]);

            $startDate = $request->query('start', '7daysAgo');
            $endDate   = $request->query('end', 'today');

            $reportRequest = new RunReportRequest();
            $reportRequest->setProperty("properties/{$propertyId}");
            $reportRequest->setDimensions([
                new Dimension(['name' => 'date']),
                new Dimension(['name' => 'eventName']),
            ]);
            $reportRequest->setMetrics([
                new Metric(['name' => 'eventCount']),
            ]);
            $reportRequest->setDateRanges([
                new DateRange([
                    'start_date' => $startDate,
                    'end_date'   => $endDate,
                ]),
            ]);

            $response = $client->runReport($reportRequest);

            $data = [];

            foreach ($response->getRows() as $row) {
                $data[] = [
                    'date'       => $row->getDimensionValues()[0]->getValue(),
                    'eventName'  => $row->getDimensionValues()[1]->getValue(),
                    'eventCount' => (int) $row->getMetricValues()[0]->getValue(),
                ];
            }

            return $this->successResponse($data, "GA4 historical data from $startDate to $endDate fetched");
        } catch (\Throwable $e) {
            Log::error('GA4 Analytics Daily Error: ' . $e->getMessage());
            return $this->errorResponse('Failed to fetch historical analytics data', $e);
        }
    }

    /**
     * Generate a success response
     */
    private function successResponse($data, $message)
    {
        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data,
        ], Response::HTTP_OK);
    }

    /**
     * Generate an error response
     */
    private function errorResponse($message, $exception)
    {
        return response()->json([
            'status'  => 'error',
            'message' => $message,
            'details' => $exception->getMessage(),
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
