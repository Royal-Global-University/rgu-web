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

        // Known experience / highlight stat card labels
        $statLabels = [
            'total experience',
            'academic experience',
            'teaching experience',
            'industry experience',
            'research experience',
            'research (outside teaching)',
            'paper publications in journals',
            'paper publication in journals',
            'publications in journals',
            'journal publications',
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

        // Stat labels that can hold multiple sub-lines (e.g. National: 3 | International: 20)
        $multiLineStatLabels = [
            'paper publications in journals',
            'paper publication in journals',
            'publications in journals',
            'journal publications',
            'patents published',
            'patents granted',
        ];

        // Sub-metric prefixes that belong inside a parent stat card (e.g. National: 3, International: 20)
        $subMetricPrefixes = [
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
            'conference',
            'total',
            'published',
            'granted',
            'filed',
            'ongoing',
            'completed',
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

            // 1. Check inline "Stat Label: Value" (e.g. "Total Experience: 16 years", "Projects Undertaken: 10")
            $matchedInlineStat = false;
            if (strpos($text, ':') !== false) {
                [$possibleLabel, $possibleVal] = array_map('trim', explode(':', $text, 2));
                $possibleLabelLower = strtolower($possibleLabel);
                if ($possibleVal !== '' && in_array($possibleLabelLower, $statLabels, true)) {
                    $values = [$possibleVal];

                    // If this is a multi-line stat label (e.g. "Paper publications in journals: National: 3"),
                    // also absorb any immediately following sub-metric lines (e.g. "International: 20")
                    if (in_array($possibleLabelLower, $multiLineStatLabels, true)) {
                        while ($i + 1 < $count) {
                            $peekText = $entries[$i + 1]['text'];
                            $peekLower = strtolower(rtrim($peekText, ': '));
                            $peekPrefix = strpos($peekText, ':') !== false
                                ? strtolower(trim(explode(':', $peekText, 2)[0]))
                                : '';
                            if (
                                $peekPrefix !== '' &&
                                in_array($peekPrefix, $subMetricPrefixes, true) &&
                                !in_array($peekLower, $statLabels, true) &&
                                !in_array($peekLower, $knownHeadings, true)
                            ) {
                                $values[] = $peekText;
                                $i++;
                            } else {
                                break;
                            }
                        }
                    }

                    $currentSectionIdx = null;
                    if ($currentStatsIdx === null) {
                        $blocks[] = ['type' => 'stats', 'items' => []];
                        $currentStatsIdx = count($blocks) - 1;
                    }
                    $blocks[$currentStatsIdx]['items'][] = [
                        'label' => $possibleLabel,
                        'values' => $values,
                        'value' => implode(' | ', $values),
                    ];
                    $matchedInlineStat = true;
                }
            }
            if ($matchedInlineStat) {
                continue;
            }

            // 2. Check standalone stat label followed by value(s) on the next line(s)
            //    (skip dualHeadingOrStatLabels here so standalone "Projects Undertaken:" stays a list section)
            if (in_array($cleanLower, $statLabels, true) && !in_array($cleanLower, $dualHeadingOrStatLabels, true)) {
                $values = [];
                $isMultiLine = in_array($cleanLower, $multiLineStatLabels, true);

                while ($i + 1 < $count) {
                    $nextEntry = $entries[$i + 1];
                    $nextText = $nextEntry['text'];
                    $nextCleanLower = strtolower(rtrim($nextText, ': '));
                    $nextInlineLabel = strpos($nextText, ':') !== false
                        ? strtolower(trim(explode(':', $nextText, 2)[0]))
                        : '';

                    // Stop if the next line is another stat label, known section heading, or styled heading
                    if (
                        in_array($nextCleanLower, $statLabels, true) ||
                        in_array($nextInlineLabel, $statLabels, true) ||
                        in_array($nextCleanLower, $knownHeadings, true) ||
                        ($nextEntry['isHeadingStyle'] && $nextEntry['tag'] !== 'li')
                    ) {
                        break;
                    }

                    if ($isMultiLine) {
                        // Consume sub-metric lines ("National: 3", "International: 20") or the first value line
                        $isSubMetric = ($nextInlineLabel !== '' && in_array($nextInlineLabel, $subMetricPrefixes, true));
                        if (empty($values) || $isSubMetric) {
                            $values[] = $nextText;
                            $i++;
                            if (!$isSubMetric) {
                                break;
                            }
                        } else {
                            break;
                        }
                    } else {
                        $values[] = $nextText;
                        $i++;
                        break;
                    }
                }

                $currentSectionIdx = null;
                if ($currentStatsIdx === null) {
                    $blocks[] = ['type' => 'stats', 'items' => []];
                    $currentStatsIdx = count($blocks) - 1;
                }
                $blocks[$currentStatsIdx]['items'][] = [
                    'label' => rtrim($text, ': '),
                    'values' => !empty($values) ? $values : ['-'],
                    'value' => !empty($values) ? implode(' | ', $values) : '-',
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
     * Check whether a DOMNode contains any block-level descendant.
     */
    protected function nodeHasBlockDescendant(\DOMNode $node): bool
    {
        $blockTags = ['p', 'div', 'section', 'article', 'blockquote', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'li', 'table'];
        if (!$node->hasChildNodes()) {
            return false;
        }
        foreach ($node->childNodes as $child) {
            if ($child->nodeType === XML_ELEMENT_NODE) {
                if (in_array(strtolower($child->nodeName), $blockTags, true)) {
                    return true;
                }
                if ($this->nodeHasBlockDescendant($child)) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Convert an inline DOM subtree into HTML segments of h1 (for <strong>/<b>)
     * and h3 (for all other text), turning <br> into separate lines.
     */
    protected function convertInlineNodeToH1H3(\DOMNode $container, \DOMDocument $dom, bool $insideStrong = false): array
    {
        $segments = []; // each: ['type' => 'h1'|'h3'|'br', 'html' => string]

        $walk = function (\DOMNode $node, bool $isStrong) use (&$walk, &$segments, $dom) {
            if ($node->nodeType === XML_TEXT_NODE) {
                $rawText = $node->nodeValue ?? '';
                if (preg_match('/\r\n|\r|\n/', $rawText)) {
                    $lines = preg_split('/\r\n|\r|\n/', $rawText);
                    foreach ($lines as $idx => $line) {
                        if ($line !== '') {
                            $segments[] = [
                                'type' => $isStrong ? 'h1' : 'h3',
                                'html' => htmlspecialchars($line, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                            ];
                        }
                        if ($idx < count($lines) - 1) {
                            $segments[] = ['type' => 'br', 'html' => ''];
                        }
                    }
                } elseif ($rawText !== '') {
                    $segments[] = [
                        'type' => $isStrong ? 'h1' : 'h3',
                        'html' => htmlspecialchars($rawText, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                    ];
                }
                return;
            }

            if ($node->nodeType !== XML_ELEMENT_NODE) {
                return;
            }

            $tag = strtolower($node->nodeName);
            if ($tag === 'br') {
                $segments[] = ['type' => 'br', 'html' => ''];
                return;
            }

            if ($tag === 'strong' || $tag === 'b') {
                foreach ($node->childNodes as $child) {
                    $walk($child, true);
                }
                return;
            }

            if (in_array($tag, ['em', 'i', 'u', 'sup', 'sub', 'a'], true)) {
                $inner = '';
                foreach ($node->childNodes as $child) {
                    $inner .= $dom->saveHTML($child);
                }
                // Check if strong exists inside this inline element
                $childStrong = $isStrong || (bool) preg_match('/<(strong|b)\b/i', $inner);
                if ($tag === 'a' && $node instanceof \DOMElement) {
                    $href = htmlspecialchars($node->getAttribute('href'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $safeInner = strip_tags($inner, '<em><i><u><sup><sub>');
                    $segments[] = [
                        'type' => $childStrong ? 'h1' : 'h3',
                        'html' => '<a href="' . $href . '" target="_blank" rel="noopener noreferrer">' . $safeInner . '</a>',
                    ];
                } else {
                    $safeInner = strip_tags($inner, '<em><i><u><sup><sub><a>');
                    $segments[] = [
                        'type' => $childStrong ? 'h1' : 'h3',
                        'html' => "<{$tag}>{$safeInner}</{$tag}>",
                    ];
                }
                return;
            }

            foreach ($node->childNodes as $child) {
                $walk($child, $isStrong);
            }
        };

        foreach ($container->childNodes as $child) {
            $walk($child, $insideStrong);
        }

        // Merge consecutive segments of the same type (h1 or h3), split cleanly on br
        $merged = [];
        foreach ($segments as $seg) {
            if ($seg['type'] === 'br') {
                $merged[] = $seg;
                continue;
            }
            $plainSeg = trim(html_entity_decode(strip_tags($seg['html']), ENT_QUOTES | ENT_HTML5, 'UTF-8'), " \t\xC2\xA0");
            if ($plainSeg === '') {
                // Keep whitespace only if appending to an existing same-type segment
                if (!empty($merged) && $merged[count($merged) - 1]['type'] === $seg['type']) {
                    $merged[count($merged) - 1]['html'] .= ' ';
                }
                continue;
            }
            if (!empty($merged) && $merged[count($merged) - 1]['type'] === $seg['type']) {
                $merged[count($merged) - 1]['html'] .= $seg['html'];
            } else {
                $merged[] = $seg;
            }
        }

        return $merged;
    }

    /**
     * Render formatted HTML recursively:
     * - Text inside <strong>/<b> becomes <h1 class="rgu-fp-detail-h1">
     * - All other text becomes <h3 class="rgu-fp-detail-h3">
     * - <br> / empty break blocks become separate lines
     * - <ol>/<ul>/<li> and <table> retain their structure with h1/h3 text inside
     */
    protected function renderFormattedNode(\DOMNode $node, \DOMDocument $dom): string
    {
        if ($node->nodeType === XML_TEXT_NODE) {
            $txt = trim(html_entity_decode($node->nodeValue ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'), " \t\n\r\0\x0B\xC2\xA0");
            if ($txt === '') {
                return '';
            }
            $lines = preg_split('/\r\n|\r|\n/', trim($node->nodeValue ?? ''));
            $out = '';
            foreach ($lines as $line) {
                $cleanLine = trim($line);
                if ($cleanLine !== '') {
                    $out .= '<h3 class="rgu-fp-detail-h3">' . htmlspecialchars($cleanLine, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</h3>';
                }
            }
            return $out;
        }

        if ($node->nodeType !== XML_ELEMENT_NODE) {
            return '';
        }

        $tag = strtolower($node->nodeName);

        if ($tag === 'br') {
            return '<div class="rgu-fp-line-break"></div>';
        }

        if ($tag === 'table') {
            return $dom->saveHTML($node);
        }

        if ($tag === 'ol' || $tag === 'ul') {
            $itemsHtml = '';
            foreach ($node->childNodes as $child) {
                if ($child->nodeType === XML_ELEMENT_NODE && strtolower($child->nodeName) === 'li') {
                    $liContent = $this->renderFormattedNode($child, $dom);
                    if (trim($liContent) !== '') {
                        $itemsHtml .= '<li>' . $liContent . '</li>';
                    }
                }
            }
            return $itemsHtml !== '' ? "<{$tag}>{$itemsHtml}</{$tag}>" : '';
        }

        if ($tag === 'li') {
            // Flatten nested divs/p inside li into clean h1/h3 content
            $segs = $this->convertInlineNodeToH1H3($node, $dom);
            $out = '';
            foreach ($segs as $seg) {
                if ($seg['type'] === 'br') {
                    $out .= '<br>';
                } else {
                    $trimmed = trim($seg['html']);
                    if ($trimmed !== '') {
                        $cls = $seg['type'] === 'h1' ? 'rgu-fp-detail-h1' : 'rgu-fp-detail-h3';
                        $out .= "<{$seg['type']} class=\"{$cls}\">{$trimmed}</{$seg['type']}>";
                    }
                }
            }
            // Strip trailing <br> inside li
            return preg_replace('/(?:<br\s*\/?>\s*)+$/i', '', $out);
        }

        // If node wraps block children (e.g. root wrapper, nested divs/spans), walk its children
        if ($this->nodeHasBlockDescendant($node)) {
            $out = '';
            foreach ($node->childNodes as $child) {
                $out .= $this->renderFormattedNode($child, $dom);
            }
            return $out;
        }

        // Leaf block (<p>, <div>, <h1>-<h6>, <span>, <strong>, etc.)
        $isHeadingOrStrongTag = in_array($tag, ['h1', 'h2', 'strong', 'b'], true);
        $segs = $this->convertInlineNodeToH1H3($node, $dom, $isHeadingOrStrongTag);

        // Check if this leaf block has only <br> (blank line spacer)
        $hasText = false;
        $hasBr = false;
        foreach ($segs as $seg) {
            if ($seg['type'] === 'br') {
                $hasBr = true;
            } elseif (trim(strip_tags($seg['html'])) !== '') {
                $hasText = true;
            }
        }

        if (!$hasText) {
            return $hasBr ? '<div class="rgu-fp-line-break"></div>' : '';
        }

        $out = '';
        foreach ($segs as $seg) {
            if ($seg['type'] === 'br') {
                $out .= '<div class="rgu-fp-line-break"></div>';
            } else {
                $trimmed = trim($seg['html']);
                if ($trimmed !== '') {
                    $cls = $seg['type'] === 'h1' ? 'rgu-fp-detail-h1' : 'rgu-fp-detail-h3';
                    $out .= "<{$seg['type']} class=\"{$cls}\">{$trimmed}</{$seg['type']}>";
                }
            }
        }
        return $out;
    }

    /**
     * Sanitize and format CMS fullDetails HTML so it renders cleanly one by one
     * in a single card box:
     * - Text inside <strong>/<b> -> <h1 class="rgu-fp-detail-h1">
     * - All remaining text       -> <h3 class="rgu-fp-detail-h3">
     * - <br> / spacer blocks     -> separate lines
     */
    public function formatFullDetailsHtml(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        // Ignore placeholder-only content (e.g. "." or empty <p><br></p>)
        $plainCheck = trim(
            strip_tags(html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8')),
            " \t\n\r\0\x0B\xC2\xA0.-–—"
        );
        if ($plainCheck === '') {
            return '';
        }

        try {
            $dom = new \DOMDocument('1.0', 'UTF-8');
            libxml_use_internal_errors(true);
            $dom->loadHTML(
                '<?xml encoding="UTF-8"><div id="__rgu_root__">' . $html . '</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
            );
            libxml_clear_errors();

            $root = $dom->getElementById('__rgu_root__');
            if (!$root) {
                return $html;
            }

            // Strip unsafe tags (script, style, iframe)
            $xpath = new \DOMXPath($dom);
            foreach ($xpath->query('//*[@id="__rgu_root__"]//*[self::script or self::style or self::iframe]') as $badNode) {
                $badNode->parentNode?->removeChild($badNode);
            }

            $out = $this->renderFormattedNode($root, $dom);

            // Collapse multiple consecutive line-break spacers into a single clean break
            $out = preg_replace('/(?:\s*<div class="rgu-fp-line-break"><\/div>\s*){2,}/i', '<div class="rgu-fp-line-break"></div>', $out);

            // Remove leading/trailing line-break spacers
            $out = preg_replace('/^(?:\s*<div class="rgu-fp-line-break"><\/div>)+/i', '', $out);
            $out = preg_replace('/(?:\s*<div class="rgu-fp-line-break"><\/div>)+$/i', '', $out);

            return trim($out);
        } catch (\Throwable $e) {
            Log::warning('Faculty fullDetails format warning: ' . $e->getMessage());
            return $html;
        }
    }

    /**
     * Render the dynamic faculty profile page (defaults to ID 6b0fa9755ef6c904c1441edd).
     * Served with no-store headers so any CMS/API update reflects immediately on reload.
     */
    public function show(Request $request, ?string $id = null)
    {
        $facultyId = $id ?: self::DEFAULT_FACULTY_ID;
        $faculty = $this->fetchFacultyById($facultyId);
        $formattedDetailsHtml = $faculty ? $this->formatFullDetailsHtml($faculty['fullDetails'] ?? '') : '';

        return response()
            ->view('frontend.dynamic.school&faculty.faculty', [
                'faculty' => $faculty,
                'facultyId' => $facultyId,
                'formattedDetailsHtml' => $formattedDetailsHtml,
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
            'formattedDetailsHtml' => $this->formatFullDetailsHtml($faculty['fullDetails'] ?? ''),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
          ->header('Pragma', 'no-cache');
    }
}
