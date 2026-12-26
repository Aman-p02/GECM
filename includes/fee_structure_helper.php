<?php
/**
 * Fee Structure Database Helper & Native XLSX/CSV Spreadsheet Parser
 * Zero external dependencies: uses PHP ZipArchive + SimpleXML (with LIBXML_NONET) for .xlsx and fgetcsv for .csv.
 */

if (!function_exists('gecmGetDefaultFeeStructure')) {
    function gecmGetDefaultFeeStructure(): array {
        return [
            'id' => 0,
            'term_title' => 'Fee Structure of Odd Term 2025-26',
            'term_date' => '18/08/2025',
            'norms_note' => 'Government Engineering College, Modasa accepts fees as per rules and regulations laid down by the Government of Gujarat from time to time. Currently, male students are charged with tuition fees of Rs. 1500/year while it is waived for female students.',
            'headers' => [
                'Type of Fee',
                'BE 1st Year',
                'BE Sem 3(Reg), 5, 7',
                'BE 3(Reg), 5, 7 Girls & Boys TFW',
                'BE Sem 3 D2D',
                'ME Sem 1 All',
                'ME Sem 3 Boys',
                'ME Sem 3 Girls & TFW Boys'
            ],
            'rows' => [
                ['type' => 'normal', 'cells' => ['Govt. Education Fee', '0', '750', '0', '0', '0', '1500', '0']],
                ['type' => 'normal', 'cells' => ['Govt. Workshop / Lab Fee', '200', '100', '100', '100', '200', '200', '200']],
                ['type' => 'normal', 'cells' => ['Govt. Library Fee', '200', '100', '100', '100', '200', '200', '200']],
                ['type' => 'normal', 'cells' => ['Govt. Locker Fee', '20', '10', '10', '10', '10', '10', '10']],
                ['type' => 'subtotal', 'cells' => ['Total Govt. Fee (Rs)', '420', '960', '210', '210', '410', '1910', '410']],
                ['type' => 'normal', 'cells' => ['Non Govt. Gymkhana Fee', '300', '150', '150', '150', '150', '150', '150']],
                ['type' => 'normal', 'cells' => ['Non Govt. Student Welfare Fund', '100', '50', '50', '50', '50', '50', '50']],
                ['type' => 'normal', 'cells' => ['Non Govt. Internal Exam', '400', '200', '200', '200', '200', '200', '200']],
                ['type' => 'normal', 'cells' => ['Non Govt. GTU Affiliation Fee', '0', '0', '0', '0', '0', '0', '0']],
                ['type' => 'normal', 'cells' => ['Non Govt. Caution Money', '50', '0', '0', '50', '50', '0', '0']],
                ['type' => 'normal', 'cells' => ['Non Govt. Thelesamia Fee', '150', '0', '0', '150', '150', '0', '0']],
                ['type' => 'normal', 'cells' => ['Non Govt. I Card Charge', '60', '0', '0', '60', '60', '0', '0']],
                ['type' => 'normal', 'cells' => ['GTU Enrollment Fees', '150', '0', '0', '150', '150', '0', '0']],
                ['type' => 'normal', 'cells' => ['Non- Govt. Magazine Fee', '0', '0', '0', '0', '500', '500', '500']],
                ['type' => 'normal', 'cells' => ['Non-Govt Campus Dev.', '0', '0', '0', '0', '500', '500', '500']],
                ['type' => 'subtotal', 'cells' => ['Total Non Govt. Fee', '1210', '400', '400', '810', '1810', '1400', '1400']],
                ['type' => 'grand_total', 'cells' => ['Grand Total Fee (Govt. + Non Govt.)', '1630', '1360', '610', '1020', '2220', '3310', '1810']]
            ],
            'source_filename' => null,
            'source_path' => null,
            'is_active' => 1
        ];
    }
}

if (!function_exists('gecmEnsureFeeStructureTable')) {
    function gecmEnsureFeeStructureTable($pdo): void {
        if (!$pdo) return;
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS `fee_structures` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `term_title` VARCHAR(255) NOT NULL,
                `term_date` VARCHAR(100) NOT NULL DEFAULT '',
                `norms_note` TEXT NULL,
                `headers_json` LONGTEXT NOT NULL,
                `rows_json` LONGTEXT NOT NULL,
                `source_filename` VARCHAR(255) DEFAULT NULL,
                `source_path` VARCHAR(255) DEFAULT NULL,
                `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX `idx_fee_active` (`is_active`, `id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

            $count = (int)$pdo->query("SELECT COUNT(*) FROM `fee_structures`")->fetchColumn();
            if ($count === 0) {
                $def = gecmGetDefaultFeeStructure();
                $stmt = $pdo->prepare("INSERT INTO `fee_structures` (`term_title`, `term_date`, `norms_note`, `headers_json`, `rows_json`, `is_active`) VALUES (?, ?, ?, ?, ?, 1)");
                $stmt->execute([
                    $def['term_title'],
                    $def['term_date'],
                    $def['norms_note'],
                    json_encode($def['headers'], JSON_UNESCAPED_UNICODE),
                    json_encode($def['rows'], JSON_UNESCAPED_UNICODE)
                ]);
            }
        } catch (Exception $e) {
            error_log('Fee structure table init error: ' . $e->getMessage());
        }
    }
}

if (!function_exists('gecmGetActiveFeeStructure')) {
    function gecmGetActiveFeeStructure($pdo): array {
        $fallback = gecmGetDefaultFeeStructure();
        if (!$pdo) return $fallback;

        try {
            gecmEnsureFeeStructureTable($pdo);
            $stmt = $pdo->query("SELECT * FROM `fee_structures` WHERE `is_active` = 1 ORDER BY `id` DESC LIMIT 1");
            $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
            if (!$row) {
                $stmtAny = $pdo->query("SELECT * FROM `fee_structures` ORDER BY `id` DESC LIMIT 1");
                $row = $stmtAny ? $stmtAny->fetch(PDO::FETCH_ASSOC) : null;
            }
            if (!$row) return $fallback;

            $headers = json_decode($row['headers_json'] ?? '[]', true);
            $rows = json_decode($row['rows_json'] ?? '[]', true);
            if (!is_array($headers) || empty($headers) || !is_array($rows) || empty($rows)) {
                return $fallback;
            }

            return [
                'id' => (int)$row['id'],
                'term_title' => $row['term_title'] ?: $fallback['term_title'],
                'term_date' => $row['term_date'] ?? '',
                'norms_note' => $row['norms_note'] ?? $fallback['norms_note'],
                'headers' => $headers,
                'rows' => $rows,
                'source_filename' => $row['source_filename'] ?? null,
                'source_path' => $row['source_path'] ?? null,
                'is_active' => (int)($row['is_active'] ?? 1)
            ];
        } catch (Exception $e) {
            error_log('Fee structure fetch error: ' . $e->getMessage());
            return $fallback;
        }
    }
}

if (!function_exists('gecmColRefToIndex')) {
    function gecmColRefToIndex(string $cellRef): int {
        if (!preg_match('/^([A-Z]+)/i', trim($cellRef), $m)) {
            return -1;
        }
        $letters = strtoupper($m[1]);
        $index = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return $index - 1;
    }
}

if (!function_exists('gecmFormatExcelSerialDate')) {
    function gecmFormatExcelSerialDate($val): ?string {
        if (!is_numeric($val)) return null;
        $num = (float)$val;
        if ($num < 30000 || $num > 70000) return null;
        $unixTs = (int)round(($num - 25569) * 86400);
        return gmdate('d/m/Y', $unixTs);
    }
}

if (!function_exists('gecmFormatCellValue')) {
    function gecmFormatCellValue(string $val): string {
        $trimmed = trim(preg_replace('/\s+/u', ' ', $val));
        if ($trimmed === '') return '';
        if (is_numeric($trimmed) && strpos($trimmed, '.') !== false && preg_match('/^-?\d+\.0+$/', $trimmed)) {
            return (string)(int)$trimmed;
        }
        return $trimmed;
    }
}

if (!function_exists('gecmResolveSheet1Path')) {
    function gecmResolveSheet1Path(ZipArchive $zip): string {
        $defaultPath = 'xl/worksheets/sheet1.xml';
        $workbookXml = $zip->getFromName('xl/workbook.xml');
        $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
        if ($workbookXml === false || $relsXml === false) {
            return $defaultPath;
        }

        $wb = @simplexml_load_string($workbookXml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $rels = @simplexml_load_string($relsXml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        if (!$wb || !$rels) return $defaultPath;

        $wb->registerXPathNamespace('main', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $wb->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
        $sheets = $wb->xpath('//main:sheets/main:sheet');
        if (!$sheets || !isset($sheets[0])) return $defaultPath;

        $attrsR = $sheets[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
        $targetRelId = isset($attrsR['id']) ? (string)$attrsR['id'] : '';
        if ($targetRelId === '') return $defaultPath;

        foreach ($rels->Relationship as $rel) {
            if ((string)$rel['Id'] === $targetRelId) {
                $target = ltrim((string)$rel['Target'], '/');
                if (strpos($target, 'xl/') !== 0) {
                    $target = 'xl/' . $target;
                }
                return $zip->locateName($target) !== false ? $target : $defaultPath;
            }
        }
        return $defaultPath;
    }
}

if (!function_exists('gecmParseXlsxMatrix')) {
    function gecmParseXlsxMatrix(string $filePath): array {
        if (!class_exists('ZipArchive') || !class_exists('SimpleXMLElement')) {
            return ['success' => false, 'error' => 'Server does not have PHP ZipArchive/SimpleXML enabled. Please save the Excel file as CSV (.csv) and upload.'];
        }

        $fh = @fopen($filePath, 'rb');
        $magic = $fh ? fread($fh, 4) : '';
        if ($fh) fclose($fh);
        if ($magic !== "PK\x03\x04") {
            return ['success' => false, 'error' => 'Uploaded .xlsx file is not a valid Excel OpenXML archive. If this is an old .xls file, please Save As .xlsx or .csv in Excel.'];
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return ['success' => false, 'error' => 'Could not open the uploaded .xlsx spreadsheet.'];
        }

        $sharedStrings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $ssDoc = @simplexml_load_string($ssXml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
            if ($ssDoc) {
                $ssDoc->registerXPathNamespace('main', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                foreach ($ssDoc->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string)$si->t;
                    } else {
                        $textParts = [];
                        foreach ($si->r as $r) {
                            if (isset($r->t)) $textParts[] = (string)$r->t;
                        }
                        $sharedStrings[] = implode('', $textParts);
                    }
                }
            }
        }

        $sheetPath = gecmResolveSheet1Path($zip);
        $sheetXml = $zip->getFromName($sheetPath);
        $zip->close();

        if ($sheetXml === false) {
            return ['success' => false, 'error' => 'Could not read the first worksheet inside the uploaded Excel file.'];
        }

        $sheetDoc = @simplexml_load_string($sheetXml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        if (!$sheetDoc || !isset($sheetDoc->sheetData)) {
            return ['success' => false, 'error' => 'Invalid worksheet XML structure inside the uploaded Excel file.'];
        }

        $matrix = [];
        $rowCounter = 0;
        foreach ($sheetDoc->sheetData->row as $row) {
            $rowCounter++;
            if ($rowCounter > 300) break;

            $rowCells = [];
            $sequentialCol = 0;
            $maxCol = -1;

            foreach ($row->c as $cell) {
                $ref = (string)($cell['r'] ?? '');
                $colIdx = $ref !== '' ? gecmColRefToIndex($ref) : $sequentialCol;
                if ($colIdx < 0) $colIdx = $sequentialCol;
                if ($colIdx >= 40) continue;
                $sequentialCol = $colIdx + 1;

                $type = (string)($cell['t'] ?? '');
                $value = '';

                if ($type === 's') {
                    $idx = (int)($cell->v ?? -1);
                    $value = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    if (isset($cell->is->t)) {
                        $value = (string)$cell->is->t;
                    } elseif (isset($cell->is->r)) {
                        $parts = [];
                        foreach ($cell->is->r as $r) {
                            if (isset($r->t)) $parts[] = (string)$r->t;
                        }
                        $value = implode('', $parts);
                    }
                } else {
                    $value = isset($cell->v) ? (string)$cell->v : '';
                }

                $formatted = gecmFormatCellValue($value);
                $rowCells[$colIdx] = $formatted;
                if ($colIdx > $maxCol) $maxCol = $colIdx;
            }

            if ($maxCol >= 0) {
                $denseRow = [];
                for ($c = 0; $c <= $maxCol; $c++) {
                    $denseRow[] = $rowCells[$c] ?? '';
                }
                if (implode('', $denseRow) !== '') {
                    $matrix[] = $denseRow;
                }
            }
        }

        return ['success' => true, 'matrix' => $matrix];
    }
}

if (!function_exists('gecmParseCsvMatrix')) {
    function gecmParseCsvMatrix(string $filePath): array {
        $fh = @fopen($filePath, 'rb');
        if (!$fh) {
            return ['success' => false, 'error' => 'Could not read the uploaded CSV file.'];
        }

        // Strip UTF-8 BOM if present
        $bom = fread($fh, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($fh);
        }

        $matrix = [];
        $rowCounter = 0;
        while (($data = fgetcsv($fh, 0, ',', '"', '\\')) !== false) {
            $rowCounter++;
            if ($rowCounter > 300) break;

            $row = array_map(function ($cell) {
                return gecmFormatCellValue((string)$cell);
            }, array_slice($data, 0, 40));

            if (implode('', $row) !== '') {
                $matrix[] = $row;
            }
        }
        fclose($fh);

        return ['success' => true, 'matrix' => $matrix];
    }
}

if (!function_exists('gecmExtractFeeStructureFromFile')) {
    function gecmExtractFeeStructureFromFile(string $filePath, string $ext, array $overrides = []): array {
        $ext = strtolower($ext);
        if ($ext === 'xlsx') {
            $parsed = gecmParseXlsxMatrix($filePath);
        } elseif ($ext === 'csv') {
            $parsed = gecmParseCsvMatrix($filePath);
        } else {
            return ['success' => false, 'error' => 'Unsupported file format. Please upload an Excel (.xlsx) or CSV (.csv) file.'];
        }

        if (empty($parsed['success'])) {
            return $parsed;
        }

        $matrix = $parsed['matrix'] ?? [];
        if (count($matrix) < 2) {
            return ['success' => false, 'error' => 'The uploaded file does not contain enough rows for a fee structure table.'];
        }

        // Locate header row (prefer row matching "Type of Fee" / "Fee Type" / "Particulars", fallback to first row with >= 3 non-empty cells)
        $headerRowIdx = -1;
        foreach ($matrix as $idx => $row) {
            foreach ($row as $cell) {
                if (preg_match('/^(type\s+of\s+fee|fee\s+type|particulars|fee\s+component|fee\s+head)$/i', trim($cell))) {
                    $headerRowIdx = $idx;
                    break 2;
                }
            }
        }

        if ($headerRowIdx === -1) {
            foreach ($matrix as $idx => $row) {
                $nonEmptyCount = count(array_filter($row, fn($c) => $c !== ''));
                if ($nonEmptyCount >= 3) {
                    $headerRowIdx = $idx;
                    break;
                }
            }
        }

        if ($headerRowIdx === -1) {
            return ['success' => false, 'error' => 'Could not locate table column headers (such as "Type of Fee") in the spreadsheet.'];
        }

        // Extract active column indices from header row
        $rawHeaderRow = $matrix[$headerRowIdx];
        $activeColIndices = [];
        $headers = [];
        foreach ($rawHeaderRow as $cIdx => $val) {
            if ($val !== '') {
                $activeColIndices[] = $cIdx;
                $headers[] = $val;
            }
        }

        if (count($headers) < 2) {
            return ['success' => false, 'error' => 'Header row must contain at least 2 columns (Fee Type and 1+ program columns).'];
        }

        // Detect title & date from rows above headerRowIdx
        $detectedTitle = '';
        $detectedDate = '';
        for ($r = 0; $r < $headerRowIdx; $r++) {
            $nonEmpty = array_values(array_filter($matrix[$r], fn($c) => $c !== ''));
            if (empty($nonEmpty)) continue;

            // Check for Date label + value
            foreach ($matrix[$r] as $cIdx => $cell) {
                if (preg_match('/^date\s*:?$/i', $cell)) {
                    for ($next = $cIdx + 1; $next < count($matrix[$r]); $next++) {
                        if ($matrix[$r][$next] !== '') {
                            $rawDate = $matrix[$r][$next];
                            $serialConv = gecmFormatExcelSerialDate($rawDate);
                            $detectedDate = $serialConv ?? $rawDate;
                            break;
                        }
                    }
                } elseif (preg_match('/^date\s*:\s*(.+)$/i', $cell, $dm)) {
                    $rawDate = trim($dm[1]);
                    $serialConv = gecmFormatExcelSerialDate($rawDate);
                    $detectedDate = $serialConv ?? $rawDate;
                }
            }

            $joined = implode(' ', $nonEmpty);
            if ($detectedTitle === '' && preg_match('/(odd|even)\s+term|fee\s+structure\s+of/i', $joined)) {
                $detectedTitle = $joined;
            }
        }

        if ($detectedTitle === '') {
            for ($r = 0; $r < $headerRowIdx; $r++) {
                $nonEmpty = array_values(array_filter($matrix[$r], fn($c) => $c !== ''));
                $joined = implode(' ', $nonEmpty);
                if ($joined !== '' && !preg_match('/government\s+engineering\s+college/i', $joined) && !preg_match('/^date\s*:/i', $joined)) {
                    $detectedTitle = $joined;
                    break;
                }
            }
        }

        // Extract data rows cleanly mapped to active columns
        $rows = [];
        for ($r = $headerRowIdx + 1; $r < count($matrix); $r++) {
            $srcRow = $matrix[$r];
            $cells = [];
            $nonEmptyInRow = 0;
            foreach ($activeColIndices as $cIdx) {
                $val = $srcRow[$cIdx] ?? '';
                $cells[] = $val;
                if ($val !== '') $nonEmptyInRow++;
            }

            if ($nonEmptyInRow === 0) continue;
            // Skip stray note lines at bottom that only have text in col 0 and empty numeric columns
            if ($nonEmptyInRow === 1 && count($activeColIndices) >= 3) continue;

            $firstCell = $cells[0] ?? '';
            $rowType = 'normal';
            if (preg_match('/grand\s*total/i', $firstCell)) {
                $rowType = 'grand_total';
            } elseif (preg_match('/^total\b/i', $firstCell)) {
                $rowType = 'subtotal';
            }

            $rows[] = [
                'type' => $rowType,
                'cells' => $cells
            ];
        }

        if (empty($rows)) {
            return ['success' => false, 'error' => 'No fee rows were found below the header row in the uploaded file.'];
        }

        $defaultData = gecmGetDefaultFeeStructure();
        $termTitle = trim((string)($overrides['term_title'] ?? '')) ?: ($detectedTitle ?: 'Fee Structure');
        $termDate = trim((string)($overrides['term_date'] ?? '')) ?: $detectedDate;
        $normsNote = trim((string)($overrides['norms_note'] ?? '')) ?: $defaultData['norms_note'];

        return [
            'success' => true,
            'term_title' => $termTitle,
            'term_date' => $termDate,
            'norms_note' => $normsNote,
            'headers' => $headers,
            'rows' => $rows
        ];
    }
}
