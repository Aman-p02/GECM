<?php
/**
 * Shared Sub-Module Navigation Bar across all Department Admin pages (admin/dept-*.php).
 * Expects: $deptCode, $deptName, $current_page
 */
$deptNavCode = urlencode($deptCode ?? 'CE');
$navTabs = [
    ['id' => 'dept-faculty',      'href' => 'dept-faculty.php?dept=' . $deptNavCode,      'icon' => 'fas fa-users',          'label' => 'Faculty Members'],
    ['id' => 'dept-activities',   'href' => 'dept-activities.php?dept=' . $deptNavCode,   'icon' => 'fas fa-calendar-check', 'label' => 'Activities'],
    ['id' => 'dept-publications', 'href' => 'dept-publications.php?dept=' . $deptNavCode, 'icon' => 'fas fa-book',           'label' => 'Publications'],
    ['id' => 'dept-materials',    'href' => 'dept-materials.php?dept=' . $deptNavCode,    'icon' => 'fas fa-folder-open',    'label' => 'Instruction Material'],
    ['id' => 'dept-calendar',     'href' => 'dept-calendar.php?dept=' . $deptNavCode,     'icon' => 'far fa-calendar-alt',   'label' => 'Academic Calendar'],
    ['id' => 'dept-board',        'href' => 'dept-board.php?dept=' . $deptNavCode,        'icon' => 'fas fa-user-tie',       'label' => 'Advisory Board'],
    ['id' => 'dept-newsletters',  'href' => 'dept-newsletters.php?dept=' . $deptNavCode,  'icon' => 'fas fa-newspaper',      'label' => 'Newsletters'],
];
?>
<!-- Department Modules Navigation Bar -->
<div style="background: #ffffff; border-radius: 8px; border: 1px solid #e2e8f0; padding: 12px 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 8px;">
        <span style="font-size: 15px; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-layer-group" style="color: #2563eb;"></i> <?= htmlspecialchars($deptName) ?> (<?= htmlspecialchars($deptCode) ?>)
        </span>
    </div>

    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <?php foreach ($navTabs as $tab):
            $isActiveTab = (($current_page ?? '') === $tab['id']);
            $bg = $isActiveTab ? '#1e90ff' : '#f1f5f9';
            $fg = $isActiveTab ? '#ffffff' : '#475569';
            $fw = $isActiveTab ? '600' : '500';
        ?>
            <a href="<?= htmlspecialchars($tab['href']) ?>" class="btn-sm" style="background: <?= $bg ?>; color: <?= $fg ?>; padding: 7px 14px; border-radius: 6px; font-weight: <?= $fw ?>; text-decoration: none; font-size: 13px;">
                <i class="<?= htmlspecialchars($tab['icon']) ?>" style="margin-right: 6px;"></i> <?= htmlspecialchars($tab['label']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>
