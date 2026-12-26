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
            ]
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
            $ins = $pdo->prepare("INSERT IGNORE INTO `student_section_forms` (`form_key`, `form_title`, `section_name`) VALUES (?, ?, ?)");
            foreach ($defaults as $def) {
                $ins->execute([$def['form_key'], $def['form_title'], $def['section_name']]);
            }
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
