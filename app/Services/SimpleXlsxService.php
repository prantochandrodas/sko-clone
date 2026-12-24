<?php

namespace App\Services;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class SimpleXlsxService
{
    /**
     * Read rows from an .xlsx or .csv/.txt spreadsheet into a list of string rows.
     *
     * @return list<list<string>>
     */
    public function readRows(string $path, ?string $originalExtension = null): array
    {
        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException('Uploaded spreadsheet file cannot be read.');
        }

        $extension = strtolower((string) ($originalExtension ?: pathinfo($path, PATHINFO_EXTENSION)));

        if ($extension === 'xlsx') {
            return $this->readXlsxRows($path);
        }

        return $this->readCsvRows($path);
    }

    /**
     * Build a minimal, Excel-compatible .xlsx binary archive from string rows.
     *
     * @param  list<list<string>>  $rows
     */
    public function buildXlsx(array $rows, string $sheetName = 'Committees'): string
    {
        $safeSheetName = $this->escapeXml(mb_substr($sheetName, 0, 31));
        $sheetRowsXml = '';

        foreach (array_values($rows) as $rowIndex => $row) {
            $excelRow = $rowIndex + 1;
            $styleAttr = $rowIndex === 0 ? ' s="1"' : '';
            $cellsXml = '';

            foreach (array_values($row) as $colIndex => $value) {
                $cellRef = $this->columnIndexToLetter($colIndex).$excelRow;
                $escaped = $this->escapeXml((string) $value);
                $cellsXml .= '<c r="'.$cellRef.'" t="inlineStr"'.$styleAttr.'><is><t xml:space="preserve">'.$escaped.'</t></is></c>';
            }

            $sheetRowsXml .= '<row r="'.$excelRow.'">'.$cellsXml.'</row>';
        }

        $maxCols = 0;
        foreach ($rows as $row) {
            $maxCols = max($maxCols, count($row));
        }
        $colsXml = '';
        for ($c = 1; $c <= max($maxCols, 1); $c++) {
            $width = in_array($c, [8, 9, 18, 19, 20], true) ? 34 : 22;
            $colsXml .= '<col min="'.$c.'" max="'.$c.'" width="'.$width.'" customWidth="1"/>';
        }

        $files = [
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                .'<Default Extension="xml" ContentType="application/xml"/>'
                .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
                .'</Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                .'</Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                .'<sheets><sheet name="'.$safeSheetName.'" sheetId="1" r:id="rId1"/></sheets>'
                .'</workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
                .'</Relationships>',
            'xl/styles.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                .'<fonts count="2">'
                .'<font><sz val="11"/><name val="Calibri"/></font>'
                .'<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
                .'</fonts>'
                .'<fills count="3">'
                .'<fill><patternFill patternType="none"/></fill>'
                .'<fill><patternFill patternType="gray125"/></fill>'
                .'<fill><patternFill patternType="solid"><fgColor rgb="FF1557B0"/><bgColor indexed="64"/></patternFill></fill>'
                .'</fills>'
                .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
                .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
                .'<cellXfs count="2">'
                .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
                .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
                .'</cellXfs>'
                .'</styleSheet>',
            'xl/worksheets/sheet1.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                .'<cols>'.$colsXml.'</cols>'
                .'<sheetData>'.$sheetRowsXml.'</sheetData>'
                .'</worksheet>',
        ];

        return $this->createZipArchive($files);
    }

    /** @return list<list<string>> */
    private function readCsvRows(string $path): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Unable to open CSV file.');
        }

        try {
            $firstLine = fgets($handle);
            if ($firstLine === false) {
                return [];
            }

            $firstLine = ltrim($firstLine, "\xEF\xBB\xBF");
            $delimiter = $this->detectDelimiter($firstLine);
            rewind($handle);

            // Skip UTF-8 BOM if present at the start of the file.
            $bom = fread($handle, 3);
            if ($bom !== "\xEF\xBB\xBF") {
                rewind($handle);
            }

            $rows = [];
            while (($row = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
                if ($row === [null]) {
                    continue;
                }
                $rows[] = array_map(fn (?string $cell): string => trim((string) $cell), $row);
            }

            return $rows;
        } finally {
            fclose($handle);
        }
    }

    /** @return list<list<string>> */
    private function readXlsxRows(string $path): array
    {
        $entries = $this->extractZipEntries($path);

        $sharedStrings = [];
        if (isset($entries['xl/sharedStrings.xml'])) {
            $sharedXml = $this->loadXml($entries['xl/sharedStrings.xml']);
            if ($sharedXml !== null) {
                foreach ($sharedXml->si as $si) {
                    $sharedStrings[] = $this->extractTextNode($si);
                }
            }
        }

        $sheetPath = $this->resolveFirstSheetPath($entries);
        if (! isset($entries[$sheetPath])) {
            throw new RuntimeException('No worksheet found inside the uploaded Excel file.');
        }

        $sheetXml = $this->loadXml($entries[$sheetPath]);
        if ($sheetXml === null || ! isset($sheetXml->sheetData)) {
            throw new RuntimeException('Invalid Excel worksheet XML structure.');
        }

        $rows = [];
        foreach ($sheetXml->sheetData->row as $rowNode) {
            $cells = [];
            $maxCol = -1;
            $fallbackCol = 0;

            foreach ($rowNode->c as $cellNode) {
                $ref = (string) ($cellNode['r'] ?? '');
                if ($ref !== '' && preg_match('/^([A-Za-z]+)/', $ref, $matches) === 1) {
                    $colIndex = $this->columnLetterToIndex($matches[1]);
                } else {
                    $colIndex = $fallbackCol;
                }
                $fallbackCol = $colIndex + 1;
                $maxCol = max($maxCol, $colIndex);

                $type = (string) ($cellNode['t'] ?? '');
                $value = match ($type) {
                    's' => $sharedStrings[(int) ($cellNode->v ?? -1)] ?? '',
                    'inlineStr' => isset($cellNode->is) ? $this->extractTextNode($cellNode->is) : '',
                    'b' => ((string) ($cellNode->v ?? '0')) === '1' ? '1' : '0',
                    default => (string) ($cellNode->v ?? ''),
                };

                $cells[$colIndex] = trim($value);
            }

            if ($maxCol < 0) {
                $rows[] = [];

                continue;
            }

            $normalized = [];
            for ($i = 0; $i <= $maxCol; $i++) {
                $normalized[] = $cells[$i] ?? '';
            }
            $rows[] = $normalized;
        }

        return $rows;
    }

    /** @param array<string, string> $entries */
    private function resolveFirstSheetPath(array $entries): string
    {
        if (isset($entries['xl/workbook.xml'], $entries['xl/_rels/workbook.xml.rels'])) {
            $workbookXml = $this->loadXml($entries['xl/workbook.xml']);
            $relsXml = $this->loadXml($entries['xl/_rels/workbook.xml.rels']);

            if ($workbookXml !== null && $relsXml !== null && isset($workbookXml->sheets->sheet[0])) {
                $rAttrs = $workbookXml->sheets->sheet[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                $relId = (string) ($rAttrs['id'] ?? '');

                if ($relId !== '') {
                    foreach ($relsXml->Relationship as $rel) {
                        if ((string) ($rel['Id'] ?? '') === $relId) {
                            $target = ltrim(str_replace('\\', '/', (string) ($rel['Target'] ?? '')), '/');
                            if (str_starts_with($target, 'xl/')) {
                                return $target;
                            }

                            return 'xl/'.ltrim($target, '/');
                        }
                    }
                }
            }
        }

        if (isset($entries['xl/worksheets/sheet1.xml'])) {
            return 'xl/worksheets/sheet1.xml';
        }

        foreach (array_keys($entries) as $name) {
            if (preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $name) === 1) {
                return $name;
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    /** @return array<string, string> */
    private function extractZipEntries(string $path): array
    {
        if (class_exists(ZipArchive::class)) {
            $zip = new ZipArchive;
            if ($zip->open($path) === true) {
                $entries = [];
                for ($i = 0; $i < $zip->numFiles; $i++) {
                    $name = $zip->getNameIndex($i);
                    if ($name === false || str_ends_with($name, '/')) {
                        continue;
                    }
                    $content = $zip->getFromIndex($i);
                    if ($content !== false) {
                        $entries[str_replace('\\', '/', $name)] = $content;
                    }
                }
                $zip->close();

                return $entries;
            }
        }

        return $this->extractZipEntriesPurePhp($path);
    }

    /**
     * Pure-PHP ZIP reader fallback for environments without ext-zip enabled.
     * Supports stored (method 0) and deflate (method 8) entries.
     *
     * @return array<string, string>
     */
    private function extractZipEntriesPurePhp(string $path): array
    {
        $binary = file_get_contents($path);
        if ($binary === false || strlen($binary) < 22) {
            throw new RuntimeException('Uploaded Excel file is invalid or empty.');
        }

        $eocdPos = strrpos($binary, "\x50\x4B\x05\x06");
        if ($eocdPos === false) {
            throw new RuntimeException('Uploaded file is not a valid .xlsx Excel archive.');
        }

        $eocd = unpack('vtotalEntries/VcdSize/VcdOffset', substr($binary, $eocdPos + 10, 10));
        if (! is_array($eocd)) {
            throw new RuntimeException('Unable to read Excel archive directory.');
        }

        $offset = $eocd['cdOffset'];
        $entries = [];

        for ($i = 0; $i < $eocd['totalEntries']; $i++) {
            if (substr($binary, $offset, 4) !== "\x50\x4B\x01\x02") {
                break;
            }

            $cdHeader = unpack(
                'vmethod/vmodTime/vmodDate/Vcrc/VcompSize/VuncompSize/vnameLen/vextraLen/vcommentLen/vdiskStart/vinternalAttr/VexternalAttr/VlocalHeaderOffset',
                substr($binary, $offset + 10, 36)
            );
            if (! is_array($cdHeader)) {
                break;
            }

            $name = substr($binary, $offset + 46, $cdHeader['nameLen']);
            $offset += 46 + $cdHeader['nameLen'] + $cdHeader['extraLen'] + $cdHeader['commentLen'];

            if (str_ends_with($name, '/')) {
                continue;
            }

            $localOffset = $cdHeader['localHeaderOffset'];
            if (substr($binary, $localOffset, 4) !== "\x50\x4B\x03\x04") {
                continue;
            }

            $localHeader = unpack('vnameLen/vextraLen', substr($binary, $localOffset + 26, 4));
            if (! is_array($localHeader)) {
                continue;
            }

            $dataOffset = $localOffset + 30 + $localHeader['nameLen'] + $localHeader['extraLen'];
            $compressed = substr($binary, $dataOffset, $cdHeader['compSize']);

            if ($cdHeader['method'] === 0) {
                $content = $compressed;
            } elseif ($cdHeader['method'] === 8) {
                $inflated = @gzinflate($compressed);
                if ($inflated === false) {
                    throw new RuntimeException("Unable to decompress Excel entry [{$name}].");
                }
                $content = $inflated;
            } else {
                continue;
            }

            $entries[str_replace('\\', '/', $name)] = $content;
        }

        return $entries;
    }

    /**
     * Pure-PHP ZIP writer producing a standard ZIP archive using deflate/stored entries.
     *
     * @param  array<string, string>  $files
     */
    private function createZipArchive(array $files): string
    {
        $localData = '';
        $centralDir = '';
        $offset = 0;
        $count = 0;

        foreach ($files as $name => $content) {
            $name = str_replace('\\', '/', $name);
            $nameLen = strlen($name);
            $uncompSize = strlen($content);
            $crc = crc32($content);

            $deflated = gzdeflate($content, 6);
            if ($deflated !== false && strlen($deflated) < $uncompSize) {
                $method = 8;
                $payload = $deflated;
            } else {
                $method = 0;
                $payload = $content;
            }
            $compSize = strlen($payload);

            $localHeader = "\x50\x4B\x03\x04"
                .pack('vvvvvVVVvv', 20, 0, $method, 0, 0, $crc, $compSize, $uncompSize, $nameLen, 0)
                .$name
                .$payload;

            $centralDir .= "\x50\x4B\x01\x02"
                .pack('vvvvvvVVVvvvvvVV', 20, 20, 0, $method, 0, 0, $crc, $compSize, $uncompSize, $nameLen, 0, 0, 0, 0, 0, $offset)
                .$name;

            $localData .= $localHeader;
            $offset += strlen($localHeader);
            $count++;
        }

        $eocd = "\x50\x4B\x05\x06"
            .pack('vvvvVVv', 0, 0, $count, $count, strlen($centralDir), $offset, 0);

        return $localData.$centralDir.$eocd;
    }

    private function extractTextNode(SimpleXMLElement $node): string
    {
        if (isset($node->t)) {
            return (string) $node->t;
        }

        $text = '';
        foreach ($node->r as $run) {
            $text .= (string) ($run->t ?? '');
        }

        return $text;
    }

    private function loadXml(string $xmlContent): ?SimpleXMLElement
    {
        $previous = libxml_use_internal_errors(true);
        try {
            $xml = simplexml_load_string($xmlContent, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);

            return $xml instanceof SimpleXMLElement ? $xml : null;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    private function detectDelimiter(string $line): string
    {
        $counts = [
            ',' => substr_count($line, ','),
            ';' => substr_count($line, ';'),
            "\t" => substr_count($line, "\t"),
        ];
        arsort($counts);

        return (string) array_key_first($counts);
    }

    private function columnLetterToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        $length = strlen($letters);

        for ($i = 0; $i < $length; $i++) {
            $index = ($index * 26) + (ord($letters[$i]) - 64);
        }

        return max(0, $index - 1);
    }

    private function columnIndexToLetter(int $index): string
    {
        $letter = '';
        $num = $index + 1;

        while ($num > 0) {
            $mod = ($num - 1) % 26;
            $letter = chr(65 + $mod).$letter;
            $num = intdiv($num - $mod, 26);
        }

        return $letter;
    }

    private function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
