<?php
/**
 * GEC MODASA - Cells & Initiatives Activities Helper
 * Handles database queries, schema migration, multi-image gallery support, and fallback datasets
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/cache_helper.php';

/**
 * Ensure cell_activities table exists in database with gallery_images column
 */
function initCellActivitiesTable($pdo) {
    if (!$pdo) return;
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `cell_activities` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `category` VARCHAR(50) NOT NULL,
                `title` VARCHAR(255) NOT NULL,
                `activity_date` DATE DEFAULT NULL,
                `image_url` VARCHAR(255) DEFAULT NULL,
                `gallery_images` TEXT DEFAULT NULL,
                `description` TEXT DEFAULT NULL,
                `external_url` VARCHAR(255) DEFAULT NULL,
                `display_order` INT DEFAULT 0,
                `is_active` TINYINT(1) DEFAULT 1,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX (`category`),
                INDEX (`is_active`),
                INDEX (`activity_date`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        // Ensure gallery_images column exists if table was created previously without it
        try {
            $pdo->exec("ALTER TABLE `cell_activities` ADD COLUMN `gallery_images` TEXT DEFAULT NULL AFTER `image_url`");
        } catch (Exception $e) {
            // Column already exists
        }

        // Ensure patent-specific metadata columns exist
        $patentCols = [
            'patent_category' => "VARCHAR(50) DEFAULT NULL AFTER `category`",
            'patent_status' => "VARCHAR(50) DEFAULT NULL AFTER `patent_category`",
            'faculty_name' => "VARCHAR(255) DEFAULT NULL AFTER `patent_status`",
            'department' => "VARCHAR(100) DEFAULT NULL AFTER `faculty_name`",
            'pub_year' => "INT DEFAULT NULL AFTER `department`"
        ];
        foreach ($patentCols as $col => $def) {
            try {
                $pdo->exec("ALTER TABLE `cell_activities` ADD COLUMN `$col` $def");
            } catch (Exception $e) {
                // Column already exists
            }
        }

        // Auto-seed patents only when zero patent records exist (never delete user-added rows)
        try {
            $patentCount = (int)$pdo->query("SELECT COUNT(*) FROM `cell_activities` WHERE `category` = 'patents'")->fetchColumn();
            if ($patentCount === 0) {
                $fallbacks = getCellActivitiesFallbackData();
                $patentItems = $fallbacks['patents'] ?? [];
                $stmtP = $pdo->prepare("
                    INSERT INTO `cell_activities` 
                    (`category`, `title`, `activity_date`, `description`, `external_url`, `display_order`, `is_active`, `patent_category`, `patent_status`, `faculty_name`, `department`, `pub_year`)
                    VALUES ('patents', ?, ?, ?, ?, ?, 1, ?, ?, ?, ?, ?)
                ");
                $ord = 1;
                foreach ($patentItems as $p) {
                    $stmtP->execute([
                        $p['title'],
                        $p['activity_date'] ?? date('Y-m-d'),
                        $p['description'] ?? '',
                        $p['external_url'] ?? '#',
                        $ord++,
                        $p['patent_category'] ?? 'Utility',
                        $p['patent_status'] ?? 'Published',
                        $p['faculty_name'] ?? '',
                        $p['department'] ?? '',
                        $p['pub_year'] ?? 2024
                    ]);
                }
            }
        } catch (Exception $pe) {
            error_log("Patent auto-seed error: " . $pe->getMessage());
        }

        // Auto-seed pre-configured activities and achievements if table is empty
        seedCellActivitiesIfEmpty($pdo);
    } catch (Exception $e) {
        error_log("Cell activities table init error: " . $e->getMessage());
    }
}

/**
 * Automatically seeds initial institutional activities into database if table is empty
 */
function seedCellActivitiesIfEmpty($pdo) {
    if (!$pdo) return;
    try {
        $count = (int)$pdo->query("SELECT COUNT(*) FROM `cell_activities`")->fetchColumn();
        if ($count === 0) {
            $fallbacks = getCellActivitiesFallbackData();
            $stmt = $pdo->prepare("
                INSERT INTO `cell_activities` 
                (`category`, `title`, `activity_date`, `image_url`, `gallery_images`, `description`, `external_url`, `display_order`, `is_active`, `patent_category`, `patent_status`, `faculty_name`, `department`, `pub_year`)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?, ?, ?)
            ");
            $order = 1;
            foreach ($fallbacks as $catKey => $items) {
                foreach ($items as $item) {
                    $gal = !empty($item['gallery_images']) ? (is_array($item['gallery_images']) ? json_encode($item['gallery_images']) : $item['gallery_images']) : null;
                    $stmt->execute([
                        $item['category'] ?? $catKey,
                        $item['title'] ?? 'Activity',
                        $item['activity_date'] ?? date('Y-m-d'),
                        $item['image_url'] ?? null,
                        $gal,
                        $item['description'] ?? '',
                        $item['external_url'] ?? '#',
                        $order++,
                        $item['patent_category'] ?? null,
                        $item['patent_status'] ?? null,
                        $item['faculty_name'] ?? null,
                        $item['department'] ?? null,
                        $item['pub_year'] ?? null
                    ]);
                }
            }
        }
    } catch (Exception $e) {
        error_log("Cell activities seeding error: " . $e->getMessage());
    }
}

/**
 * Returns comprehensive fallback data for all institutional cells with multiple photos
 */
function getCellActivitiesFallbackData() {
    return [
        'ssip' => [],
        'dic' => [],
        'rusa' => [],
        'gymkhana' => [],
        'finishing_school' => [],
        'wdc' => [],
        'uba' => [],
        'anchor_nodal' => [],
        'student_achievements' => [],
        'faculty_achievements' => [],
        'institute_achievements' => [],
        'patents' => [
            [
                'id' => 1201,
                'category' => 'patents',
                'title' => 'Real-Time Road Safety System with Vehicle Detection, LORA Network, and IoT-Enabled Studs',
                'pub_year' => 2025,
                'activity_date' => '2025-01-01',
                'patent_category' => 'Utility',
                'patent_status' => 'Published',
                'faculty_name' => 'Prof. N. N. Maltare, Prof. Safvan Vahora, and Prof. Priyank V. Patel',
                'department' => 'CE,IT,EC',
                'description' => 'Real-time road safety infrastructure integrating edge vehicle detection sensors, long-range LoRa wireless mesh, and dynamic IoT-enabled road studs to prevent highway accidents.',
                'external_url' => '#'
            ],
            [
                'id' => 1202,
                'category' => 'patents',
                'title' => 'Autonomous Document Distribution Robot with Authentication',
                'pub_year' => 2024,
                'activity_date' => '2024-01-01',
                'patent_category' => 'Design',
                'patent_status' => 'Granted',
                'faculty_name' => 'Prof. Safvan Vahora, Prof. Hiren Patel, Prof. Nilesh Maltare, Prof. Prashant S. Modi, Prof. Bhavik Brahmbhatt, Prof. Priyank Patel, Prof. Mahesh Goyani',
                'department' => 'CE,IT,EC',
                'description' => 'Patented industrial design and mechanics for an indoor autonomous courier robot equipped with biometric and RFID authentication for secure inter-departmental file distribution.',
                'external_url' => '#'
            ],
            [
                'id' => 1203,
                'category' => 'patents',
                'title' => 'Smart Speedometer with Rear-End Collision-Warning Indicator',
                'pub_year' => 2024,
                'activity_date' => '2024-01-01',
                'patent_category' => 'Design',
                'patent_status' => 'Granted',
                'faculty_name' => 'Prof. Safvan Vahora, Prof. Hiren Patel, Prof. Nilesh Maltare, Prof. Prashant S. Modi, Prof. Bhavik Brahmbhatt, Prof. Priyank Patel, Prof. Mahesh Goyani',
                'department' => 'CE,IT,EC',
                'description' => 'Integrated vehicle dashboard interface combining real-time speed monitoring, LiDAR distance calculation, and visual/haptic rear-end collision warning alerts.',
                'external_url' => '#'
            ],
            [
                'id' => 1204,
                'category' => 'patents',
                'title' => 'An IOT Based Pneumatic ICU Hospital Bed with Electric Abs Panel and Railing',
                'pub_year' => 2023,
                'activity_date' => '2023-01-01',
                'patent_category' => 'Utility',
                'patent_status' => 'Published',
                'faculty_name' => 'Prof. Nainesh Nagekar, Prof. Prashant Modi, Prof. Safvan Vahora, Prof. Anil A. Prajapati',
                'department' => 'CE,IT',
                'description' => 'Automated pneumatic patient re-positioning hospital bed with IoT telemetry and pressure-relieving electric ABS side railings for intensive care units.',
                'external_url' => '#'
            ],
            [
                'id' => 1205,
                'category' => 'patents',
                'title' => 'Drunk Driver Alert System (Ddas) Using Iot, Image Processing And Machine Learning to Protect From Accident',
                'pub_year' => 2021,
                'activity_date' => '2021-01-01',
                'patent_category' => 'Utility',
                'patent_status' => 'Published',
                'faculty_name' => 'Prof. Nilesh Maltare, Prof. Safvan A. Vahora, Prof. Viral R. Patel, Prof. Prashant S. Modi',
                'department' => 'CE,IT',
                'description' => 'Computer vision and sensor-fusion in-cabin monitoring architecture detecting driver alcohol impairment and eye closure, triggering automatic throttle de-escalation and alert beacons.',
                'external_url' => '#'
            ],
            [
                'id' => 1206,
                'category' => 'patents',
                'title' => 'Planetary Geared Brushless DC motor powered Ceiling Fan',
                'pub_year' => 2024,
                'activity_date' => '2024-01-01',
                'patent_category' => 'Design',
                'patent_status' => 'Granted',
                'faculty_name' => 'Prof V J Upadhyay',
                'department' => 'Electrical',
                'description' => 'High-torque compact planetary gear housing integrated with an ultra-efficient Brushless DC (BLDC) motor for next-generation silent low-power ceiling fans.',
                'external_url' => '#'
            ],
            [
                'id' => 1207,
                'category' => 'patents',
                'title' => 'AN INTEGRATED DRIVE SYSTEM FOR ELECTRIC VEHICLES WITH ENHANCED EFFICIENCY AND PERFORMANCE',
                'pub_year' => 2024,
                'activity_date' => '2024-01-01',
                'patent_category' => 'Utility',
                'patent_status' => 'Published',
                'faculty_name' => 'Prof D.U.Thakar',
                'department' => 'Electrical',
                'description' => 'Tightly coupled powertrain inverter and regenerative braking control algorithm designed to maximize energy recovery and motor torque output under urban driving cycles.',
                'external_url' => '#'
            ],
            [
                'id' => 1208,
                'category' => 'patents',
                'title' => 'Opinion Mining based Product Ranking System (OMPRS)',
                'pub_year' => 2021,
                'activity_date' => '2021-01-01',
                'patent_category' => 'Utility',
                'patent_status' => 'Published',
                'faculty_name' => 'Dr. Nilesh Maltare',
                'department' => 'IT',
                'description' => 'Natural Language Processing and sentiment polarity mining engine that extracts aspect-level features from consumer review corpora to synthesize reliable multi-criteria product rankings.',
                'external_url' => '#'
            ],
            [
                'id' => 1209,
                'category' => 'patents',
                'title' => 'IOT Enabled Dustbin',
                'pub_year' => 2024,
                'activity_date' => '2024-01-01',
                'patent_category' => 'Design',
                'patent_status' => 'Granted',
                'faculty_name' => 'Prof. Vimal Rathod, Prof. Nilesh Goriya, Prof. Nainesh Nagekar, Prof. Upendra Bhoi',
                'department' => 'IT',
                'description' => 'Smart municipal waste receptacle casing with ultrasonic fill-level sensors, automated solar-powered lid mechanism, and cellular telemetry reporting to urban sanitation dashboards.',
                'external_url' => '#'
            ],
            [
                'id' => 1210,
                'category' => 'patents',
                'title' => 'Universal Centrifugal Casting Machine',
                'pub_year' => 2024,
                'activity_date' => '2024-01-01',
                'patent_category' => 'Utility',
                'patent_status' => 'Published',
                'faculty_name' => 'Prof. Jeetendra A. Vadher',
                'department' => 'Mech',
                'description' => 'Modular centrifugal casting apparatus accommodating both horizontal and vertical axis molds for casting flawless thin-walled hollow cylinders, bearing bushes, and composite alloys.',
                'external_url' => '#'
            ]
        ],
        'technopreneur_club' => [
            [
                'id' => 1301,
                'category' => 'technopreneur_club',
                'title' => 'Annual Technopreneur Startup Pitch & Innovation Expo',
                'activity_date' => '2026-08-20',
                'image_url' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'gallery_images' => [
                    'https://images.unsplash.com/photo-1515187029135-18ee286d815b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
                ],
                'description' => 'The flagship Technopreneur Club expo brought together 35 student enterprise teams showcasing working hardware/software prototypes to angel investors, startup incubators, and Ahmedabad industrial leaders.',
                'external_url' => '#'
            ],
            [
                'id' => 1302,
                'category' => 'technopreneur_club',
                'title' => 'Industry Founders Mentorship & Venture Scaling Bootcamp',
                'activity_date' => '2025-09-15',
                'image_url' => 'https://images.unsplash.com/photo-1528605248644-14dd04022da1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'gallery_images' => [
                    'https://images.unsplash.com/photo-1528605248644-14dd04022da1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
                ],
                'description' => 'An engaging weekend sprint featuring alumni startup founders delivering hands-on masterclasses on unit economics, legal incorporation, term sheets, and customer acquisition strategies.',
                'external_url' => '#'
            ],
            [
                'id' => 1303,
                'category' => 'technopreneur_club',
                'title' => 'Hack-a-Sol: 24-Hour Regional Hardware & IoT Hackathon',
                'activity_date' => '2025-02-14',
                'image_url' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'gallery_images' => [
                    'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1581092160607-ee22621dd758?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
                ],
                'description' => '24-hour non-stop rapid hacking competition with microcontrollers, 3D printers, and cloud telemetry, producing 18 working prototypes for smart agriculture, traffic flow, and smart energy monitoring.',
                'external_url' => '#'
            ]
        ]
    ];
}

/**
 * Helper to retrieve all images for an activity (combining primary image and gallery)
 */
function getActivityImages($activity, $root_path = '') {
    $images = [];

    // Primary image
    if (!empty($activity['image_url'])) {
        $img = trim($activity['image_url']);
        $url = (strpos($img, 'http://') === 0 || strpos($img, 'https://') === 0) ? $img : ($root_path . ltrim($img, '/'));
        $images[] = $url;
    }

    // Additional gallery images
    if (!empty($activity['gallery_images'])) {
        $gallery = is_array($activity['gallery_images']) 
            ? $activity['gallery_images'] 
            : json_decode($activity['gallery_images'], true);

        if (is_array($gallery)) {
            foreach ($gallery as $gImg) {
                $gImg = trim((string)$gImg);
                if (!empty($gImg)) {
                    $url = (strpos($gImg, 'http://') === 0 || strpos($gImg, 'https://') === 0) ? $gImg : ($root_path . ltrim($gImg, '/'));
                    if (!in_array($url, $images)) {
                        $images[] = $url;
                    }
                }
            }
        } elseif (is_string($activity['gallery_images'])) {
            $parts = preg_split('/[\r\n,]+/', $activity['gallery_images']);
            foreach ($parts as $p) {
                $p = trim($p);
                if (!empty($p)) {
                    $url = (strpos($p, 'http://') === 0 || strpos($p, 'https://') === 0) ? $p : ($root_path . ltrim($p, '/'));
                    if (!in_array($url, $images)) {
                        $images[] = $url;
                    }
                }
            }
        }
    }

    return $images;
}

/**
 * Fetch activities for a specific category (Cache-Aside 30m TTL + stale fallback)
 */
function getCellActivities($category, $pdo = null) {
    $cacheKey = 'cell_activities_' . $category;
    $cached = gecmCacheRemember($cacheKey, 1800, function () use ($category, $pdo) {
        if (!$pdo) {
            return null;
        }
        initCellActivitiesTable($pdo);
        try {
            $orderBy = ($category === 'patents') ? "display_order ASC, id ASC" : "activity_date DESC, id DESC";
            $stmt = $pdo->prepare("
                SELECT * FROM cell_activities 
                WHERE category = ? AND is_active = 1 
                ORDER BY {$orderBy}
            ");
            $stmt->execute([$category]);
            $dbRows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return !empty($dbRows) ? $dbRows : null;
        } catch (Exception $e) {
            error_log("Cell activities query error for {$category}: " . $e->getMessage());
            return null;
        }
    });

    if (is_array($cached) && !empty($cached)) {
        return $cached;
    }

    $allFallbacks = getCellActivitiesFallbackData();
    return $allFallbacks[$category] ?? [];
}

/**
 * Fetch activities for multiple combined categories (e.g. ['ssip', 'dic'] or ['wdc', 'uba'])
 */
function getCombinedCellActivities($categories, $pdo = null) {
    $cacheKey = 'cell_activities_combined_' . implode('_', $categories);
    $cached = gecmCacheRemember($cacheKey, 1800, function () use ($categories, $pdo) {
        if (!$pdo || empty($categories)) {
            return null;
        }
        initCellActivitiesTable($pdo);
        try {
            $placeholders = implode(',', array_fill(0, count($categories), '?'));
            $stmt = $pdo->prepare("
                SELECT * FROM cell_activities 
                WHERE category IN ($placeholders) AND is_active = 1 
                ORDER BY activity_date DESC, id DESC
            ");
            $stmt->execute($categories);
            $dbRows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return !empty($dbRows) ? $dbRows : null;
        } catch (Exception $e) {
            error_log("Combined cell activities error: " . $e->getMessage());
            return null;
        }
    });

    if (is_array($cached) && !empty($cached)) {
        return $cached;
    }

    $result = [];
    $allFallbacks = getCellActivitiesFallbackData();
    foreach ($categories as $cat) {
        if (!empty($allFallbacks[$cat])) {
            $result = array_merge($result, $allFallbacks[$cat]);
        }
    }

    // Sort by activity_date DESC
    usort($result, function($a, $b) {
        return strcmp($b['activity_date'] ?? '', $a['activity_date'] ?? '');
    });

    return $result;
}

/**
 * --------------------------------------------------------------------------
 * TECHNOPRENEUR CLUB TEAM & MENTORS HELPER
 * --------------------------------------------------------------------------
 */

/**
 * Initialize Technopreneur Team Table and seed default official members
 */
function initTechnopreneurTeamTable($pdo) {
    if (!$pdo) return;

    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS technopreneur_team (
                id INT AUTO_INCREMENT PRIMARY KEY,
                group_type VARCHAR(50) NOT NULL, -- 'convener', 'faculty_coordinator', 'student_leadership', 'advisory_board'
                name VARCHAR(255) NOT NULL,
                designation_or_role VARCHAR(255) NULL,
                department VARCHAR(255) NULL,
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_group (group_type),
                INDEX idx_order (display_order)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        // Seed default team members if table is empty
        $count = $pdo->query("SELECT COUNT(*) FROM technopreneur_team")->fetchColumn();
        if ($count == 0) {
            $defaultMembers = getTechnopreneurTeamFallbackData();
            $stmt = $pdo->prepare("
                INSERT INTO technopreneur_team (group_type, name, designation_or_role, department, display_order, is_active)
                VALUES (?, ?, ?, ?, ?, 1)
            ");
            foreach ($defaultMembers as $m) {
                $stmt->execute([
                    $m['group_type'],
                    $m['name'],
                    $m['designation_or_role'] ?? '',
                    $m['department'] ?? '',
                    $m['display_order'] ?? 0
                ]);
            }
        }
    } catch (Exception $e) {
        error_log("initTechnopreneurTeamTable error: " . $e->getMessage());
    }
}

/**
 * Fallback Seed Data for Technopreneur Team matching official GECM records
 */
function getTechnopreneurTeamFallbackData() {
    return [
        // 1. Convener
        [
            'id' => 1,
            'group_type' => 'convener',
            'name' => 'Dr. H. R. Patel',
            'designation_or_role' => 'Assistant Professor',
            'department' => 'Information Technology Department',
            'display_order' => 1
        ],

        // 2. Faculty Coordinators (Computer Engineering Department)
        [
            'id' => 10,
            'group_type' => 'faculty_coordinator',
            'name' => 'Dr. R. N. Vaza',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Computer Engineering Department',
            'display_order' => 10
        ],
        [
            'id' => 11,
            'group_type' => 'faculty_coordinator',
            'name' => 'Dr. A. B. Parmar',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Computer Engineering Department',
            'display_order' => 11
        ],
        [
            'id' => 12,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. M. K. Rathva',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Computer Engineering Department',
            'display_order' => 12
        ],
        [
            'id' => 13,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. P. A. Bhura',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Computer Engineering Department',
            'display_order' => 13
        ],
        [
            'id' => 14,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. M. V. Chauhan',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Computer Engineering Department',
            'display_order' => 14
        ],
        [
            'id' => 15,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. U. R. Bhoi',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Computer Engineering Department',
            'display_order' => 15
        ],

        // Faculty Coordinators (Information Technology Department)
        [
            'id' => 20,
            'group_type' => 'faculty_coordinator',
            'name' => 'Dr. P. S. Modi',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Information Technology Department',
            'display_order' => 20
        ],
        [
            'id' => 21,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. V. A. Rathod',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Information Technology Department',
            'display_order' => 21
        ],
        [
            'id' => 22,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. A. A. Prajapati',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Information Technology Department',
            'display_order' => 22
        ],

        // Faculty Coordinators (Electrical Engineering Department)
        [
            'id' => 30,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. D. U. Thakar',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Electrical Engineering Department',
            'display_order' => 30
        ],
        [
            'id' => 31,
            'group_type' => 'faculty_coordinator',
            'name' => 'Dr. H. S. Pandya',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Electrical Engineering Department',
            'display_order' => 31
        ],

        // Faculty Coordinators (Mechanical Engineering Department)
        [
            'id' => 40,
            'group_type' => 'faculty_coordinator',
            'name' => 'Dr. P. M. Mistri',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Mechanical Engineering Department',
            'display_order' => 40
        ],
        [
            'id' => 41,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. M. G. Patel',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Mechanical Engineering Department',
            'display_order' => 41
        ],
        [
            'id' => 42,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. H. I. Chaudhari',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Mechanical Engineering Department',
            'display_order' => 42
        ],

        // Faculty Coordinators (Automobile Engineering Department)
        [
            'id' => 50,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. K. V. Fadadu',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Automobile Engineering Department',
            'display_order' => 50
        ],

        // Faculty Coordinators (Civil Engineering Department)
        [
            'id' => 60,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. H. B. Thakar',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Civil Engineering Department',
            'display_order' => 60
        ],

        // Faculty Coordinators (Electronics & Communication Engineering Department)
        [
            'id' => 70,
            'group_type' => 'faculty_coordinator',
            'name' => 'Prof. M. S. Chauhan',
            'designation_or_role' => 'Faculty Coordinator',
            'department' => 'Electronics & Communication Engineering Department',
            'display_order' => 70
        ],

        // 3. Student Leadership
        [
            'id' => 101,
            'group_type' => 'student_leadership',
            'name' => 'Tanmay Panchal',
            'designation_or_role' => 'President',
            'department' => 'Information Technology Department',
            'display_order' => 101
        ],
        [
            'id' => 102,
            'group_type' => 'student_leadership',
            'name' => 'Vishva Modi',
            'designation_or_role' => 'Vice President',
            'department' => 'Information Technology Department',
            'display_order' => 102
        ],
        [
            'id' => 103,
            'group_type' => 'student_leadership',
            'name' => 'Bhavya Davda',
            'designation_or_role' => 'Vice President',
            'department' => 'Information Technology Department',
            'display_order' => 103
        ],
        [
            'id' => 104,
            'group_type' => 'student_leadership',
            'name' => 'Miraj Vaghela',
            'designation_or_role' => 'Secretary',
            'department' => 'Information Technology Department',
            'display_order' => 104
        ],

        // 4. Advisory Board
        [
            'id' => 201,
            'group_type' => 'advisory_board',
            'name' => 'Darshil Patel',
            'designation_or_role' => 'Advisory Member',
            'department' => 'Computer Engineering Department',
            'display_order' => 201
        ],
        [
            'id' => 202,
            'group_type' => 'advisory_board',
            'name' => 'Darshana Panchal',
            'designation_or_role' => 'Advisory Member',
            'department' => 'Computer Engineering Department',
            'display_order' => 202
        ],
        [
            'id' => 203,
            'group_type' => 'advisory_board',
            'name' => 'Satyajeetsinh Dodiya',
            'designation_or_role' => 'Advisory Member',
            'department' => 'Computer Engineering Department',
            'display_order' => 203
        ],
        [
            'id' => 204,
            'group_type' => 'advisory_board',
            'name' => 'Jayrajsinh Zala',
            'designation_or_role' => 'Advisory Member',
            'department' => 'Computer Engineering Department',
            'display_order' => 204
        ],
        [
            'id' => 205,
            'group_type' => 'advisory_board',
            'name' => 'Jayendra Dabhi',
            'designation_or_role' => 'Advisory Member',
            'department' => 'Computer Engineering Department',
            'display_order' => 205
        ],
        [
            'id' => 206,
            'group_type' => 'advisory_board',
            'name' => 'Bhargav Singh',
            'designation_or_role' => 'Advisory Member',
            'department' => 'Information Technology Department',
            'display_order' => 206
        ],
        [
            'id' => 207,
            'group_type' => 'advisory_board',
            'name' => 'Zeel Pathak',
            'designation_or_role' => 'Advisory Member',
            'department' => 'Information Technology Department',
            'display_order' => 207
        ],
        [
            'id' => 208,
            'group_type' => 'advisory_board',
            'name' => 'Abhishek Singh',
            'designation_or_role' => 'Advisory Member',
            'department' => 'Information Technology Department',
            'display_order' => 208
        ],
        [
            'id' => 209,
            'group_type' => 'advisory_board',
            'name' => 'Shivam Ojha',
            'designation_or_role' => 'Advisory Member',
            'department' => 'Computer Engineering Department',
            'display_order' => 209
        ]
    ];
}

/**
 * Fetch Technopreneur Team members from Database or fallback (Cache-Aside 30m TTL)
 */
function getTechnopreneurTeam($groupType = null, $pdo = null) {
    $cacheKey = 'technopreneur_team_' . ($groupType ?: 'all');
    $cached = gecmCacheRemember($cacheKey, 1800, function () use ($groupType, $pdo) {
        if (!$pdo) {
            return null;
        }
        initTechnopreneurTeamTable($pdo);
        try {
            if ($groupType) {
                $stmt = $pdo->prepare("
                    SELECT * FROM technopreneur_team 
                    WHERE group_type = ? AND is_active = 1 
                    ORDER BY display_order ASC, id ASC
                ");
                $stmt->execute([$groupType]);
            } else {
                $stmt = $pdo->query("
                    SELECT * FROM technopreneur_team 
                    WHERE is_active = 1 
                    ORDER BY display_order ASC, id ASC
                ");
            }
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return !empty($rows) ? $rows : null;
        } catch (Exception $e) {
            error_log("getTechnopreneurTeam error: " . $e->getMessage());
            return null;
        }
    });

    if (is_array($cached) && !empty($cached)) {
        return $cached;
    }

    $allFallback = getTechnopreneurTeamFallbackData();
    if ($groupType) {
        return array_values(array_filter($allFallback, function($m) use ($groupType) {
            return ($m['group_type'] === $groupType);
        }));
    }
    return $allFallback;
}

