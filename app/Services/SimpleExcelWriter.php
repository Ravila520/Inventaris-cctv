<?php

namespace App\Services;

use ZipArchive;

class SimpleExcelWriter
{
    /**
     * Create a beautifully styled native Microsoft Excel (.xlsx) file with frames (borders),
     * title banner, column widths, zebra striping, and status highlights.
     *
     * @param string $outputPath Absolute file path to save the .xlsx
     * @param array $headers List of header column strings e.g. ['No', 'Nama Kamera', ...]
     * @param array $rows List of data rows e.g. [[1, 'Cam 1', ...], [2, 'Cam 2', ...]]
     * @param array $options Optional metadata like title, subtitle, colWidths
     * @return bool
     */
    public static function createXlsx(string $outputPath, array $headers, array $rows, array $options = []): bool
    {
        $zip = new ZipArchive();
        if ($zip->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return false;
        }

        $title = $options['title'] ?? 'DAFTAR INVENTARIS KAMERA CCTV & INFRASTRUKTUR PT BUKIT ASAM (PERSERO) TBK';
        $subtitle = $options['subtitle'] ?? 'Dokumen Resmi Monitoring & Pemeliharaan Preventif (PM) | PT Nusantara Compnet Integrator';
        $sheetTitle = $options['sheet_name'] ?? 'Inventaris CCTV';

        // 1. [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' .
            '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' .
            '<Default Extension="xml" ContentType="application/xml"/>' .
            '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' .
            '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>' .
            '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' .
            '</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // 2. _rels/.rels
        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' .
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>' .
            '</Relationships>';
        $zip->addFromString('_rels/.rels', $rootRels);

        // 3. xl/_rels/workbook.xml.rels
        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' .
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>' .
            '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>' .
            '</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        // 4. xl/workbook.xml
        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">' .
            '<sheets>' .
            '<sheet name="' . htmlspecialchars($sheetTitle, ENT_XML1, 'UTF-8') . '" sheetId="1" r:id="rId1"/>' .
            '</sheets>' .
            '</workbook>';
        $zip->addFromString('xl/workbook.xml', $workbook);

        // 5. xl/styles.xml
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' .
            '<fonts count="7">' .
            /* 0: Normal text */
            '<font><name val="Calibri"/><sz val="11"/><color rgb="FF0F172A"/></font>' .
            /* 1: Header bold white */
            '<font><b/><name val="Calibri"/><sz val="11"/><color rgb="FFFFFFFF"/></font>' .
            /* 2: Title bold white 14pt */
            '<font><b/><name val="Calibri"/><sz val="14"/><color rgb="FFFFFFFF"/></font>' .
            /* 3: Subtitle white/ice 10pt */
            '<font><name val="Calibri"/><sz val="10"/><color rgb="FFE2E8F0"/></font>' .
            /* 4: Online green bold */
            '<font><b/><name val="Calibri"/><sz val="11"/><color rgb="FF166534"/></font>' .
            /* 5: Offline red bold */
            '<font><b/><name val="Calibri"/><sz val="11"/><color rgb="FF991B1B"/></font>' .
            /* 6: Bold dark text (No, Rate) */
            '<font><b/><name val="Calibri"/><sz val="11"/><color rgb="FF0F172A"/></font>' .
            '</fonts>' .
            '<fills count="9">' .
            /* 0: none */
            '<fill><patternFill patternType="none"/></fill>' .
            /* 1: gray125 */
            '<fill><patternFill patternType="gray125"/></fill>' .
            /* 2: Deep PTBA Navy (Title) */
            '<fill><patternFill patternType="solid"><fgColor rgb="FF0B2545"/></patternFill></fill>' .
            /* 3: Slate Blue (Subtitle) */
            '<fill><patternFill patternType="solid"><fgColor rgb="FF134074"/></patternFill></fill>' .
            /* 4: Dark Navy (Table Header) */
            '<fill><patternFill patternType="solid"><fgColor rgb="FF1D3557"/></patternFill></fill>' .
            /* 5: Solid White (Row even) */
            '<fill><patternFill patternType="solid"><fgColor rgb="FFFFFFFF"/></patternFill></fill>' .
            /* 6: Light Ice / Slate (Row odd zebra) */
            '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/></patternFill></fill>' .
            /* 7: Light Green Badge */
            '<fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/></patternFill></fill>' .
            /* 8: Light Red Badge */
            '<fill><patternFill patternType="solid"><fgColor rgb="FFFEE2E2"/></patternFill></fill>' .
            '</fills>' .
            '<borders count="3">' .
            /* 0: None */
            '<border><left/><right/><top/><bottom/><diagonal/></border>' .
            /* 1: Thin crisp border around all 4 sides (BINGKAI SEL LENGKAP) */
            '<border>' .
            '<left style="thin"><color rgb="FF94A3B8"/></left>' .
            '<right style="thin"><color rgb="FF94A3B8"/></right>' .
            '<top style="thin"><color rgb="FF94A3B8"/></top>' .
            '<bottom style="thin"><color rgb="FF94A3B8"/></bottom>' .
            '<diagonal/>' .
            '</border>' .
            /* 2: Table Header Border with medium bottom */
            '<border>' .
            '<left style="thin"><color rgb="FF64748B"/></left>' .
            '<right style="thin"><color rgb="FF64748B"/></right>' .
            '<top style="thin"><color rgb="FF64748B"/></top>' .
            '<bottom style="medium"><color rgb="FF0F172A"/></bottom>' .
            '<diagonal/>' .
            '</border>' .
            '</borders>' .
            '<cellStyleXfs count="1">' .
            '<xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>' .
            '</cellStyleXfs>' .
            '<cellXfs count="15">' .
            /* s=0: Default */
            '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>' .
            /* s=1: Title Banner (Merged A1:H1) */
            '<xf numFmtId="0" fontId="2" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' .
            /* s=2: Subtitle Banner (Merged A2:H2) */
            '<xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' .
            /* s=3: Header Center */
            '<xf numFmtId="0" fontId="1" fillId="4" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>' .
            /* s=4: Header Left */
            '<xf numFmtId="0" fontId="1" fillId="4" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>' .
            /* s=5: Data Cell Left White */
            '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>' .
            /* s=6: Data Cell Center White */
            '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' .
            /* s=7: Data Cell Center Bold White (No, Rate) */
            '<xf numFmtId="0" fontId="6" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' .
            /* s=8: Data Cell Left Zebra */
            '<xf numFmtId="0" fontId="0" fillId="6" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>' .
            /* s=9: Data Cell Center Zebra */
            '<xf numFmtId="0" fontId="0" fillId="6" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' .
            /* s=10: Data Cell Center Bold Zebra */
            '<xf numFmtId="0" fontId="6" fillId="6" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' .
            /* s=11: Status Online White */
            '<xf numFmtId="0" fontId="4" fillId="7" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' .
            /* s=12: Status Offline White */
            '<xf numFmtId="0" fontId="5" fillId="8" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' .
            /* s=13: Status Online Zebra */
            '<xf numFmtId="0" fontId="4" fillId="7" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' .
            /* s=14: Status Offline Zebra */
            '<xf numFmtId="0" fontId="5" fillId="8" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>' .
            '</cellXfs>' .
            '</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styles);

        // 6. xl/worksheets/sheet1.xml
        $colCount = count($headers) > 0 ? count($headers) : 8;
        $lastColLetter = self::colIndexToLetter($colCount - 1);

        // Custom column widths
        $widths = [
            1 => 8,   // No
            2 => 34,  // Nama Kamera
            3 => 18,  // Alamat IP
            4 => 28,  // Lokasi / Area
            5 => 20,  // Tipe Kamera
            6 => 26,  // Model Perangkat
            7 => 18,  // Status
            8 => 12,  // Rate
        ];

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n" .
            '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . "\n" .
            '  <sheetViews>' . "\n" .
            '    <sheetView tabSelected="1" workbookViewId="0" showGridLines="1"/>' . "\n" .
            '  </sheetViews>' . "\n" .
            '  <sheetFormatPr defaultRowHeight="20"/>' . "\n" .
            '  <cols>' . "\n";

        for ($c = 1; $c <= $colCount; $c++) {
            $w = $widths[$c] ?? 20;
            $sheetXml .= '    <col min="' . $c . '" max="' . $c . '" width="' . $w . '" customWidth="1"/>' . "\n";
        }
        $sheetXml .= '  </cols>' . "\n" .
            '  <sheetData>' . "\n";

        $rowNum = 1;

        // Row 1: Big Title Banner (A1:LastCol1)
        $sheetXml .= '    <row r="' . $rowNum . '" ht="32" customHeight="1">' . "\n";
        for ($c = 0; $c < $colCount; $c++) {
            $ref = self::colIndexToLetter($c) . $rowNum;
            $sheetXml .= '      <c r="' . $ref . '" t="inlineStr" s="1"><is><t>' .
                ($c === 0 ? htmlspecialchars($title, ENT_XML1, 'UTF-8') : '') .
                '</t></is></c>' . "\n";
        }
        $sheetXml .= '    </row>' . "\n";
        $rowNum++;

        // Row 2: Subtitle Banner (A2:LastCol2)
        $sheetXml .= '    <row r="' . $rowNum . '" ht="22" customHeight="1">' . "\n";
        for ($c = 0; $c < $colCount; $c++) {
            $ref = self::colIndexToLetter($c) . $rowNum;
            $sheetXml .= '      <c r="' . $ref . '" t="inlineStr" s="2"><is><t>' .
                ($c === 0 ? htmlspecialchars($subtitle, ENT_XML1, 'UTF-8') : '') .
                '</t></is></c>' . "\n";
        }
        $sheetXml .= '    </row>' . "\n";
        $rowNum++;

        // Row 3: Spacer row
        $sheetXml .= '    <row r="' . $rowNum . '" ht="10" customHeight="1"></row>' . "\n";
        $rowNum++;

        // Row 4: Table Headers
        if (!empty($headers)) {
            $sheetXml .= '    <row r="' . $rowNum . '" ht="26" customHeight="1">' . "\n";
            foreach ($headers as $colIdx => $hText) {
                $ref = self::colIndexToLetter($colIdx) . $rowNum;
                // Center No, IP, Tipe, Status, Rate; Left Nama & Lokasi
                $isCenter = in_array($colIdx, [0, 2, 4, 6, 7]);
                $headerStyle = $isCenter ? 3 : 4;

                $sheetXml .= '      <c r="' . $ref . '" t="inlineStr" s="' . $headerStyle . '"><is><t>' .
                    htmlspecialchars((string)$hText, ENT_XML1, 'UTF-8') .
                    '</t></is></c>' . "\n";
            }
            $sheetXml .= '    </row>' . "\n";
            $rowNum++;
        }

        // Data Rows
        $dataIndex = 0;
        foreach ($rows as $row) {
            $isZebra = ($dataIndex % 2 === 1);
            $sheetXml .= '    <row r="' . $rowNum . '" ht="22" customHeight="1">' . "\n";
            $colIdx = 0;

            foreach ($row as $val) {
                $ref = self::colIndexToLetter($colIdx) . $rowNum;
                $strVal = trim((string)$val);
                $isStatusCol = ($colIdx === 6);
                $isCenterCol = in_array($colIdx, [0, 2, 4, 7]);

                // Determine Cell Style
                if ($isStatusCol) {
                    $isOffline = (stripos($strVal, 'off') !== false || stripos($strVal, 'rusak') !== false || stripos($strVal, 'mati') !== false);
                    $cellStyle = $isOffline ? 12 : 11;
                } elseif ($colIdx === 0 || $colIdx === 7) {
                    // No and Rate: Bold center
                    $cellStyle = $isZebra ? 10 : 7;
                } elseif ($isCenterCol) {
                    $cellStyle = $isZebra ? 9 : 6;
                } else {
                    $cellStyle = $isZebra ? 8 : 5;
                }

                if (is_numeric($val) && !preg_match('/^0[0-9]+/', $strVal) && !str_contains($strVal, '.')) {
                    $sheetXml .= '      <c r="' . $ref . '" s="' . $cellStyle . '"><v>' . $val . '</v></c>' . "\n";
                } else {
                    $sheetXml .= '      <c r="' . $ref . '" t="inlineStr" s="' . $cellStyle . '"><is><t>' .
                        htmlspecialchars($strVal, ENT_XML1, 'UTF-8') .
                        '</t></is></c>' . "\n";
                }
                $colIdx++;
            }
            $sheetXml .= '    </row>' . "\n";
            $rowNum++;
            $dataIndex++;
        }

        $sheetXml .= '  </sheetData>' . "\n";

        // Merged Cells for Title & Subtitle banner
        $sheetXml .= '  <mergeCells count="2">' . "\n" .
            '    <mergeCell ref="A1:' . $lastColLetter . '1"/>' . "\n" .
            '    <mergeCell ref="A2:' . $lastColLetter . '2"/>' . "\n" .
            '  </mergeCells>' . "\n";

        $sheetXml .= '</worksheet>';
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        $zip->close();
        return true;
    }

    public static function colIndexToLetter(int $colIndex): string
    {
        $letter = '';
        while ($colIndex >= 0) {
            $letter = chr($colIndex % 26 + 65) . $letter;
            $colIndex = intdiv($colIndex, 26) - 1;
        }
        return $letter;
    }
}
