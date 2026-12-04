<?php

namespace App\Support;

use ZipArchive;

class SimpleXlsxExporter
{
    /**
     * Build a genuine OpenXML .xlsx file binary string with corporate styling.
     *
     * @param string $sheetTitle
     * @param string $reportTitle
     * @param string $reportSubtitle
     * @param array<int, string> $headers
     * @param array<int, array<int, mixed>> $rows
     * @return string Binary contents of the .xlsx file
     */
    public static function build(
        string $sheetTitle,
        string $reportTitle,
        string $reportSubtitle,
        array $headers,
        array $rows
    ): string {
        $tmpFile = tempnam(sys_get_temp_dir(), 'kw_xlsx_');
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $colCount = max(1, count($headers));
        $lastColLetter = self::colLetter($colCount);

        // Calculate column widths based on headers + content
        $colWidths = [];
        foreach ($headers as $idx => $h) {
            $maxLen = mb_strlen((string) $h, 'UTF-8') + 6;
            foreach ($rows as $r) {
                $val = isset($r[$idx]) ? (string) $r[$idx] : '';
                $len = mb_strlen($val, 'UTF-8') + 4;
                if ($len > $maxLen) {
                    $maxLen = $len;
                }
            }
            $colWidths[$idx] = min(52, max(12, $maxLen));
        }

        $colsXml = '<cols>';
        foreach ($colWidths as $idx => $w) {
            $c = $idx + 1;
            $colsXml .= "<col min=\"{$c}\" max=\"{$c}\" width=\"{$w}\" customWidth=\"1\"/>";
        }
        $colsXml .= '</cols>';

        // Build sheetData rows:
        // Row 1: Corporate Title (style 1)
        // Row 2: Subtitle / Scope (style 2)
        // Row 3: Blank spacer
        // Row 4: Table Headers (style 3 = Navy fill, white bold text, border)
        // Row 5+: Data Rows (style 4 = text border, style 5 = numeric right-aligned border)
        $sheetData = '';

        $sheetData .= '<row r="1" ht="24" customHeight="1">'
            . self::inlineStrCell('A1', $reportTitle, 1)
            . '</row>';

        $sheetData .= '<row r="2" ht="18" customHeight="1">'
            . self::inlineStrCell('A2', $reportSubtitle, 2)
            . '</row>';

        $sheetData .= '<row r="3" ht="8" customHeight="1"></row>';

        // Header Row (Row 4)
        $sheetData .= '<row r="4" ht="24" customHeight="1">';
        foreach ($headers as $idx => $h) {
            $ref = self::colLetter($idx + 1) . '4';
            $sheetData .= self::inlineStrCell($ref, (string) $h, 3);
        }
        $sheetData .= '</row>';

        // Data Rows (Row 5+)
        $rowNum = 5;
        foreach ($rows as $r) {
            $sheetData .= "<row r=\"{$rowNum}\" ht=\"20\" customHeight=\"1\">";
            foreach ($headers as $idx => $_) {
                $ref = self::colLetter($idx + 1) . $rowNum;
                $val = $r[$idx] ?? '';
                if (is_int($val) || is_float($val)) {
                    $styleIdx = is_float($val) ? 6 : 5;
                    $sheetData .= "<c r=\"{$ref}\" s=\"{$styleIdx}\"><v>{$val}</v></c>";
                } else {
                    $sheetData .= self::inlineStrCell($ref, (string) $val, 4);
                }
            }
            $sheetData .= '</row>';
            $rowNum++;
        }

        $mergeCellsXml = '';
        if ($colCount > 1) {
            $mergeCellsXml = "<mergeCells count=\"2\">"
                . "<mergeCell ref=\"A1:{$lastColLetter}1\"/>"
                . "<mergeCell ref=\"A2:{$lastColLetter}2\"/>"
                . "</mergeCells>";
        }

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . '<sheetData>' . $sheetData . '</sheetData>'
            . $mergeCellsXml
            . '</worksheet>';

        $cleanSheetName = mb_substr(preg_replace('/[\\\\\\/?*\\[\\]:]/u', '', $sheetTitle) ?: 'Report', 0, 31, 'UTF-8');

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . self::esc($cleanSheetName) . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1">'
            . '<numFmt numFmtId="164" formatCode="#,##0.00"/>'
            . '</numFmts>'
            . '<fonts count="4">'
            . '<font><sz val="11"/><color rgb="FF1E293B"/><name val="Tahoma"/></font>'
            . '<font><b/><sz val="14"/><color rgb="FF072457"/><name val="Tahoma"/></font>'
            . '<font><sz val="10"/><color rgb="FF64748B"/><name val="Tahoma"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Tahoma"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF072457"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFCBD5E1"/></left>'
            . '<right style="thin"><color rgb="FFCBD5E1"/></right>'
            . '<top style="thin"><color rgb="FFCBD5E1"/></top>'
            . '<bottom style="thin"><color rgb="FFCBD5E1"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="7">'
            // 0: default
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            // 1: Report Title
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"><alignment vertical="center"/></xf>'
            // 2: Report Subtitle
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"><alignment vertical="center"/></xf>'
            // 3: Table Header (Navy bg, white bold, border)
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="center" horizontal="center"/></xf>'
            // 4: Text Data Cell
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1"><alignment vertical="center"/></xf>'
            // 5: Integer Data Cell (#,##0)
            . '<xf numFmtId="3" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1"><alignment vertical="center" horizontal="right"/></xf>'
            // 6: Currency/Decimal Data Cell (#,##0.00)
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1"><alignment vertical="center" horizontal="right"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $wbRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $binary = file_get_contents($tmpFile);
        @unlink($tmpFile);
        return $binary ?: '';
    }

    /**
     * Build a genuine multi-sheet OpenXML .xlsx workbook (e.g., Summary sheet + Detail sheet).
     *
     * @param array<int, array{sheetTitle:string, reportTitle:string, reportSubtitle:string, headers:array<int,string>, rows:array<int,array<int,mixed>>}> $sheets
     */
    public static function buildMultiSheet(array $sheets): string
    {
        if (empty($sheets)) {
            return self::build('Report', 'Report', '', ['No Data'], []);
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'kw_xlsx_multi_');
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $sheetNodes = '';
        $contentTypeOverrides = '';
        $wbRelNodes = '';

        foreach (array_values($sheets) as $i => $sheet) {
            $idx = $i + 1;
            $headers = $sheet['headers'] ?? [];
            $rows = $sheet['rows'] ?? [];
            $colCount = max(1, count($headers));
            $lastColLetter = self::colLetter($colCount);

            $colWidths = [];
            foreach ($headers as $ci => $h) {
                $maxLen = mb_strlen((string) $h, 'UTF-8') + 6;
                foreach ($rows as $r) {
                    $val = isset($r[$ci]) ? (string) $r[$ci] : '';
                    $len = mb_strlen($val, 'UTF-8') + 4;
                    if ($len > $maxLen) $maxLen = $len;
                }
                $colWidths[$ci] = min(52, max(14, $maxLen));
            }
            $colsXml = '<cols>';
            foreach ($colWidths as $ci => $w) {
                $c = $ci + 1;
                $colsXml .= "<col min=\"{$c}\" max=\"{$c}\" width=\"{$w}\" customWidth=\"1\"/>";
            }
            $colsXml .= '</cols>';

            $sheetData = '';
            $sheetData .= '<row r="1" ht="24" customHeight="1">' . self::inlineStrCell('A1', (string) ($sheet['reportTitle'] ?? ''), 1) . '</row>';
            $sheetData .= '<row r="2" ht="18" customHeight="1">' . self::inlineStrCell('A2', (string) ($sheet['reportSubtitle'] ?? ''), 2) . '</row>';
            $sheetData .= '<row r="3" ht="8" customHeight="1"></row>';
            $sheetData .= '<row r="4" ht="24" customHeight="1">';
            foreach ($headers as $ci => $h) {
                $sheetData .= self::inlineStrCell(self::colLetter($ci + 1) . '4', (string) $h, 3);
            }
            $sheetData .= '</row>';

            $rowNum = 5;
            foreach ($rows as $r) {
                $sheetData .= "<row r=\"{$rowNum}\" ht=\"20\" customHeight=\"1\">";
                foreach ($headers as $ci => $_) {
                    $ref = self::colLetter($ci + 1) . $rowNum;
                    $val = $r[$ci] ?? '';
                    if (is_int($val) || is_float($val)) {
                        $styleIdx = is_float($val) ? 6 : 5;
                        $sheetData .= "<c r=\"{$ref}\" s=\"{$styleIdx}\"><v>{$val}</v></c>";
                    } else {
                        $sheetData .= self::inlineStrCell($ref, (string) $val, 4);
                    }
                }
                $sheetData .= '</row>';
                $rowNum++;
            }

            $mergeCellsXml = $colCount > 1
                ? "<mergeCells count=\"2\"><mergeCell ref=\"A1:{$lastColLetter}1\"/><mergeCell ref=\"A2:{$lastColLetter}2\"/></mergeCells>"
                : '';

            $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . $colsXml
                . '<sheetData>' . $sheetData . '</sheetData>'
                . $mergeCellsXml
                . '</worksheet>';

            $zip->addFromString("xl/worksheets/sheet{$idx}.xml", $sheetXml);

            $cleanName = mb_substr(preg_replace('/[\\\\\\/?*\\[\\]:]/u', '', (string) ($sheet['sheetTitle'] ?? "Sheet{$idx}")) ?: "Sheet{$idx}", 0, 31, 'UTF-8');
            $sheetNodes .= '<sheet name="' . self::esc($cleanName) . '" sheetId="' . $idx . '" r:id="rId' . $idx . '"/>';
            $contentTypeOverrides .= '<Override PartName="/xl/worksheets/sheet' . $idx . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $wbRelNodes .= '<Relationship Id="rId' . $idx . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $idx . '.xml"/>';
        }

        $styleRelId = count($sheets) + 1;

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $sheetNodes . '</sheets></workbook>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1"><numFmt numFmtId="164" formatCode="#,##0.00"/></numFmts>'
            . '<fonts count="4">'
            . '<font><sz val="11"/><color rgb="FF1E293B"/><name val="Tahoma"/></font>'
            . '<font><b/><sz val="14"/><color rgb="FF072457"/><name val="Tahoma"/></font>'
            . '<font><sz val="10"/><color rgb="FF64748B"/><name val="Tahoma"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Tahoma"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF072457"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="7">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="center" horizontal="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="3" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1"><alignment vertical="center" horizontal="right"/></xf>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1"><alignment vertical="center" horizontal="right"/></xf>'
            . '</cellXfs></styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . $contentTypeOverrides
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $wbRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $wbRelNodes
            . '<Relationship Id="rId' . $styleRelId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->close();

        $binary = file_get_contents($tmpFile);
        @unlink($tmpFile);
        return $binary ?: '';
    }

    private static function inlineStrCell(string $ref, string $value, int $styleIdx): string
    {
        return '<c r="' . $ref . '" t="inlineStr" s="' . $styleIdx . '"><is><t xml:space="preserve">'
            . self::esc($value)
            . '</t></is></c>';
    }

    private static function esc(string $str): string
    {
        // Strip invalid XML control chars except tab/LF/CR
        $clean = preg_replace('/[^\x09\x0A\x0D\x20-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', $str) ?? '';
        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function colLetter(int $colIndex): string
    {
        $letter = '';
        while ($colIndex > 0) {
            $mod = ($colIndex - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $colIndex = intdiv($colIndex - 1, 26);
        }
        return $letter;
    }
}
