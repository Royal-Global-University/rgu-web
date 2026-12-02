<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FacultyController extends Controller
{
    public const DEFAULT_FACULTY_ID = '6b0fa9755ef6c904c1441edd';

    protected string $apiBase = 'https://admin.rgu.ac/api/faculty';
    protected string $secretKey = '4fab23f4690a5a8ccf9e8642f8297b1f92c48b01963881a7e767e68a86bb075a';

    /**
     * Fetch a single faculty profile live (uncached) from https://admin.rgu.ac/api/faculty/{_id}.
     */
    public function fetchFacultyById(string $id): ?array
    {
        try {
            $response = Http::withoutVerifying()->withHeaders([
                'x-service-secret' => $this->secretKey,
                'Cache-Control' => 'no-cache',
            ])->timeout(15)->get($this->apiBase . '/' . $id);

            if (!$response->successful()) {
                Log::warning("Faculty API error for {$id}: " . $response->status());
                return null;
            }

            $data = $response->json('data');
            return is_array($data) ? $data : null;
        } catch (\Throwable $e) {
            Log::error("Faculty API fetch error for {$id}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Recursively extract ordered lines from any CMS rich-text HTML
     * (handles <p>, <div>, <span> with newlines, <br>, <ul>/<ol>/<li>, <h1>-<h6>, <tr>, etc.)
     * without dropping any text.
     */
    protected function extractEntriesFromNode(\DOMNode $node, \DOMDocument $dom, array &$entries, bool $inOrderedList = false): void
    {
        $blockTags = ['p', 'div', 'section', 'article', 'blockquote', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'li', 'tr', 'dt', 'dd', 'ul', 'ol', 'table', 'thead', 'tbody'];

        $tag = $node->nodeType === XML_ELEMENT_NODE ? strtolower($node->nodeName) : '';
        if ($tag === 'ol') {
            $inOrderedList = true;
        } elseif ($tag === 'ul') {
            $inOrderedList = false;
        }

        // Check if this element has any nested block children
        $hasBlockChild = false;
        if ($node->hasChildNodes()) {
            foreach ($node->childNodes as $child) {
                if ($child->nodeType === XML_ELEMENT_NODE && in_array(strtolower($child->nodeName), $blockTags, true)) {
                    $hasBlockChild = true;
                    break;
                }
                // Check one level inside wrapper spans (e.g. Google Docs <span id="docs-internal-guid-...">)
                if ($child->nodeType === XML_ELEMENT_NODE && strtolower($child->nodeName) === 'span' && $child->hasChildNodes()) {
                    foreach ($child->childNodes as $grandChild) {
                        if ($grandChild->nodeType === XML_ELEMENT_NODE && in_array(strtolower($grandChild->nodeName), $blockTags, true)) {
                            $hasBlockChild = true;
                            break 2;
                        }
                    }
                }
            }
        }

        if ($hasBlockChild) {
            // Walk children in document order, collecting any loose inline runs between block children
            $inlineBuffer = '';
            $flushInline = function () use (&$inlineBuffer, &$entries, $tag, $inOrderedList) {
                $this->pushLinesFromInlineHtml($inlineBuffer, $tag ?: 'p', $inOrderedList, $entries);
                $inlineBuffer = '';
            };

            foreach ($node->childNodes as $child) {
                $childTag = $child->nodeType === XML_ELEMENT_NODE ? strtolower($child->nodeName) : '';
                $childIsBlock = in_array($childTag, $blockTags, true);
                $childIsBlockWrapperSpan = false;

                if ($childTag === 'span' && $child->hasChildNodes()) {
                    foreach ($child->childNodes as $grandChild) {
                        if ($grandChild->nodeType === XML_ELEMENT_NODE && in_array(strtolower($grandChild->nodeName), $blockTags, true)) {
                            $childIsBlockWrapperSpan = true;
                            break;
                        }
                    }
                }

                if ($childIsBlock || $childIsBlockWrapperSpan) {
                    $flushInline();
                    $this->extractEntriesFromNode($child, $dom, $entries, $inOrderedList);
                } else {
                    $inlineBuffer .= $dom->saveHTML($child);
                }
            }
            $flushInline();
            return;
        }

        // Leaf block node (no nested block children): serialize inner HTML and split by <br> / newlines
        $innerHtml = '';
        if ($node->hasChildNodes()) {
            foreach ($node->childNodes as $child) {
                $innerHtml .= $dom->saveHTML($child);
            }
        } elseif ($node->nodeType === XML_TEXT_NODE) {
            $innerHtml = htmlspecialchars($node->nodeValue ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        $this->pushLinesFromInlineHtml($innerHtml, $tag ?: 'p', $inOrderedList, $entries);
    }

    /**
     * Split a leaf inline HTML fragment on <br> and newlines into clean entry records.
     */
    protected function pushLinesFromInlineHtml(string $innerHtml, string $tag, bool $inOrderedList, array &$entries): void
    {
        if (trim($innerHtml) === '') {
            return;
        }

        $isHeadingTag = in_array($tag, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true);

        // Replace <br> with newline markers, keep track of styling per line
        $normalized = preg_replace('/<br\s*\/?>/i', "\n", $innerHtml);
        $rawLines = preg_split('/\r\n|\r|\n/', $normalized);

        // Check if the entire fragment has bold/heading styling (e.g. Google Docs red/bold span)
        $wholeHasHeadingStyle = $isHeadingTag
            || (bool) preg_match('/font-weight\s*:\s*(700|800|900|bold)/i', $innerHtml)
            || (bool) preg_match('/<(strong|b)\b/i', $innerHtml);

        $nonEmptyLines = [];
        foreach ($rawLines as $rawLine) {
            $decoded = html_entity_decode(strip_tags($rawLine), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $cleanText = preg_replace('/[ \t\x{00A0}]+/u', ' ', trim($decoded));
            if ($cleanText !== '') {
                $nonEmptyLines[] = ['raw' => $rawLine, 'text' => $cleanText];
            }
        }

        $lineCount = count($nonEmptyLines);
        foreach ($nonEmptyLines as $lineData) {
            $lineHasOwnBold = (bool) preg_match('/font-weight\s*:\s*(700|800|900|bold)/i', $lineData['raw'])
                || (bool) preg_match('/<(strong|b)\b/i', $lineData['raw']);

            $isHeadingStyle = $isHeadingTag
                || ($lineCount === 1 && $wholeHasHeadingStyle && mb_strlen($lineData['text']) <= 80)
                || ($lineHasOwnBold && mb_strlen($lineData['text']) <= 80);

            $entries[] = [
                'tag' => $tag,
                'text' => $lineData['text'],
                'isHeadingStyle' => $isHeadingStyle,
                'isOrderedList' => $inOrderedList,
            ];
        }
    }

    /**
     * Parse CMS rich-text fullDetails HTML into structured blocks matching
     * faculty.blade.php's exact design:
     * - 'list'         -> .rgu-fp-section + .rgu-fp-section-title + .rgu-fp-list
     * - 'stats'        -> .rgu-fp-section + .rgu-fp-stats-grid + .rgu-fp-stat-card
     * - 'publications' -> .rgu-fp-section + .rgu-fp-section-title + .rgu-fp-publication-list
     * - 'tags'         -> .rgu-fp-section + .rgu-fp-section-title + .rgu-fp-tags
     * - 'raw'          -> lossless fallback inside .rgu-fp-section
     */
    public function parseFullDetails(?string $html): array
    {
        $html = trim((string) $html);
        if ($html === '') {
            return [];
        }

        // Stat section headers (rendered as <h2 class="rgu-fp-section-title"> above a .rgu-fp-stats-grid)
        $statSectionHeaders = [
            'paper publications in journals',
            'paper publication in journals',
            'publications in journals',
            'journal publications',
        ];

        // Known experience / highlight stat card labels
        $statLabels = [
            'total experience',
            'academic experience',
            'teaching experience',
            'industry experience',
            'research experience',
            'research (outside teaching)',
            'national',
            'international',
            'national journals',
            'international journals',
            'scopus',
            'web of science',
            'wos',
            'ugc',
            'ugc care',
            'peer reviewed',
            'indexed',
            'patents published',
            'patents granted',
            'books published',
            'book chapters published',
            'projects',
            'projects undertaken',
            'research projects',
            'consultancy projects',
            'ph.d. guided',
            'ph.d. supervised',
            'phd guided',
            'phd supervised',
            'm.tech guided',
            'm.phil guided',
        ];

        // Labels that are a stat card ONLY when they have an inline value (e.g. "Projects Undertaken: 10")
        // but become a list section when used as a standalone heading followed by project titles
        $dualHeadingOrStatLabels = [
            'projects undertaken',
            'research projects',
        ];

        // Known section heading titles
        $knownHeadings = [
            'qualifications',
            'qualification',
            'educational qualifications',
            'academic qualifications',
            'research interest',
            'research interests',
            'areas of research',
            'area of specialization',
            'areas of specialization',
            'projects undertaken',
            'research projects',
            'any other achievements/awards',
            'any other achievements / awards',
            'achievements & awards',
            'achievements and awards',
            'achievements/awards',
            'achievements',
            'awards',
            'awards & honors',
            'awards and honors',
            'patents',
            'books',
            'book chapters',
            'publications',
            'selected publications',
            'conference publications',
            'professional memberships',
            'memberships',
            'courses taught',
            'subjects taught',
            'work experience',
            'administrative experience',
            'biography',
            'about',
            'profile',
        ];

        $tagSectionHeadings = ['courses taught', 'subjects taught'];
        $publicationSectionHeadings = ['selected publications'];

        $entries = [];

        try {
            $dom = new \DOMDocument('1.0', 'UTF-8');
            libxml_use_internal_errors(true);
            $dom->loadHTML(
                '<?xml encoding="UTF-8"><div id="__rgu_root__">' . $html . '</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
            );
            libxml_clear_errors();

            $root = $dom->getElementById('__rgu_root__');
            if ($root) {
                $this->extractEntriesFromNode($root, $dom, $entries);
            }
        } catch (\Throwable $e) {
            Log::warning('Faculty fullDetails parse warning: ' . $e->getMessage());
        }

        // Ignore placeholder-only content (e.g., empty HTML or just ".")
        $entries = array_values(array_filter($entries, function ($e) {
            $t = trim($e['text'], " \t\n\r\0\x0B.-–—");
            return $t !== '';
        }));

        if (empty($entries)) {
            $plainCheck = trim(strip_tags(html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8')), " \t\n\r\0\x0B\xC2\xA0.-–—");
            return $plainCheck === '' ? [] : [['type' => 'raw', 'html' => $html]];
        }

        $blocks = [];
        $currentSectionIdx = null;
        $currentStatsIdx = null;
        $count = count($entries);

        for ($i = 0; $i < $count; $i++) {
            $entry = $entries[$i];
            $text = $entry['text'];
            $cleanLower = strtolower(rtrim($text, ': '));

            // 0. Check stat section header (e.g. "Paper publications in journals:")
            //    Opens a titled stats grid so National, International, Patents, Books, etc. render as cards under it
            if (in_array($cleanLower, $statSectionHeaders, true)) {
                $currentSectionIdx = null;
                $blocks[] = [
                    'type' => 'stats',
                    'title' => rtrim($text, ': '),
                    'items' => [],
                ];
                $currentStatsIdx = count($blocks) - 1;
                continue;
            }

            // 1. Check inline "Stat Label: Value" (e.g. "National: 3", "International: 20", "Patents Published: 1", "Projects Undertaken: 10")
            $matchedInlineStat = false;
            if (strpos($text, ':') !== false) {
                [$possibleLabel, $possibleVal] = array_map('trim', explode(':', $text, 2));
                $possibleLabelLower = strtolower($possibleLabel);
                $isKnownStat = in_array($possibleLabelLower, $statLabels, true);
                // Inside an active titled stats section (e.g. under "Paper publications in journals"),
                // treat any concise "Label: Value" line as a card under that header too
                $isInlineCardUnderStatsHeader = $currentStatsIdx !== null
                    && !empty($blocks[$currentStatsIdx]['title'])
                    && !in_array($possibleLabelLower, $knownHeadings, true)
                    && mb_strlen($possibleLabel) <= 50
                    && mb_strlen($possibleVal) <= 60;

                if ($possibleVal !== '' && ($isKnownStat || $isInlineCardUnderStatsHeader)) {
                    $currentSectionIdx = null;
                    if ($currentStatsIdx === null) {
                        $blocks[] = ['type' => 'stats', 'title' => null, 'items' => []];
                        $currentStatsIdx = count($blocks) - 1;
                    }
                    $blocks[$currentStatsIdx]['items'][] = [
                        'label' => $possibleLabel,
                        'values' => [$possibleVal],
                        'value' => $possibleVal,
                    ];
                    $matchedInlineStat = true;
                }
            }
            if ($matchedInlineStat) {
                continue;
            }

            // 2. Check standalone stat label followed by value on the next line
            //    (skip dualHeadingOrStatLabels here so standalone "Projects Undertaken:" stays a list section)
            if (in_array($cleanLower, $statLabels, true) && !in_array($cleanLower, $dualHeadingOrStatLabels, true)) {
                $nextVal = '';
                if ($i + 1 < $count) {
                    $nextEntry = $entries[$i + 1];
                    $nextText = $nextEntry['text'];
                    $nextCleanLower = strtolower(rtrim($nextText, ': '));
                    $nextInlineLabel = strpos($nextText, ':') !== false
                        ? strtolower(trim(explode(':', $nextText, 2)[0]))
                        : '';

                    if (
                        !in_array($nextCleanLower, $statLabels, true) &&
                        !in_array($nextCleanLower, $statSectionHeaders, true) &&
                        !in_array($nextInlineLabel, $statLabels, true) &&
                        !in_array($nextCleanLower, $knownHeadings, true) &&
                        !($nextEntry['isHeadingStyle'] && $nextEntry['tag'] !== 'li')
                    ) {
                        $nextVal = $nextText;
                        $i++;
                    }
                }

                $currentSectionIdx = null;
                if ($currentStatsIdx === null) {
                    $blocks[] = ['type' => 'stats', 'title' => null, 'items' => []];
                    $currentStatsIdx = count($blocks) - 1;
                }
                $blocks[$currentStatsIdx]['items'][] = [
                    'label' => rtrim($text, ': '),
                    'values' => [$nextVal !== '' ? $nextVal : '-'],
                    'value' => $nextVal !== '' ? $nextVal : '-',
                ];
                continue;
            }

            // 3. Check section heading (known heading or bold/h1-h6 heading line)
            $isKnownHeading = in_array($cleanLower, $knownHeadings, true);
            $isStyledHeading = $entry['isHeadingStyle'] && $entry['tag'] !== 'li' && !str_ends_with($text, '.');

            if ($isKnownHeading || $isStyledHeading) {
                $currentStatsIdx = null;
                $sectionType = 'list';
                if (in_array($cleanLower, $tagSectionHeadings, true)) {
                    $sectionType = 'tags';
                } elseif (in_array($cleanLower, $publicationSectionHeadings, true)) {
                    $sectionType = 'publications';
                }

                $blocks[] = [
                    'type' => $sectionType,
                    'title' => rtrim($text, ': '),
                    'items' => [],
                ];
                $currentSectionIdx = count($blocks) - 1;
                continue;
            }

            // 4. Regular item belonging to current section
            $currentStatsIdx = null;
            if ($currentSectionIdx === null) {
                $blocks[] = [
                    'type' => $entry['isOrderedList'] ? 'publications' : 'list',
                    'title' => 'Profile Details',
                    'items' => [],
                ];
                $currentSectionIdx = count($blocks) - 1;
            }

            if ($blocks[$currentSectionIdx]['type'] === 'tags' && strpos($text, ',') !== false) {
                foreach (array_filter(array_map('trim', explode(',', $text))) as $tagItem) {
                    $blocks[$currentSectionIdx]['items'][] = $tagItem;
                }
            } else {
                $blocks[$currentSectionIdx]['items'][] = $text;
            }
        }

        // Filter out any empty sections
        $blocks = array_values(array_filter($blocks, function ($block) {
            if (in_array($block['type'], ['list', 'stats', 'publications', 'tags'], true)) {
                return !empty($block['items']);
            }
            return true;
        }));

        if (empty($blocks)) {
            return [['type' => 'raw', 'html' => $html]];
        }

        return $blocks;
    }

    /**
     * Render the dynamic faculty profile page (defaults to ID 6b0fa9755ef6c904c1441edd).
     * Served with no-store headers so any CMS/API update reflects immediately on reload.
     */
    public function show(Request $request, ?string $id = null)
    {
        $facultyId = $id ?: self::DEFAULT_FACULTY_ID;
        $faculty = $this->fetchFacultyById($facultyId);
        $detailBlocks = $faculty ? $this->parseFullDetails($faculty['fullDetails'] ?? '') : [];

        return response()
            ->view('frontend.dynamic.school&faculty.faculty', [
                'faculty' => $faculty,
                'facultyId' => $facultyId,
                'detailBlocks' => $detailBlocks,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * JSON API proxy for https://admin.rgu.ac/api/faculty/{_id}.
     */
    public function getFacultyDetails(Request $request, string $id)
    {
        $faculty = $this->fetchFacultyById($id);
        if (!$faculty) {
            return response()->json([
                'success' => false,
                'message' => 'Faculty not found',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $faculty,
            'blocks' => $this->parseFullDetails($faculty['fullDetails'] ?? ''),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
          ->header('Pragma', 'no-cache');
    }
}
