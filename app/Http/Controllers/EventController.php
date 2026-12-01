<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EventController extends Controller
{
    protected string $apiUrl = 'https://admin.rgu.ac/api/website/events';
    protected string $secretKey = '4fab23f4690a5a8ccf9e8642f8297b1f92c48b01963881a7e767e68a86bb075a';

    /**
     * Fetch active events from https://admin.rgu.ac/api/website/events
     * arranged by serialNo / serialNumber ascending. Inactive items are excluded.
     */
    public function getEventsList(Request $request)
    {
        try {
            $response = Http::withoutVerifying()->withHeaders([
                'x-service-secret' => $this->secretKey,
            ])->timeout(15)->get($this->apiUrl);

            if (!$response->successful()) {
                Log::warning('Events API error: ' . $response->status());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch events data',
                    'total' => 0,
                    'data' => [],
                ], $response->status());
            }

            $json = $response->json();
            $items = $json['data'] ?? [];
            $totalPages = (int) ($json['pagination']['totalPages'] ?? 1);

            // Fetch additional pages in parallel if upstream pagination is present
            if ($totalPages > 1) {
                $secret = $this->secretKey;
                $apiUrl = $this->apiUrl;
                try {
                    $pageResponses = Http::pool(function ($pool) use ($totalPages, $secret, $apiUrl) {
                        for ($p = 2; $p <= $totalPages; $p++) {
                            $pool->as("page_$p")
                                ->withoutVerifying()
                                ->withHeaders(['x-service-secret' => $secret])
                                ->timeout(15)
                                ->get($apiUrl . '?page=' . $p);
                        }
                    });

                    for ($p = 2; $p <= $totalPages; $p++) {
                        if (isset($pageResponses["page_$p"]) && $pageResponses["page_$p"] instanceof \Illuminate\Http\Client\Response && $pageResponses["page_$p"]->successful()) {
                            $pageData = $pageResponses["page_$p"]->json()['data'] ?? [];
                            if (is_array($pageData) && !empty($pageData)) {
                                $items = array_merge($items, $pageData);
                            }
                        }
                    }
                } catch (\Throwable $pageEx) {
                    Log::warning('Events pagination fetch warning: ' . $pageEx->getMessage());
                }
            }

            // Keep only Active events
            $activeItems = array_values(array_filter($items, function ($item) {
                if (!is_array($item)) {
                    return false;
                }
                $status = strtolower(trim((string) ($item['status'] ?? '')));
                return $status === 'active';
            }));

            // Arrange strictly by serialNo / serialNumber ascending (1, 2, 3, ...)
            usort($activeItems, function ($a, $b) {
                $snA = isset($a['serialNo']) && is_numeric($a['serialNo'])
                    ? (int) $a['serialNo']
                    : (isset($a['serialNumber']) && is_numeric($a['serialNumber']) ? (int) $a['serialNumber'] : PHP_INT_MAX);
                $snB = isset($b['serialNo']) && is_numeric($b['serialNo'])
                    ? (int) $b['serialNo']
                    : (isset($b['serialNumber']) && is_numeric($b['serialNumber']) ? (int) $b['serialNumber'] : PHP_INT_MAX);

                if ($snA !== $snB) {
                    return $snA <=> $snB;
                }

                $tA = strtotime($a['date'] ?? $a['createdAt'] ?? '') ?: 0;
                $tB = strtotime($b['date'] ?? $b['createdAt'] ?? '') ?: 0;
                return $tA <=> $tB;
            });

            return response()->json([
                'success' => true,
                'total' => count($activeItems),
                'data' => $activeItems,
            ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
              ->header('Pragma', 'no-cache');
        } catch (\Throwable $e) {
            Log::error('Events list error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'total' => 0,
                'data' => [],
            ], 500);
        }
    }
}
