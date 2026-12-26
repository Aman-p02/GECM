<?php
/**
 * Reversible migration to add multi-photo gallery_images column
 * to department_activities and events tables.
 *
 * Usage:
 *   php database/migrate_activity_galleries.php            (apply)
 *   php database/migrate_activity_galleries.php --rollback (revert)
 */
require_once __DIR__ . '/../includes/db.php';

$pdo = getDBConnection();
if (!$pdo) {
    fwrite(STDERR, "DB_CONNECTION_FAILED\n");
    exit(1);
}

$isRollback = in_array('--rollback', $argv ?? [], true);
$tables = ['department_activities', 'events'];

foreach ($tables as $table) {
    $tableCheck = $pdo->query("SHOW TABLES LIKE '{$table}'")->fetchColumn();
    if (!$tableCheck) {
        echo "SKIP_MISSING_TABLE={$table}\n";
        continue;
    }

    $colExists = (bool)$pdo->query("SHOW COLUMNS FROM `{$table}` LIKE 'gallery_images'")->fetchColumn();

    if ($isRollback) {
        if ($colExists) {
            $pdo->exec("ALTER TABLE `{$table}` DROP COLUMN `gallery_images`");
            echo "ROLLED_BACK={$table}\n";
        } else {
            echo "ALREADY_ABSENT={$table}\n";
        }
    } else {
        if (!$colExists) {
            $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `gallery_images` TEXT DEFAULT NULL AFTER `image_url`");
            echo "MIGRATED={$table}\n";
        } else {
            echo "ALREADY_EXISTS={$table}\n";
        }
    }
}
