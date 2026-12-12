<?php
/**
 * Shared Dynamic Learning Resources Component (Direct Clickable Link Cards).
 */

if (!isset($pdo) || !$pdo) {
    if (file_exists(__DIR__ . '/../../includes/db.php')) {
        require_once __DIR__ . '/../../includes/db.php';
        $pdo = getDBConnection();
    }
}
require_once __DIR__ . '/../../includes/dept_academic_helper.php';

$deptCode = $deptCode ?? 'ME';
$deptName = $deptName ?? 'Department';
$resPaneId = $resPaneId ?? 'tab-learning-resources';

$learningResources = [];
if (isset($pdo) && $pdo) {
    ensureDeptAcademicSchema($pdo);
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM department_learning_resources
            WHERE dept_code = ? AND is_active = 1
            ORDER BY display_order ASC, id DESC
        ");
        $stmt->execute([$deptCode]);
        $learningResources = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Learning Resources Query Error ($deptCode): " . $e->getMessage());
    }
}
?>

<!-- Tab: Learning Resources -->
<section class="dept-tab-pane" id="<?= htmlspecialchars($resPaneId) ?>">
    <div class="dept-section-header">
        <span class="dept-section-kicker">E-LEARNING &amp; DIGITAL REPOSITORIES</span>
        <h2>Learning Resources</h2>
        <p>Curated digital learning portals, virtual laboratories, video lectures, and open-source simulation tools.</p>
    </div>

    <?php if (empty($learningResources)): ?>
        <div class="dept-doc-card">
            <div class="dept-doc-empty">
                <i class="fas fa-external-link-alt dept-doc-icon"></i>
                <h3>Digital Learning Resources</h3>
                <p>Curated online portals and study repositories will be published here shortly.</p>
                <span class="dept-doc-badge"><i class="fas fa-clock"></i> Updating</span>
            </div>
        </div>
    <?php else: ?>
        <div class="dept-resources-grid">
            <?php foreach ($learningResources as $res):
                $safeUrl = gecmSanitizeDirectLink($res['url'] ?? '');
                if ($safeUrl === '') {
                    continue;
                }
                $iconClass = trim((string)($res['icon_class'] ?? 'fas fa-external-link-alt'));
                $linkLabel = trim((string)($res['link_label'] ?? 'Open Resource'));
            ?>
                <a href="<?= htmlspecialchars($safeUrl) ?>" target="_blank" rel="noopener noreferrer" class="dept-resource-card">
                    <div class="dept-resource-icon"><i class="<?= htmlspecialchars($iconClass) ?>"></i></div>
                    <div class="dept-resource-body">
                        <h4><?= htmlspecialchars($res['title']) ?></h4>
                        <?php if (!empty($res['description'])): ?>
                            <p><?= htmlspecialchars($res['description']) ?></p>
                        <?php endif; ?>
                        <span class="dept-resource-link">
                            <span><?= htmlspecialchars($linkLabel) ?></span>
                            <i class="fas fa-external-link-alt"></i>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
