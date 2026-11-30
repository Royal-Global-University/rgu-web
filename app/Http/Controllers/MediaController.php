<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MediaController extends Controller
{
    protected string $apiBase = 'https://admin.rgu.ac/api/website/media-corner';
    protected string $detailsApiBase = 'https://admin.rgu.ac/api/website/media-light';
    protected string $secretKey = '4fab23f4690a5a8ccf9e8642f8297b1f92c48b01963881a7e767e68a86bb075a';

    /**
     * Get the list of media items from media-corner.
     */
    public function getMediaList(Request $request)
    {
        try {
            $response = Http::withHeaders([
                'x-service-secret' => $this->secretKey,
            ])->timeout(12)->get($this->apiBase);

            if (!$response->successful()) {
                Log::warning('Media corner API error: ' . $response->status());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch media list',
                    'data' => []
                ], $response->status());
            }

            $json = $response->json();
            $items = $json['data'] ?? [];

            // Filter for active/published media
            $activeItems = array_values(array_filter($items, function ($item) {
                if (!isset($item['status'])) return true;
                $status = strtolower($item['status']);
                return $status === 'published' || $status === 'active';
            }));

            return response()->json([
                'success' => true,
                'data' => $activeItems
            ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
              ->header('Pragma', 'no-cache');
        } catch (\Throwable $e) {
            Log::error('Media list error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * Get the single media details by _id using media-light.
     */
    public function getMediaDetails(Request $request, $id)
    {
        try {
            if (!$id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Media ID is required'
                ], 400);
            }

            $response = Http::withHeaders([
                'x-service-secret' => $this->secretKey,
            ])->timeout(12)->get($this->detailsApiBase . '/' . $id);

            if (!$response->successful()) {
                Log::warning("Media details API error for {$id}: " . $response->status());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch media details'
                ], $response->status());
            }

            $json = $response->json();
            $data = $json['data'] ?? null;

            return response()->json([
                'success' => true,
                'data' => $data
            ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
              ->header('Pragma', 'no-cache');
        } catch (\Throwable $e) {
            Log::error("Media details error for {$id}: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
