<?php

namespace App\Services;

use ZipArchive;
use SimpleXMLElement;

class SimpleExcelReader
{
    /**
     * Read an Excel (.xlsx, .xls) or CSV file and return rows as an array of arrays.
     */
    public static function read(string $filePath): array
    {
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        // Check file header
        $handle = @fopen($filePath, 'r');
        $header = $handle ? fread($handle, 1024) : '';
        if ($handle) fclose($handle);

        if (stripos($header, '<html') !== false || stripos($header, '<?xml') !== false || stripos($header, '<table') !== false) {
            return self::readHtmlTable($filePath);
        }

        if ($ext === 'csv' || $ext === 'txt') {
            return self::readCsv($filePath);
        }

        if ($ext === 'xlsx' || self::isZip($filePath)) {
            try {
                $rows = self::readXlsx($filePath);
                if (!empty($rows)) {
                    return $rows;
                }
            } catch (\Throwable $e) {
                // Fallback to CSV reader
            }
        }

        return self::readCsv($filePath);
    }

    private static function isZip(string $filePath): bool
    {
        $handle = @fopen($filePath, 'r');
        if (!$handle) return false;
        $bytes = fread($handle, 4);
        fclose($handle);
        return $bytes === "PK\x03\x04";
    }

    /**
     * Parse native .xlsx using ZipArchive + SimpleXML
     */
    private static function readXlsx(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [];
        }

        // 1. Read shared strings
        $sharedStrings = [];
        $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedStringsXml) {
            $xml = @simplexml_load_string($sharedStringsXml);
            if ($xml) {
                foreach ($xml->children() as $si) {
                    $text = '';
                    if (isset($si->t)) {
                        $text = (string)$si->t;
                    } elseif (isset($si->r)) {
                        foreach ($si->r as $r) {
                            if (isset($r->t)) {
                                $text .= (string)$r->t;
                            }
                        }
                    }
                    $sharedStrings[] = $text;
                }
            }
        }

        // 2. Read sheet1.xml (or first worksheet found)
        $sheetXmlContent = $zip->getFromName('xl/worksheets/sheet1.xml');
        if (!$sheetXmlContent) {
            // Find any sheet in xl/worksheets/
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if (preg_match('#xl/worksheets/sheet\d+\.xml#i', $name)) {
                    $sheetXmlContent = $zip->getFromIndex($i);
                    break;
                }
            }
        }

        $zip->close();

        if (!$sheetXmlContent) {
            return [];
        }

        $xml = @simplexml_load_string($sheetXmlContent);
        if (!$xml || !isset($xml->sheetData)) {
            return [];
        }

        $rows = [];
        foreach ($xml->sheetData->row as $row) {
            $rowArr = [];
            $maxCol = 0;

            foreach ($row->c as $c) {
                $r = (string)$c['r'];
                $colIdx = self::colLetterToIndex($r);
                $type = (string)$c['t'];

                $val = '';
                if ($type === 's') {
                    $idx = (int)$c->v;
                    $val = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr' && isset($c->is->t)) {
                    $val = (string)$c->is->t;
                } elseif (isset($c->v)) {
                    $val = (string)$c->v;
                }

                $rowArr[$colIdx] = trim($val);
                if ($colIdx > $maxCol) {
                    $maxCol = $colIdx;
                }
            }

            // Fill empty holes so columns align
            $normalizedRow = [];
            for ($i = 0; $i <= $maxCol; $i++) {
                $normalizedRow[$i] = $rowArr[$i] ?? '';
            }

            if (!empty(array_filter($normalizedRow, fn($v) => $v !== ''))) {
                $rows[] = $normalizedRow;
            }
        }

        return $rows;
    }

    private static function colLetterToIndex(string $cellRef): int
    {
        if (preg_match('/^([A-Z]+)/i', $cellRef, $matches)) {
            $colStr = strtoupper($matches[1]);
            $num = 0;
            $len = strlen($colStr);
            for ($i = 0; $i < $len; $i++) {
                $num = $num * 26 + (ord($colStr[$i]) - ord('A') + 1);
            }
            return $num - 1;
        }
        return 0;
    }

    /**
     * Read CSV with automatic delimiter detection (, or ; or \t)
     */
    private static function readCsv(string $filePath): array
    {
        $handle = @fopen($filePath, 'r');
        if (!$handle) return [];

        $firstLine = fgets($handle);
        rewind($handle);

        $delimiter = ',';
        if ($firstLine) {
            $semicolonCount = substr_count($firstLine, ';');
            $commaCount = substr_count($firstLine, ',');
            $tabCount = substr_count($firstLine, "\t");

            if ($semicolonCount > $commaCount && $semicolonCount > $tabCount) {
                $delimiter = ';';
            } elseif ($tabCount > $commaCount && $tabCount > $semicolonCount) {
                $delimiter = "\t";
            }
        }

        $rows = [];
        while (($data = fgetcsv($handle, 4096, $delimiter)) !== false) {
            $cleaned = array_map(function($val) {
                // Remove UTF-8 BOM if present
                $val = preg_replace('/^\xEF\xBB\xBF/', '', trim($val));
                return $val;
            }, $data);

            if (!empty(array_filter($cleaned, fn($v) => $v !== ''))) {
                $rows[] = $cleaned;
            }
        }
        fclose($handle);
        return $rows;
    }

    /**
     * Read HTML/XML table exported by Excel or web applications
     */
    private static function readHtmlTable(string $filePath): array
    {
        $content = @file_get_contents($filePath);
        if (!$content) return [];

        $rows = [];
        // Match <tr> elements
        if (preg_match_all('/<tr[^>]*>(.*?)<\/tr>/is', $content, $trMatches)) {
            foreach ($trMatches[1] as $tr) {
                // Match <td> or <th>
                if (preg_match_all('/<(?:td|th)[^>]*>(.*?)<\/(?:td|th)>/is', $tr, $cellMatches)) {
                    $row = [];
                    foreach ($cellMatches[1] as $cell) {
                        $text = strip_tags($cell);
                        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $row[] = trim(preg_replace('/\s+/', ' ', $text));
                    }
                    if (!empty(array_filter($row, fn($v) => $v !== ''))) {
                        $rows[] = $row;
                    }
                }
            }
        }

        return $rows;
    }
}
