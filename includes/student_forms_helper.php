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

if (!function_exists('gecmEnsureStudentFormsTable')) {
    function gecmEnsureStudentFormsTable($pdo): void {
        if (!$pdo) return;
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS `student_section_forms` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `form_key` VARCHAR(80) NOT NULL UNIQUE,
                `form_title` VARCHAR(255) NOT NULL,
                `section_name` VARCHAR(150) NOT NULL DEFAULT 'Student Section',
                `file_path` VARCHAR(255) DEFAULT NULL,
                `file_size` VARCHAR(40) DEFAULT NULL,
                `original_name` VARCHAR(255) DEFAULT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

            $defaults = gecmGetDefaultStudentForms();
            $ins = $pdo->prepare("INSERT INTO `student_section_forms` (`form_key`, `form_title`, `section_name`) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE `form_title` = VALUES(`form_title`), `section_name` = VALUES(`section_name`)");
            foreach ($defaults as $def) {
                $ins->execute([$def['form_key'], $def['form_title'], $def['section_name']]);
            }
            $pdo->exec("DELETE FROM `student_section_forms` WHERE `form_key` IN ('transcript_gtu_info_pdf', 'chapter_iei_mech_list_pdf', 'chapter_iei_civil_list_pdf')");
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
