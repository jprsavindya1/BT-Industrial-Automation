<?php

namespace App\Services;

use RuntimeException;

class SpreadsheetXlsxService
{
    public const TEMPLATE_HEADERS = [
        'sku',
        'product_name',
        'category',
        'brand',
        'variant_label',
        'variant_option',
        'variant_image_url',
        'price_lkr',
        'stock_status',
        'stock_qty',
        'low_stock_alert',
        'featured',
        'introduction',
        'performance_features',
        'protections',
        'services_included',
        'tech_specs',
        'primary_image_url',
        'gallery_image_urls',
        'datasheet_url',
    ];

    /**
     * Build a ready-to-use .xlsx template binary with realistic multi-variant and single-product sample rows.
     */
    public function buildTemplateBinary(): string
    {
        $rows = [
            self::TEMPLATE_HEADERS,
            [
                'AS180-0.75G-3',
                'AS180 Vector VFD',
                'Inverters and Motor Drives',
                'AStar',
                'KW / HP',
                '0.75kW / 1HP',
                '',
                '79500.00',
                'In Stock',
                '2',
                '5',
                '1',
                'The AS180 series is a heavy-duty industrial variable frequency drive engineered for three-phase AC induction motors.',
                'Energy-Saving Mode:Automatically adjusts V/F output during light loads;Rapid Dynamic Response:Fast torque reaction under sudden load changes;Smooth Tracing Start:Bumpless restart on rotating motors',
                'Output current limit;Converter overload protection;Radiator over-temperature protection',
                'phone,engineer,warranty',
                'Input Voltage:3-Phase 380V AC;Output Frequency:0 - 400 Hz;Control Mode:V/F & Sensorless Vector',
                '',
                '',
                '',
            ],
            [
                'AS180-2.2G-3',
                'AS180 Vector VFD',
                'Inverters and Motor Drives',
                'AStar',
                'KW / HP',
                '2.2kW / 3HP',
                '',
                '112000.00',
                'In Stock',
                '14',
                '5',
                '1',
                'The AS180 series is a heavy-duty industrial variable frequency drive engineered for three-phase AC induction motors.',
                'Energy-Saving Mode:Automatically adjusts V/F output during light loads;Rapid Dynamic Response:Fast torque reaction under sudden load changes',
                'Output current limit;Converter overload protection;Radiator over-temperature protection',
                'phone,engineer,warranty',
                'Input Voltage:3-Phase 380V AC;Output Frequency:0 - 400 Hz;Control Mode:V/F & Sensorless Vector',
                '',
                '',
                '',
            ],
            [
                '6ES7214-1AG40-0XB0',
                'Siemens SIMATIC S7-1200 CPU 1214C',
                'PLCs and Controllers',
                'Siemens',
                'Model / Option',
                '',
                '',
                '68500.00',
                'In Stock',
                '8',
                '3',
                '1',
                'Compact modular PLC with integrated PROFINET interface, high-speed counters, and industrial I/O.',
                'High-Speed Processing:Fast scan cycle for automated production lines;Integrated PROFINET:Seamless HMI and SCADA connectivity',
                'Short-circuit protection;Reverse polarity protection',
                'phone,engineer,warranty',
                'Manufacturer:Siemens;Digital Inputs:14 (24V DC);Digital Outputs:10 (Relay);Communication:PROFINET RJ45',
                '',
                '',
                '',
            ],
        ];

        return $this->createXlsxFromRows($rows);
    }

    /**
     * Export the full catalog (including multi-variant rows) as a template-compatible .xlsx binary.
     */
    public function buildInventoryExportBinary(iterable $products): string
    {
        $rows = [self::TEMPLATE_HEADERS];

        $formatFeatures = static function ($features): string {
            if (!is_array($features)) {
                return '';
            }
            $parts = [];
            foreach ($features as $item) {
                if (is_array($item)) {
                    $title = trim((string) ($item['title'] ?? ''));
                    $desc = trim((string) ($item['description'] ?? ''));
                    if ($title !== '' || $desc !== '') {
                        $parts[] = $title !== '' && $desc !== '' ? "{$title}:{$desc}" : ($title ?: $desc);
                    }
                } elseif (is_string($item) && trim($item) !== '') {
                    $parts[] = trim($item);
                }
            }
            return implode(';', $parts);
        };

        $formatSpecs = static function ($specs): string {
            if (!is_array($specs)) {
                return '';
            }
            $parts = [];
            foreach ($specs as $key => $val) {
                if (is_array($val)) {
                    $label = trim((string) ($val['label'] ?? $key));
                    $value = trim((string) ($val['value'] ?? ''));
                } else {
                    $label = trim((string) $key);
                    $value = trim((string) $val);
                }
                if ($label !== '' || $value !== '') {
                    $parts[] = "{$label}:{$value}";
                }
            }
            return implode(';', $parts);
        };

        $formatServices = static function ($services): string {
            if (!is_array($services)) {
                return 'phone,engineer,warranty';
            }
            $flags = [];
            if (!empty($services['phone_support'])) {
                $flags[] = 'phone';
            }
            if (!empty($services['engineer_support'])) {
                $flags[] = 'engineer';
            }
            if (!empty($services['warranty_claims'])) {
                $flags[] = 'warranty';
            }
            return implode(',', $flags);
        };

        foreach ($products as $product) {
            $categoryName = $product->category?->name ?? '';
            $protectionsStr = is_array($product->protections)
                ? implode(';', array_filter(array_map('trim', $product->protections)))
                : '';
            $galleryStr = $product->galleryImages
                ? $product->galleryImages->map(fn ($img) => $img->image_path)->filter()->implode(',')
                : '';
            $commonTail = [
                (string) ($product->is_featured ? '1' : '0'),
                trim((string) ($product->introduction ?: $product->description ?: '')),
                $formatFeatures($product->performance_features),
                $protectionsStr,
                $formatServices($product->resolvedServicesIncluded()),
                $formatSpecs($product->specifications),
                (string) ($product->image ?? ''),
                $galleryStr,
                (string) ($product->datasheet_path ?? ''),
            ];

            if ($product->variants && $product->variants->count() > 0) {
                foreach ($product->variants as $variant) {
                    $rows[] = array_merge([
                        (string) ($variant->variant_sku ?: $product->sku ?: ''),
                        (string) $product->name,
                        (string) $categoryName,
                        (string) ($product->brand ?? ''),
                        (string) ($product->resolved_variant_label),
                        (string) $variant->label,
                        (string) ($variant->image_url ?? ''),
                        number_format((float) $variant->price, 2, '.', ''),
                        (string) ($variant->stock_status ?: 'In Stock'),
                        (string) ((int) $variant->stock_qty),
                        (string) ((int) $variant->low_stock_threshold),
                    ], $commonTail);
                }
            } else {
                $rows[] = array_merge([
                    (string) ($product->sku ?? ''),
                    (string) $product->name,
                    (string) $categoryName,
                    (string) ($product->brand ?? ''),
                    (string) ($product->resolved_variant_label),
                    '',
                    '',
                    number_format((float) $product->price, 2, '.', ''),
                    (string) ($product->stock_status ?: 'In Stock'),
                    (string) ((int) $product->stock_qty),
                    (string) ((int) $product->low_stock_threshold),
                ], $commonTail);
            }
        }

        return $this->createXlsxFromRows($rows);
    }

    /**
     * Create a valid OOXML .xlsx binary purely in PHP without needing ext-zip.
     */
    public function createXlsxFromRows(array $rows): string
    {
        $sharedStrings = [];
        $sharedStringMap = [];

        $getStringIdx = function (string $val) use (&$sharedStrings, &$sharedStringMap): int {
            if (!array_key_exists($val, $sharedStringMap)) {
                $sharedStringMap[$val] = count($sharedStrings);
                $sharedStrings[] = $val;
            }
            return $sharedStringMap[$val];
        };

        $sheetRowsXml = '';
        foreach ($rows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $cellsXml = '';
            foreach (array_values($row) as $cIdx => $cellVal) {
                $colRef = $this->columnIndexToLetter($cIdx) . $rowNum;
                $valStr = (string) ($cellVal ?? '');
                $styleAttr = $rowNum === 1 ? ' s="1"' : '';

                if ($rowNum > 1 && $cIdx === 5 && is_numeric($valStr) && $valStr !== '') {
                    $cellsXml .= '<c r="' . $colRef . '"' . $styleAttr . '><v>' . $valStr . '</v></c>';
                } else {
                    $sIdx = $getStringIdx($valStr);
                    $cellsXml .= '<c r="' . $colRef . '" t="s"' . $styleAttr . '><v>' . $sIdx . '</v></c>';
                }
            }
            $sheetRowsXml .= '<row r="' . $rowNum . '">' . $cellsXml . '</row>';
        }

        $sharedStringsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . count($sharedStrings) . '" uniqueCount="' . count($sharedStrings) . '">';
        foreach ($sharedStrings as $str) {
            $escaped = htmlspecialchars($str, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $sharedStringsXml .= '<si><t xml:space="preserve">' . $escaped . '</t></si>';
        }
        $sharedStringsXml .= '</sst>';

        $colsXml = '<cols>';
        for ($i = 0; $i < count(self::TEMPLATE_HEADERS); $i++) {
            $width = in_array($i, [8, 9, 10, 12], true) ? 36 : 22;
            $colNum = $i + 1;
            $colsXml .= '<col min="' . $colNum . '" max="' . $colNum . '" width="' . $width . '" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        $sheet1Xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . '<sheetData>' . $sheetRowsXml . '</sheetData>'
            . '</worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF0A101D"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF59E0B"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Products" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>'
            . '</Relationships>';

        $rootRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>'
            . '</Types>';

        return $this->packZip([
            '[Content_Types].xml' => $contentTypesXml,
            '_rels/.rels' => $rootRelsXml,
            'xl/workbook.xml' => $workbookXml,
            'xl/_rels/workbook.xml.rels' => $workbookRelsXml,
            'xl/styles.xml' => $stylesXml,
            'xl/sharedStrings.xml' => $sharedStringsXml,
            'xl/worksheets/sheet1.xml' => $sheet1Xml,
        ]);
    }

    /**
     * Parse an uploaded .xlsx or .csv file into [headers, rows].
     */
    public function parseFile(string $filePath, string $extension): array
    {
        $ext = strtolower($extension);
        if ($ext === 'csv') {
            return $this->parseCsv($filePath);
        }
        if ($ext === 'xlsx') {
            return $this->parseXlsx($filePath);
        }

        throw new RuntimeException('Unsupported file format. Please upload an .xlsx or .csv file.');
    }

    private function parseCsv(string $filePath): array
    {
        $handle = fopen($filePath, 'rb');
        if (!$handle) {
            throw new RuntimeException('Unable to open uploaded CSV file.');
        }

        $rawRows = [];
        while (($data = fgetcsv($handle)) !== false) {
            if (empty($rawRows) && isset($data[0])) {
                $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $data[0]);
            }
            if (count(array_filter($data, fn ($c) => trim((string) $c) !== '')) === 0) {
                continue;
            }
            $rawRows[] = $data;
        }
        fclose($handle);

        if (count($rawRows) < 2) {
            return ['headers' => $rawRows[0] ?? [], 'rows' => []];
        }

        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $rawRows[0]);
        $assocRows = [];
        for ($i = 1; $i < count($rawRows); $i++) {
            $row = $rawRows[$i];
            $assoc = [];
            foreach ($headers as $idx => $h) {
                if ($h !== '') {
                    $assoc[$h] = isset($row[$idx]) ? trim((string) $row[$idx]) : '';
                }
            }
            $assoc['_row_number'] = $i + 1;
            $assocRows[] = $assoc;
        }

        return ['headers' => $headers, 'rows' => $assocRows];
    }

    private function parseXlsx(string $filePath): array
    {
        $binary = file_get_contents($filePath);
        if ($binary === false || strlen($binary) < 22) {
            throw new RuntimeException('Invalid or empty .xlsx file.');
        }

        $entries = $this->unpackZip($binary);

        // Shared strings
        $sharedStrings = [];
        if (isset($entries['xl/sharedStrings.xml'])) {
            $sstXml = @simplexml_load_string($entries['xl/sharedStrings.xml']);
            if ($sstXml) {
                foreach ($sstXml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $text = '';
                        foreach ($si->r as $run) {
                            $text .= (string) ($run->t ?? '');
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }
        }

        // Locate first worksheet path
        $sheetPath = 'xl/worksheets/sheet1.xml';
        if (isset($entries['xl/workbook.xml']) && isset($entries['xl/_rels/workbook.xml.rels'])) {
            $wb = @simplexml_load_string($entries['xl/workbook.xml']);
            $rels = @simplexml_load_string($entries['xl/_rels/workbook.xml.rels']);
            if ($wb && $rels && isset($wb->sheets->sheet[0])) {
                $rAttr = $wb->sheets->sheet[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                $firstRid = (string) ($rAttr['id'] ?? '');
                foreach ($rels->Relationship as $rel) {
                    if ((string) $rel['Id'] === $firstRid) {
                        $target = ltrim((string) $rel['Target'], '/');
                        $sheetPath = str_starts_with($target, 'xl/') ? $target : 'xl/' . $target;
                        break;
                    }
                }
            }
        }

        if (!isset($entries[$sheetPath])) {
            foreach ($entries as $name => $content) {
                if (preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $name)) {
                    $sheetPath = $name;
                    break;
                }
            }
        }

        if (!isset($entries[$sheetPath])) {
            throw new RuntimeException('Could not find worksheet inside .xlsx file.');
        }

        $sheetXml = @simplexml_load_string($entries[$sheetPath]);
        if (!$sheetXml) {
            throw new RuntimeException('Corrupted worksheet XML inside .xlsx file.');
        }

        $parsedGrid = [];
        foreach ($sheetXml->sheetData->row as $rowNode) {
            $rowCells = [];
            $maxCol = -1;
            foreach ($rowNode->c as $c) {
                $ref = (string) ($c['r'] ?? '');
                if (preg_match('/^([A-Z]+)\d+$/i', $ref, $m)) {
                    $colIdx = $this->letterToColumnIndex(strtoupper($m[1]));
                } else {
                    $colIdx = $maxCol + 1;
                }
                if ($colIdx > $maxCol) {
                    $maxCol = $colIdx;
                }

                $type = (string) ($c['t'] ?? '');
                $val = '';
                if ($type === 's') {
                    $idx = (int) ($c->v ?? -1);
                    $val = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    if (isset($c->is->t)) {
                        $val = (string) $c->is->t;
                    } elseif (isset($c->is->r)) {
                        foreach ($c->is->r as $run) {
                            $val .= (string) ($run->t ?? '');
                        }
                    }
                } else {
                    $val = (string) ($c->v ?? '');
                }
                $rowCells[$colIdx] = trim($val);
            }

            if ($maxCol < 0) {
                continue;
            }
            $dense = [];
            $hasContent = false;
            for ($k = 0; $k <= $maxCol; $k++) {
                $cellVal = $rowCells[$k] ?? '';
                if ($cellVal !== '') {
                    $hasContent = true;
                }
                $dense[] = $cellVal;
            }
            if ($hasContent) {
                $parsedGrid[] = [
                    'row_num' => (int) ($rowNode['r'] ?? (count($parsedGrid) + 1)),
                    'cells' => $dense,
                ];
            }
        }

        if (count($parsedGrid) < 2) {
            return ['headers' => $parsedGrid[0]['cells'] ?? [], 'rows' => []];
        }

        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $parsedGrid[0]['cells']);
        $assocRows = [];
        for ($i = 1; $i < count($parsedGrid); $i++) {
            $cells = $parsedGrid[$i]['cells'];
            $assoc = [];
            foreach ($headers as $idx => $h) {
                if ($h !== '') {
                    $assoc[$h] = isset($cells[$idx]) ? trim((string) $cells[$idx]) : '';
                }
            }
            $assoc['_row_number'] = $parsedGrid[$i]['row_num'];
            $assocRows[] = $assoc;
        }

        return ['headers' => $headers, 'rows' => $assocRows];
    }

    private function columnIndexToLetter(int $index): string
    {
        $letter = '';
        while ($index >= 0) {
            $letter = chr(65 + ($index % 26)) . $letter;
            $index = intdiv($index, 26) - 1;
        }
        return $letter;
    }

    private function letterToColumnIndex(string $letters): int
    {
        $index = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }
        return $index - 1;
    }

    private function packZip(array $files): string
    {
        $dataSection = '';
        $centralDir = '';
        $offset = 0;

        foreach ($files as $name => $content) {
            $nameLen = strlen($name);
            $uncompLen = strlen($content);
            $crc = crc32($content);
            $compressed = gzdeflate($content, 6);
            $compLen = strlen($compressed);

            // Local file header (30 bytes + filename)
            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034b50, // signature
                20,         // version needed
                0,          // flags
                8,          // compression method (8 = deflate)
                0,          // mod time
                0,          // mod date
                $crc,
                $compLen,
                $uncompLen,
                $nameLen,
                0           // extra len
            );

            $dataSection .= $localHeader . $name . $compressed;

            // Central directory header (46 bytes + filename)
            $cdHeader = pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014b50, // signature
                20,         // version made by
                20,         // version needed
                0,          // flags
                8,          // compression
                0,          // mod time
                0,          // mod date
                $crc,
                $compLen,
                $uncompLen,
                $nameLen,
                0,          // extra len
                0,          // comment len
                0,          // disk start
                0,          // internal attr
                0,          // external attr
                $offset     // relative offset
            );

            $centralDir .= $cdHeader . $name;
            $offset = strlen($dataSection);
        }

        $count = count($files);
        $cdSize = strlen($centralDir);
        $eocd = pack(
            'VvvvvVVv',
            0x06054b50, // EOCD signature
            0,          // disk number
            0,          // start disk
            $count,     // entries on disk
            $count,     // total entries
            $cdSize,    // size of central dir
            $offset,    // offset of central dir
            0           // comment len
        );

        return $dataSection . $centralDir . $eocd;
    }

    private function unpackZip(string $binary): array
    {
        $eocdPos = strrpos($binary, "\x50\x4b\x05\x06");
        if ($eocdPos === false) {
            throw new RuntimeException('Uploaded .xlsx is not a valid ZIP archive.');
        }

        // Unpack EOCD fields: totalEntries(v), cdSize(V), cdOffset(V)
        $eocdFull = unpack('vdisk/vstartDisk/ventriesDisk/ventriesTotal/VcdSize/VcdOffset/vcommentLen', substr($binary, $eocdPos + 4, 18));

        $pos = $eocdFull['cdOffset'];
        $entries = [];

        for ($i = 0; $i < $eocdFull['entriesTotal']; $i++) {
            if (substr($binary, $pos, 4) !== "\x50\x4b\x01\x02") {
                break;
            }
            $cd = unpack('vverMade/vverNeed/vflags/vmethod/vmtime/vmdate/Vcrc/VcompSize/VuncompSize/vnameLen/vextraLen/vcommentLen/vdisk/vintAttr/VextAttr/VlocalOffset', substr($binary, $pos + 4, 42));
            $name = substr($binary, $pos + 46, $cd['nameLen']);
            $pos += 46 + $cd['nameLen'] + $cd['extraLen'] + $cd['commentLen'];

            $localOffset = $cd['localOffset'];
            if (substr($binary, $localOffset, 4) !== "\x50\x4b\x03\x04") {
                continue;
            }
            $lh = unpack('vnameLen/vextraLen', substr($binary, $localOffset + 26, 4));
            $dataStart = $localOffset + 30 + $lh['nameLen'] + $lh['extraLen'];
            $rawData = substr($binary, $dataStart, $cd['compSize']);

            if ($cd['method'] === 0) {
                $entries[$name] = $rawData;
            } elseif ($cd['method'] === 8) {
                $inflated = @gzinflate($rawData);
                if ($inflated !== false) {
                    $entries[$name] = $inflated;
                }
            }
        }

        return $entries;
    }
}
