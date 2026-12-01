<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    protected string $apiBase = 'https://admin.rgu.ac/api/website/media-corner';
    protected string $detailsApiBase = 'https://admin.rgu.ac/api/website/media-corner';
    protected string $secretKey = '4fab23f4690a5a8ccf9e8642f8297b1f92c48b01963881a7e767e68a86bb075a';
    protected int $slugCacheTtl = 300;

    /**
     * Generate a clean SEO-friendly URL slug from a news title.
     * Example: "‘Heraise’: Royal Global University’s first theatre production..."
     *       -> "heraise-royal-global-universitys-first-theatre-production..."
     */
    public function generateMediaSlug(string $title): string
    {
        // Strip straight & curly apostrophes/single quotes so "University’s" -> "universitys"
        $cleaned = str_replace(["\u{2019}", "\u{2018}", "'", "`"], '', $title);
        return Str::slug($cleaned, '-');
    }

    /**
     * Fetch all active/published items across all pages of media-corner API,
     * sorted by serialNo descending, with unique URL slugs attached.
     */
    public function fetchActiveMediaItems(): array
    {
        try {
            // Fetch page 1 from upstream API
            $response = Http::withoutVerifying()->withHeaders([
                'x-service-secret' => $this->secretKey,
            ])->timeout(15)->get($this->apiBase . '?page=1');

            if (!$response->successful()) {
                Log::warning('Media corner API error: ' . $response->status());
                return [];
            }

            $json = $response->json();
            $items = $json['data'] ?? [];
            $totalPages = (int) ($json['pagination']['totalPages'] ?? 1);

            // Fetch all remaining pages in parallel so all items (e.g., all 20+) are loaded
            if ($totalPages > 1) {
                $secret = $this->secretKey;
                $apiBase = $this->apiBase;
                try {
                    $pageResponses = Http::pool(function ($pool) use ($totalPages, $secret, $apiBase) {
                        for ($p = 2; $p <= $totalPages; $p++) {
                            $pool->as("page_$p")
                                ->withoutVerifying()
                                ->withHeaders(['x-service-secret' => $secret])
                                ->timeout(15)
                                ->get($apiBase . '?page=' . $p);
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
                    Log::warning('Media pagination fetch warning: ' . $pageEx->getMessage());
                }
            }

            // Deduplicate by _id while preserving order
            $uniqueItems = [];
            foreach ($items as $item) {
                $id = $item['_id'] ?? $item['id'] ?? null;
                if ($id) {
                    $uniqueItems[$id] = $item;
                } else {
                    $uniqueItems[] = $item;
                }
            }
            $items = array_values($uniqueItems);

            // Filter for active/published media
            $activeItems = array_values(array_filter($items, function ($item) {
                if (!isset($item['status'])) {
                    return true;
                }
                $status = strtolower((string) $item['status']);
                return $status === 'published' || $status === 'active';
            }));

            // Sort dynamically by serialNo descending (highest serialNo first: 20, 19, ..., 1)
            usort($activeItems, function ($a, $b) {
                $snA = isset($a['serialNo']) && is_numeric($a['serialNo'])
                    ? (int) $a['serialNo']
                    : (isset($a['serialNumber']) && is_numeric($a['serialNumber']) ? (int) $a['serialNumber'] : -1);
                $snB = isset($b['serialNo']) && is_numeric($b['serialNo'])
                    ? (int) $b['serialNo']
                    : (isset($b['serialNumber']) && is_numeric($b['serialNumber']) ? (int) $b['serialNumber'] : -1);

                if ($snA !== $snB) {
                    return $snB <=> $snA;
                }

                $tA = strtotime($a['date'] ?? $a['createdAt'] ?? '') ?: 0;
                $tB = strtotime($b['date'] ?? $b['createdAt'] ?? '') ?: 0;
                return $tB <=> $tA;
            });

            // Assign a unique title-based slug to every active item
            $usedSlugs = [];
            foreach ($activeItems as &$item) {
                $id = $item['_id'] ?? $item['id'] ?? '';
                $baseSlug = $this->generateMediaSlug((string) ($item['title'] ?? ''));
                if ($baseSlug === '') {
                    $baseSlug = (string) $id;
                }

                $slug = $baseSlug;
                if (isset($usedSlugs[$slug])) {
                    $suffix = isset($item['serialNo']) && is_numeric($item['serialNo'])
                        ? (string) $item['serialNo']
                        : substr((string) $id, -6);
                    $slug = $baseSlug . '-' . $suffix;
                }

                $usedSlugs[$slug] = true;
                $item['slug'] = $slug;
            }
            unset($item);

            return $activeItems;
        } catch (\Throwable $e) {
            Log::error('Media list fetch error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Fetch all active items and enrich each with full details
     * (headImage, subtitle, description, gallery) via media-corner/{_id}.
     */
    public function getEnrichedMediaList(): array
    {
        $activeItems = $this->fetchActiveMediaItems();

        if (!empty($activeItems)) {
            // Keep slug->id cache warm for instant detail route resolution
            $slugMap = [];
            foreach ($activeItems as $item) {
                $id = $item['_id'] ?? $item['id'] ?? null;
                $slug = $item['slug'] ?? null;
                if ($id && $slug) {
                    $slugMap[$slug] = $id;
                }
            }
            if (!empty($slugMap)) {
                Cache::put('rgu_media_slug_to_id_map', $slugMap, $this->slugCacheTtl);
            }

            // Enrich all active items in parallel with details from media-corner/{_id}
            $secret = $this->secretKey;
            $detailsBase = $this->detailsApiBase;
            try {
                $responses = Http::pool(function ($pool) use ($activeItems, $secret, $detailsBase) {
                    foreach ($activeItems as $item) {
                        $id = $item['_id'] ?? $item['id'] ?? null;
                        if ($id) {
                            $pool->as($id)
                                ->withoutVerifying()
                                ->withHeaders(['x-service-secret' => $secret])
                                ->timeout(12)
                                ->get($detailsBase . '/' . $id);
                        }
                    }
                });

                foreach ($activeItems as &$item) {
                    $id = $item['_id'] ?? $item['id'] ?? null;
                    if ($id && isset($responses[$id]) && $responses[$id] instanceof \Illuminate\Http\Client\Response && $responses[$id]->successful()) {
                        $detailsData = $responses[$id]->json()['data'] ?? [];
                        if (is_array($detailsData)) {
                            $item['subtitle'] = $detailsData['subtitle'] ?? ($item['subtitle'] ?? '');
                            $item['description'] = $detailsData['description'] ?? ($item['description'] ?? '');
                            $item['headImage'] = $detailsData['headImage'] ?? ($item['headImage'] ?? '');
                            $item['gallery'] = $detailsData['gallery'] ?? ($item['gallery'] ?? []);
                        }
                    }
                }
                unset($item);
            } catch (\Throwable $poolEx) {
                Log::warning('Media details pool enrichment warning: ' . $poolEx->getMessage());
            }
        }

        return $activeItems;
    }

    /**
     * Resolve a title slug to its active media database _id.
     */
    public function resolveMediaIdFromSlug(string $slug, bool $forceRefresh = false): ?string
    {
        $cacheKey = 'rgu_media_slug_to_id_map';
        $normalizedSlug = strtolower(trim($slug));

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        $slugMap = Cache::remember($cacheKey, $this->slugCacheTtl, function () {
            $items = $this->fetchActiveMediaItems();
            $map = [];
            foreach ($items as $item) {
                $id = $item['_id'] ?? $item['id'] ?? null;
                $itemSlug = $item['slug'] ?? null;
                if ($id && $itemSlug) {
                    $map[strtolower($itemSlug)] = $id;
                }
            }
            return $map;
        });

        if (isset($slugMap[$normalizedSlug])) {
            return $slugMap[$normalizedSlug];
        }

        // Cache miss retry once with fresh API fetch (for newly added articles)
        if (!$forceRefresh) {
            return $this->resolveMediaIdFromSlug($slug, true);
        }

        return null;
    }

    /**
     * Fetch single media details from https://admin.rgu.ac/api/website/media-corner/{_id}.
     */
    public function fetchMediaDetailsById(string $id): ?array
    {
        try {
            $response = Http::withoutVerifying()->withHeaders([
                'x-service-secret' => $this->secretKey,
            ])->timeout(15)->get($this->detailsApiBase . '/' . $id);

            if (!$response->successful()) {
                Log::warning("Media details API error for {$id}: " . $response->status());
                return null;
            }

            $json = $response->json();
            return $json['data'] ?? null;
        } catch (\Throwable $e) {
            Log::error("Media details fetch error for {$id}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Render the dynamic News & Media listing page.
     */
    public function index(Request $request)
    {
        return view('frontend.dynamic.news-media.news&media');
    }

    /**
     * Render the dynamic News & Media details page by title slug (or redirect raw _id to slug URL).
     */
    public function details(Request $request, $slug)
    {
        if (!$slug) {
            return redirect()->route('news-media');
        }

        $forceRefresh = $request->has('refresh') || $request->has('nocache');

        // If accessed with a raw 24-char MongoDB ObjectId, redirect to the canonical title slug URL
        if (preg_match('/^[a-f0-9]{24}$/i', $slug)) {
            $media = $this->fetchMediaDetailsById($slug);
            if ($media && !empty($media['title'])) {
                $canonicalSlug = $this->generateMediaSlug($media['title']);
                if ($canonicalSlug !== '') {
                    return redirect()->route('news-media.details', ['slug' => $canonicalSlug]);
                }
            }
            $mediaId = $slug;
        } else {
            $mediaId = $this->resolveMediaIdFromSlug($slug, $forceRefresh);
            if (!$mediaId) {
                return redirect()->route('news-media');
            }
            $media = $this->fetchMediaDetailsById($mediaId);
        }

        return view('frontend.dynamic.news-media.details-media', [
            'media' => $media,
            'mediaId' => $mediaId,
            'hideFooter' => true,
        ]);
    }

    /**
     * JSON API: Get full enriched media list sorted by serialNo descending.
     */
    public function getMediaList(Request $request)
    {
        try {
            $activeItems = $this->getEnrichedMediaList();

            return response()->json([
                'success' => true,
                'total' => count($activeItems),
                'data' => $activeItems,
            ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
              ->header('Pragma', 'no-cache');
        } catch (\Throwable $e) {
            Log::error('Media list JSON error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'total' => 0,
                'data' => [],
            ], 500);
        }
    }

    /**
     * JSON API: Get single media details by active database _id using media-corner/{_id}.
     */
    public function getMediaDetails(Request $request, $id)
    {
        try {
            if (!$id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Media ID is required',
                ], 400);
            }

            // Allow resolving by slug as well if a non-ObjectId is passed
            $mediaId = preg_match('/^[a-f0-9]{24}$/i', $id)
                ? $id
                : ($this->resolveMediaIdFromSlug($id) ?? $id);

            $data = $this->fetchMediaDetailsById($mediaId);

            if (!$data) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch media details',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $data,
            ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
              ->header('Pragma', 'no-cache');
        } catch (\Throwable $e) {
            Log::error("Media details error for {$id}: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
