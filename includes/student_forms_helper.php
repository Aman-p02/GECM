<?php
/**
 * Student Section Downloadable PDF Forms Helper
 * Manages official Student Section form PDFs (e.g., GTU Cancellation Form, NOC / No Due Form).
 */

if (!function_exists('gecmGetDefaultStudentForms')) {
    function gecmGetDefaultStudentForms(): array {
        return [
            'gtu_cancellation_form' => [
                'form_key' => 'gtu_cancellation_form',
                'form_title' => 'GTU Enrollment Cancellation Form',
                'section_name' => 'Admission Cancellation',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ],
            'no_due_certificate_form' => [
                'form_key' => 'no_due_certificate_form',
                'form_title' => 'No Due Certificate (NOC) Form',
                'section_name' => 'Admission Cancellation & No Due Certificate',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ],
            'institute_transfer_guj_guideline' => [
                'form_key' => 'institute_transfer_guj_guideline',
                'form_title' => 'Gujarat Government Institute Transfer Rule Guideline',
                'section_name' => 'Institute Transfer',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ],
            'institute_transfer_cte_rule' => [
                'form_key' => 'institute_transfer_cte_rule',
                'form_title' => 'CTE Rule for Institute Transfer',
                'section_name' => 'Institute Transfer',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ],
            'institute_transfer_notice_form' => [
                'form_key' => 'institute_transfer_notice_form',
                'form_title' => 'Student College Transfer Notice & Form (31/08/2023)',
                'section_name' => 'Institute Transfer',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ],
            'gtu_online_services_circular' => [
                'form_key' => 'gtu_online_services_circular',
                'form_title' => 'GTU Circular for Online Services for Students',
                'section_name' => 'GTU Certificates',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ],
            'bonafide_application_form' => [
                'form_key' => 'bonafide_application_form',
                'form_title' => 'Bonafide / Character Certificate Application Form',
                'section_name' => 'Bonafide / Character Certificate',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ],
            'name_correction_first_year_form' => [
                'form_key' => 'name_correction_first_year_form',
                'form_title' => 'Name Correction Application (First Year / D to D)',
                'section_name' => 'Name Correction',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ],
            'name_correction_gtu_marksheet_form' => [
                'form_key' => 'name_correction_gtu_marksheet_form',
                'form_title' => 'Name Correction Application (GTU Mark Sheet)',
                'section_name' => 'Name Correction',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ],
            'transcript_hngu_manual_pdf' => [
                'form_key' => 'transcript_hngu_manual_pdf',
                'form_title' => 'User Manual for Document Verification',
                'section_name' => 'Transcript',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ],
            'student_education_verification_pdf' => [
                'form_key' => 'student_education_verification_pdf',
                'form_title' => 'Student Education Verification Document',
                'section_name' => 'Student Education Verification',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ],
            'chapter_iste_list_pdf' => [
                'form_key' => 'chapter_iste_list_pdf',
                'form_title' => 'List of Student Enrolled for ISTE Chapter',
                'section_name' => 'Student Chapters (ISTE)',
                'file_path' => null,
                'file_size' => null,
                'original_name' => null,
                'updated_at' => null
            ]
        ];
    }
}

if (!function_exists('gecmGetDefaultSsipDocuments')) {
    function gecmGetDefaultSsipDocuments(): array {
        return [
            'ssip_proposal_attachment_pdf' => [
                'form_key' => 'ssip_proposal_attachment_pdf',
                'form_title' => 'Submission of Proposal (Attachment as per slide no.12)',
                'section_name' => 'SSIP Cell (How to Apply)'
            ],
            'ssip_comparative_statement_pdf' => [
                'form_key' => 'ssip_comparative_statement_pdf',
                'form_title' => 'Comparative Statement (Attachment as per slide no.15)',
                'section_name' => 'SSIP Cell (How to Apply)'
            ],
            'ssip_poc_1_0_pdf' => [
                'form_key' => 'ssip_poc_1_0_pdf',
                'form_title' => 'List of approved PoCs (SSIP 1.0)',
                'section_name' => 'SSIP Cell (Approved Lists)'
            ],
            'ssip_poc_2_0_pdf' => [
                'form_key' => 'ssip_poc_2_0_pdf',
                'form_title' => 'List of approved PoCs (SSIP 2.0)',
                'section_name' => 'SSIP Cell (Approved Lists)'
            ],
            'ssip_soic_list_pdf' => [
                'form_key' => 'ssip_soic_list_pdf',
                'form_title' => 'List of Student Open Innovation Projects (SOIC) under SSIP',
                'section_name' => 'SSIP Cell (Approved Lists)'
            ]
        ];
    }
}

if (!function_exists('gecmGetDefaultDicDocuments')) {
    function gecmGetDefaultDicDocuments(): array {
        return [
            'dic_gtu_gecm_mou' => [
                'form_key' => 'dic_gtu_gecm_mou',
                'form_title' => 'MoU between GTU and GEC-Modasa',
                'section_name' => 'DIC Cell (MoUs & Documents)',
                'file_path' => 'https://drive.google.com/file/d/1gbcTSRP-GMaZq2G79or1o9u_PvI6S3h1/view?usp=sharing',
                'file_size' => 'LINK',
                'original_name' => 'Google Doc / External Link'
            ]
        ];
    }
}

if (!function_exists('gecmGetDefaultUbaDocuments')) {
    function gecmGetDefaultUbaDocuments(): array {
        return [
            'uba_details_pdf' => [
                'form_key' => 'uba_details_pdf',
                'form_title' => 'UBA Details',
                'section_name' => 'UBA Cell (Official Documents)',
                'file_path' => 'uploads/cell_activities/uba/UBA.pdf',
                'file_size' => 'PDF',
                'original_name' => 'UBA.pdf'
            ]
        ];
    }
}

if (!function_exists('gecmResolveStudentFormPdf')) {
    function gecmResolveStudentFormPdf(array $formsMap, string $key, string $rootDir): ?array {
        $entry = $formsMap[$key] ?? null;
        if (!$entry || empty($entry['file_path'])) return null;
        $rel = ltrim((string)$entry['file_path'], '/');
        $disk = rtrim($rootDir, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
        if (!is_file($disk)) return null;
        return [
            'rel_path' => $rel,
            'file_size' => !empty($entry['file_size']) ? (string)$entry['file_size'] : 'PDF'
        ];
    }
}

if (!function_exists('gecmResolveStudentDocument')) {
    function gecmResolveStudentDocument(array $formsMap, string $key, string $rootDir, string $rootPath = '../'): ?array {
        $entry = $formsMap[$key] ?? null;
        if (!$entry || empty($entry['file_path'])) return null;

        $raw = trim((string)$entry['file_path']);
        if (preg_match('#^https?://#i', $raw) && filter_var($raw, FILTER_VALIDATE_URL)) {
            $lower = strtolower($raw);
            $icon = 'fa-file-alt';
            if (strpos($lower, 'spreadsheets') !== false || preg_match('/\.(xlsx|xls|csv)(\?|$)/', $lower)) {
                $icon = 'fa-file-excel';
            } elseif (strpos($lower, 'document') !== false || preg_match('/\.(docx|doc)(\?|$)/', $lower)) {
                $icon = 'fa-file-word';
            } elseif (strpos($lower, 'presentation') !== false || preg_match('/\.(pptx|ppt)(\?|$)/', $lower)) {
                $icon = 'fa-file-powerpoint';
            } elseif (preg_match('/\.pdf(\?|$)/', $lower)) {
                $icon = 'fa-file-pdf';
            }
            return [
                'href' => $raw,
                'is_external' => true,
                'icon' => $icon
            ];
        }

        $rel = ltrim($raw, '/');
        $disk = rtrim($rootDir, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
        if (!is_file($disk)) return null;

        $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
        $icon = 'fa-file-alt';
        if (in_array($ext, ['xlsx', 'xls', 'csv'], true)) {
            $icon = 'fa-file-excel';
        } elseif (in_array($ext, ['docx', 'doc'], true)) {
            $icon = 'fa-file-word';
        } elseif (in_array($ext, ['pptx', 'ppt'], true)) {
            $icon = 'fa-file-powerpoint';
        } elseif ($ext === 'pdf') {
            $icon = 'fa-file-pdf';
        }

        return [
            'href' => $rootPath . $rel,
            'is_external' => false,
            'icon' => $icon
        ];
    }
}

if (!function_exists('gecmEnsureStudentFormsTable')) {
    function gecmEnsureStudentFormsTable($pdo): void {
        if (!$pdo) return;
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS `student_section_forms` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `form_key` VARCHAR(80) NOT NULL UNIQUE,
                `form_title` VARCHAR(255) NOT NULL,
                `section_name` VARCHAR(150) NOT NULL DEFAULT 'Student Section',
                `file_path` VARCHAR(500) DEFAULT NULL,
                `file_size` VARCHAR(40) DEFAULT NULL,
                `original_name` VARCHAR(255) DEFAULT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

            try {
                $pdo->exec("ALTER TABLE `student_section_forms` MODIFY COLUMN `file_path` VARCHAR(500) DEFAULT NULL");
            } catch (Exception $ae) {
                // Ignore if already upgraded
            }

            $defaults = gecmGetDefaultStudentForms();
            $ins = $pdo->prepare("INSERT INTO `student_section_forms` (`form_key`, `form_title`, `section_name`) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE `form_title` = VALUES(`form_title`), `section_name` = VALUES(`section_name`)");
            foreach ($defaults as $def) {
                $ins->execute([$def['form_key'], $def['form_title'], $def['section_name']]);
            }

            // One-time SSIP documents seed (never re-inserts rows once Admin deletes them permanently)
            $markerStmt = $pdo->query("SELECT COUNT(*) FROM `student_section_forms` WHERE `form_key` = 'ssip_defaults_seeded'");
            if ($markerStmt && (int)$markerStmt->fetchColumn() === 0) {
                $insSsip = $pdo->prepare("INSERT IGNORE INTO `student_section_forms` (`form_key`, `form_title`, `section_name`) VALUES (?, ?, ?)");
                foreach (gecmGetDefaultSsipDocuments() as $sDef) {
                    $insSsip->execute([$sDef['form_key'], $sDef['form_title'], $sDef['section_name']]);
                }
                $insSsip->execute(['ssip_defaults_seeded', 'SSIP Defaults Seeded Marker', 'SSIP Internal Marker']);
            }

            // One-time DIC MoU seed (never re-inserts rows once Admin deletes them permanently)
            $dicMarkerStmt = $pdo->query("SELECT COUNT(*) FROM `student_section_forms` WHERE `form_key` = 'dic_defaults_seeded'");
            if ($dicMarkerStmt && (int)$dicMarkerStmt->fetchColumn() === 0) {
                $insDic = $pdo->prepare("INSERT IGNORE INTO `student_section_forms` (`form_key`, `form_title`, `section_name`, `file_path`, `file_size`, `original_name`) VALUES (?, ?, ?, ?, ?, ?)");
                foreach (gecmGetDefaultDicDocuments() as $dDef) {
                    $insDic->execute([
                        $dDef['form_key'],
                        $dDef['form_title'],
                        $dDef['section_name'],
                        $dDef['file_path'] ?? null,
                        $dDef['file_size'] ?? null,
                        $dDef['original_name'] ?? null
                    ]);
                }
                $insDic->execute(['dic_defaults_seeded', 'DIC Defaults Seeded Marker', 'DIC Internal Marker', null, null, null]);
            }

            // One-time UBA Details PDF seed (never re-inserts rows once Admin deletes them permanently)
            $ubaMarkerStmt = $pdo->query("SELECT COUNT(*) FROM `student_section_forms` WHERE `form_key` = 'uba_defaults_seeded'");
            if ($ubaMarkerStmt && (int)$ubaMarkerStmt->fetchColumn() === 0) {
                $insUba = $pdo->prepare("INSERT IGNORE INTO `student_section_forms` (`form_key`, `form_title`, `section_name`, `file_path`, `file_size`, `original_name`) VALUES (?, ?, ?, ?, ?, ?)");
                foreach (gecmGetDefaultUbaDocuments() as $uDef) {
                    $insUba->execute([
                        $uDef['form_key'],
                        $uDef['form_title'],
                        $uDef['section_name'],
                        $uDef['file_path'] ?? null,
                        $uDef['file_size'] ?? null,
                        $uDef['original_name'] ?? null
                    ]);
                }
                $insUba->execute(['uba_defaults_seeded', 'UBA Defaults Seeded Marker', 'UBA Internal Marker', null, null, null]);
            }

            $pdo->exec("DELETE FROM `student_section_forms` WHERE `form_key` IN ('transcript_gtu_info_pdf', 'chapter_iei_mech_list_pdf', 'chapter_iei_civil_list_pdf', 'ssip_presentation_pdf')");
        } catch (Exception $e) {
            error_log('Student section forms table init error: ' . $e->getMessage());
        }
    }
}

if (!function_exists('gecmGetStudentFormsMap')) {
    function gecmGetStudentFormsMap($pdo): array {
        $map = gecmGetDefaultStudentForms();
        if (!$pdo) return $map;

        try {
            gecmEnsureStudentFormsTable($pdo);
            $stmt = $pdo->query("SELECT `form_key`, `form_title`, `section_name`, `file_path`, `file_size`, `original_name`, `updated_at` FROM `student_section_forms`");
            if ($stmt) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $key = (string)($row['form_key'] ?? '');
                    if ($key !== '' && isset($map[$key])) {
                        $map[$key] = array_merge($map[$key], $row);
                    }
                }
            }
        } catch (Exception $e) {
            error_log('Student section forms fetch error: ' . $e->getMessage());
        }
        return $map;
    }
}

if (!function_exists('gecmGetDynamicStudentDocuments')) {
    function gecmGetDynamicStudentDocuments($pdo, string $sectionName): array {
        $rows = [];
        if (!$pdo || $sectionName === '') return $rows;

        try {
            gecmEnsureStudentFormsTable($pdo);
            $stmt = $pdo->prepare("SELECT `form_key`, `form_title`, `section_name`, `file_path`, `file_size`, `original_name`, `updated_at` FROM `student_section_forms` WHERE `section_name` = ? ORDER BY `id` ASC");
            $stmt->execute([$sectionName]);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $key = (string)($row['form_key'] ?? '');
                if ($key !== '') {
                    $rows[$key] = $row;
                }
            }
        } catch (Exception $e) {
            error_log('Dynamic student documents fetch error: ' . $e->getMessage());
        }
        return $rows;
    }
}

if (!function_exists('gecmGetSectionDocuments')) {
    function gecmGetSectionDocuments($pdo, array $sections, array $fallbackList = []): array {
        $rows = [];
        if (!$pdo || empty($sections)) {
            foreach ($fallbackList as $k => $d) {
                $rows[$k] = array_merge([
                    'file_path' => null,
                    'file_size' => null,
                    'original_name' => null,
                    'updated_at' => null
                ], $d);
            }
            return $rows;
        }

        try {
            gecmEnsureStudentFormsTable($pdo);
            $placeholders = implode(',', array_fill(0, count($sections), '?'));
            $stmt = $pdo->prepare("SELECT `form_key`, `form_title`, `section_name`, `file_path`, `file_size`, `original_name`, `updated_at` FROM `student_section_forms` WHERE `section_name` IN ($placeholders) ORDER BY `id` ASC");
            $stmt->execute(array_values($sections));
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $key = (string)($row['form_key'] ?? '');
                if ($key !== '') {
                    $rows[$key] = $row;
                }
            }
        } catch (Exception $e) {
            error_log('Section documents fetch error: ' . $e->getMessage());
        }
        return $rows;
    }
}

if (!function_exists('gecmGetSsipDocuments')) {
    function gecmGetSsipDocuments($pdo): array {
        return gecmGetSectionDocuments(
            $pdo,
            ['SSIP Cell (How to Apply)', 'SSIP Cell (Approved Lists)', 'SSIP Cell (Custom Approval Lists)'],
            gecmGetDefaultSsipDocuments()
        );
    }
}

if (!function_exists('gecmGetDicDocuments')) {
    function gecmGetDicDocuments($pdo): array {
        return gecmGetSectionDocuments(
            $pdo,
            ['DIC Cell (MoUs & Documents)', 'DIC Cell (Custom MoUs)'],
            gecmGetDefaultDicDocuments()
        );
    }
}

if (!function_exists('gecmGetUbaDocuments')) {
    function gecmGetUbaDocuments($pdo): array {
        return gecmGetSectionDocuments(
            $pdo,
            ['UBA Cell (Official Documents)', 'UBA Cell (Custom Documents)'],
            gecmGetDefaultUbaDocuments()
        );
    }
}
