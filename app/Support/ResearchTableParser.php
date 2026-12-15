<?php

namespace App\Support;

use DOMDocument;
use DOMElement;

class ResearchTableParser
{
    /**
     * @return list<array{
     *     headers: list<string>,
     *     rows: list<array{
     *         year: string,
     *         cells: list<array{text: string, link: ?string, linkLabel: ?string}>
     *     }>,
     *     years: list<string>
     * }>
     */
    public function extractTables(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }

        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $tables = [];

        foreach ($dom->getElementsByTagName('table') as $tableElement) {
            if (! $tableElement instanceof DOMElement) {
                continue;
            }

            $parsed = $this->parseTable($tableElement);

            if ($parsed['rows'] !== []) {
                $tables[] = $parsed;
            }
        }

        return $tables;
    }

    /**
     * @return array{
     *     headers: list<string>,
     *     rows: list<array{
     *         year: string,
     *         cells: list<array{text: string, link: ?string, linkLabel: ?string}>
     *     }>,
     *     years: list<string>
     * }
     */
    private function parseTable(DOMElement $table): array
    {
        $headers = [];
        $rows = [];
        $yearsMap = [];

        foreach ($table->getElementsByTagName('tr') as $rowIndex => $tr) {
            if (! $tr instanceof DOMElement) {
                continue;
            }

            $cellNodes = [];

            foreach ($tr->childNodes as $child) {
                if ($child instanceof DOMElement && in_array(strtolower($child->tagName), ['th', 'td'], true)) {
                    $cellNodes[] = $child;
                }
            }

            if ($cellNodes === []) {
                continue;
            }

            $allTh = true;

            foreach ($cellNodes as $node) {
                if (strtolower($node->tagName) !== 'th') {
                    $allTh = false;
                    break;
                }
            }

            if ($headers === [] && ($allTh || $rowIndex === 0)) {
                foreach ($cellNodes as $node) {
                    $headers[] = $this->normalizeText($node->textContent);
                }

                continue;
            }

            $cells = [];
            $rowTextCombined = '';
            $hasContent = false;

            foreach ($cellNodes as $node) {
                $text = $this->normalizeText($node->textContent);
                $anchor = $node->getElementsByTagName('a')->item(0);
                $link = null;
                $linkLabel = null;

                if ($anchor instanceof DOMElement && $anchor->hasAttribute('href')) {
                    $href = trim($anchor->getAttribute('href'));

                    if ($href !== '') {
                        $link = $href;
                        $linkLabel = $this->resolveLinkLabel($href, $this->normalizeText($anchor->textContent));
                    }
                }

                if ($text !== '' || $link !== null) {
                    $hasContent = true;
                }

                $rowTextCombined .= ' '.$text;
                $cells[] = [
                    'text' => $text,
                    'link' => $link,
                    'linkLabel' => $linkLabel,
                ];
            }

            if (! $hasContent) {
                continue;
            }

            $year = $this->extractYear($rowTextCombined);

            if ($year !== '') {
                $yearsMap[$year] = true;
            }

            $rows[] = [
                'year' => $year,
                'cells' => $cells,
            ];
        }

        $years = array_keys($yearsMap);
        rsort($years, SORT_STRING);

        return [
            'headers' => $headers,
            'rows' => $rows,
            'years' => $years,
        ];
    }

    private function normalizeText(string $value): string
    {
        $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $collapsed = preg_replace('/\s+/u', ' ', $decoded);

        return trim($collapsed ?? $decoded);
    }

    private function extractYear(string $text): string
    {
        if (preg_match('/\b(202[0-9])\b/', $text, $match) === 1) {
            return $match[1];
        }

        return '';
    }

    private function resolveLinkLabel(string $href, string $rawLabel): string
    {
        $lowerHref = strtolower($href);

        if (str_ends_with($lowerHref, '.pdf')) {
            return 'View PDF';
        }

        if (preg_match('/\.(jpe?g|png|webp|gif)(\?.*)?$/', $lowerHref) === 1) {
            return 'View Image';
        }

        $lowerLabel = strtolower($rawLabel);

        if ($lowerLabel === '' || $lowerLabel === 'click here' || $lowerLabel === 'view') {
            return 'View Document';
        }

        return $rawLabel;
    }
}
