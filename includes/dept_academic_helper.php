<?php
/**
 * Shared Helper for Department Academic Calendars, Instruction Materials,
 * Learning Resources, and Instruction Feedback (per dept_code).
 *
 * Reversible Rollback SQL (if needed manually):
 *   DROP TABLE IF EXISTS department_academic_calendars;
 *   DROP TABLE IF EXISTS department_instruction_materials;
 *   DROP TABLE IF EXISTS department_learning_resources;
 *   DROP TABLE IF EXISTS department_instruction_feedback;
 */

/**
 * Ensure required department tables exist and seed initial ME records once.
 */
function ensureDeptAcademicSchema($pdo) {
    static $initialized = false;
    if ($initialized || !$pdo) {
        return;
    }
    $initialized = true;

    try {
        $calExistsStmt = $pdo->query("SHOW TABLES LIKE 'department_academic_calendars'");
        $calExisted = ($calExistsStmt && $calExistsStmt->rowCount() > 0);

        $resExistsStmt = $pdo->query("SHOW TABLES LIKE 'department_learning_resources'");
        $resExisted = ($resExistsStmt && $resExistsStmt->rowCount() > 0);

        $fbExistsStmt = $pdo->query("SHOW TABLES LIKE 'department_instruction_feedback'");
        $fbExisted = ($fbExistsStmt && $fbExistsStmt->rowCount() > 0);

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS department_academic_calendars (
                id INT AUTO_INCREMENT PRIMARY KEY,
                dept_code VARCHAR(16) NOT NULL,
                academic_year VARCHAR(32) NOT NULL,
                term_type VARCHAR(32) NOT NULL DEFAULT 'EVEN Term',
                term_label VARCHAR(100) NOT NULL,
                status_label VARCHAR(24) NOT NULL DEFAULT 'Active',
                file_path VARCHAR(255) DEFAULT NULL,
                file_size VARCHAR(32) DEFAULT NULL,
                display_order INT NOT NULL DEFAULT 0,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_dept_cal (dept_code, is_active, display_order)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS department_instruction_materials (
                id INT AUTO_INCREMENT PRIMARY KEY,
                dept_code VARCHAR(16) NOT NULL,
                semester VARCHAR(32) NOT NULL DEFAULT 'All Semesters',
                subject_code VARCHAR(40) DEFAULT NULL,
                subject_name VARCHAR(150) NOT NULL,
                material_type VARCHAR(60) NOT NULL DEFAULT 'Lecture Notes',
                title VARCHAR(200) NOT NULL,
                description TEXT DEFAULT NULL,
                file_path VARCHAR(255) NOT NULL,
                file_size VARCHAR(32) DEFAULT NULL,
                display_order INT NOT NULL DEFAULT 0,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_dept_mat (dept_code, is_active, display_order)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS department_learning_resources (
                id INT AUTO_INCREMENT PRIMARY KEY,
                dept_code VARCHAR(16) NOT NULL,
                title VARCHAR(160) NOT NULL,
                description TEXT DEFAULT NULL,
                url VARCHAR(500) NOT NULL,
                link_label VARCHAR(100) NOT NULL DEFAULT 'Open Resource',
                icon_class VARCHAR(80) NOT NULL DEFAULT 'fas fa-external-link-alt',
                display_order INT NOT NULL DEFAULT 0,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_dept_res (dept_code, is_active, display_order)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS department_instruction_feedback (
                id INT AUTO_INCREMENT PRIMARY KEY,
                dept_code VARCHAR(16) NOT NULL UNIQUE,
                heading VARCHAR(180) NOT NULL DEFAULT 'Instructional Material Feedback Process',
                subtitle VARCHAR(255) NOT NULL DEFAULT 'Your constructive feedback helps us elevate course clarity, laboratory exercises, and digital learning outcomes.',
                process_description TEXT DEFAULT NULL,
                feedback_url VARCHAR(500) DEFAULT NULL,
                button_label VARCHAR(100) NOT NULL DEFAULT 'Open Feedback Form',
                status_note VARCHAR(255) NOT NULL DEFAULT 'Feedback form links will be activated during the instructional feedback window.',
                is_form_open TINYINT(1) NOT NULL DEFAULT 0,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Normalize legacy Upcoming rows to Archived (only Active & Archived statuses are used)
        $pdo->exec("UPDATE department_academic_calendars SET status_label = 'Archived' WHERE status_label = 'Upcoming'");

        // Seed initial Mechanical Engineering rows once on table creation
        if (!$calExisted) {
            $calSeed = [
                ['ME', '2025-26', 'EVEN Term', 'EVEN 2025-26', 'Active', 1],
                ['ME', '2025-26', 'ODD Term', 'ODD 2025-26', 'Archived', 2],
                ['ME', '2024-25', 'EVEN Term', 'EVEN 2024-25', 'Archived', 3],
                ['ME', '2024-25', 'ODD Term', 'ODD 2024-25 (Revised)', 'Archived', 4],
                ['ME', '2024-25', 'ODD Term', 'ODD 2024-25', 'Archived', 5],
                ['ME', '2023-24', 'EVEN Term', 'EVEN 2023-24 (Revised)', 'Archived', 6],
                ['ME', '2023-24', 'EVEN Term', 'EVEN 2023-24', 'Archived', 7],
                ['ME', '2023-24', 'ODD Term', 'ODD 2023-24', 'Archived', 8],
                ['ME', '2022-23', 'EVEN Term', 'EVEN 2022-23', 'Archived', 9],
                ['ME', '2022-23', 'ODD Term', 'ODD 2022-23', 'Archived', 10],
            ];
            $stmt = $pdo->prepare("
                INSERT INTO department_academic_calendars
                (dept_code, academic_year, term_type, term_label, status_label, display_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?, 1)
            ");
            foreach ($calSeed as $row) {
                $stmt->execute($row);
            }
        }

        if (!$resExisted) {
            $resSeed = [
                [
                    'ME',
                    'NPTEL & SWAYAM Online Courses',
                    'Video courses by IIT & IISc professors in fluid mechanics, heat transfer, CAD/CAM, and dynamics of machines.',
                    'https://nptel.ac.in/',
                    'Visit NPTEL Portal',
                    'fas fa-laptop-code',
                    1
                ],
                [
                    'ME',
                    'Virtual Labs (MoE Govt. of India)',
                    'Remote simulation experiments for mechanical engineering laboratories including thermal engineering and vibration analysis.',
                    'https://www.vlab.co.in/',
                    'Access Virtual Labs',
                    'fas fa-flask',
                    2
                ],
                [
                    'ME',
                    'National Digital Library of India (NDLI)',
                    'Vast repository of academic books, peer-reviewed journals, video lectures, and technical monographs.',
                    'https://ndl.iitkgp.ac.in/',
                    'Explore NDLI',
                    'fas fa-book-reader',
                    3
                ],
                [
                    'ME',
                    'GTU E-Library & Study Portals',
                    'Gujarat Technological University digital question papers, thesis repositories, and instructional guides.',
                    'https://syllabus.gtu.ac.in/',
                    'GTU Syllabus & Materials',
                    'fas fa-drafting-compass',
                    4
                ],
            ];
            $stmt = $pdo->prepare("
                INSERT INTO department_learning_resources
                (dept_code, title, description, url, link_label, icon_class, display_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, 1)
            ");
            foreach ($resSeed as $row) {
                $stmt->execute($row);
            }
        }

        if (!$fbExisted) {
            $stmt = $pdo->prepare("
                INSERT INTO department_instruction_feedback
                (dept_code, heading, subtitle, process_description, feedback_url, button_label, status_note, is_form_open)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                'ME',
                'Instructional Material Feedback Process',
                'Your constructive feedback helps us elevate course clarity, laboratory exercises, and digital learning outcomes.',
                'Department of Mechanical Engineering conducts periodic reviews of lecture notes, lab manuals, and assignments. Students are encouraged to provide objective evaluation on content depth, clarity, and industry relevance.',
                '',
                'Open Feedback Form',
                'Feedback form links will be activated during the instructional feedback window.',
                0
            ]);
        }
    } catch (Exception $e) {
        error_log('ensureDeptAcademicSchema error: ' . $e->getMessage());
    }
}

/**
 * Validate external/direct HTTP(S) URLs safely to avoid javascript: XSS payloads.
 */
function gecmSanitizeDirectLink($rawUrl) {
    $url = trim((string)$rawUrl);
    if ($url === '') {
        return '';
    }
    if (!preg_match('#^https?://#i', $url) && strpos($url, '//') !== 0) {
        if (strpos($url, ':') === false && preg_match('/^[a-z0-9.-]+\.[a-z]{2,}/i', $url)) {
            $url = 'https://' . $url;
        } else {
            return '';
        }
    }
    $parsed = @parse_url($url);
    $scheme = strtolower($parsed['scheme'] ?? '');
    if (!in_array($scheme, ['http', 'https'], true)) {
        return '';
    }
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
}

/**
 * Safely delete an uploaded file scoped under uploads/.
 */
function gecmDeleteDeptAsset($relativePath) {
    $clean = trim((string)$relativePath);
    if ($clean === '' || strpos($clean, 'uploads/') !== 0) {
        return;
    }
    $clean = str_replace(['../', '..\\'], '', $clean);
    $baseUploads = realpath(__DIR__ . '/../uploads');
    if (!$baseUploads) {
        return;
    }
    $relSub = ltrim(substr($clean, strlen('uploads/')), '/\\');
    $fullPath = $baseUploads . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relSub);
    if (file_exists($fullPath) && is_file($fullPath)) {
        @unlink($fullPath);
    }
}

/**
 * Mark other academic calendars in a department as Archived so only the latest stays Active.
 */
function gecmArchiveOtherDeptCalendars($pdo, $deptCode, $excludeId = 0) {
    if (!$pdo) {
        return;
    }
    if ($excludeId > 0) {
        $stmt = $pdo->prepare("UPDATE department_academic_calendars SET status_label = 'Archived' WHERE dept_code = ? AND id != ?");
        $stmt->execute([$deptCode, (int)$excludeId]);
    } else {
        $stmt = $pdo->prepare("UPDATE department_academic_calendars SET status_label = 'Archived' WHERE dept_code = ?");
        $stmt->execute([$deptCode]);
    }
}

/**
 * Fetch department academic calendars with the Active entry always first on top.
 */
function gecmFetchDeptCalendars($pdo, $deptCode, $activeOnly = false) {
    if (!$pdo) {
        return [];
    }
    $where = $activeOnly ? "dept_code = ? AND is_active = 1" : "dept_code = ?";
    $stmt = $pdo->prepare("
        SELECT * FROM department_academic_calendars
        WHERE {$where}
        ORDER BY (status_label = 'Active') DESC, academic_year DESC, display_order ASC, id DESC
    ");
    $stmt->execute([$deptCode]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
