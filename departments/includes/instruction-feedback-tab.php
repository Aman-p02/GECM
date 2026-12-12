<?php
/**
 * Shared Dynamic Feedback for Instruction Material Component (Direct Form URL).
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
$fbPaneId = $fbPaneId ?? 'tab-instruction-feedback';

$feedbackData = [
    'heading' => 'Instructional Material Feedback Process',
    'subtitle' => 'Your constructive feedback helps us elevate course clarity, laboratory exercises, and digital learning outcomes.',
    'process_description' => 'Department of ' . $deptName . ' conducts periodic reviews of lecture notes, lab manuals, and assignments. Students are encouraged to provide objective evaluation on content depth, clarity, and industry relevance.',
    'feedback_url' => '',
    'button_label' => 'Open Feedback Form',
    'status_note' => 'Feedback form links will be activated during the instructional feedback window.',
    'is_form_open' => 0
];

if (isset($pdo) && $pdo) {
    ensureDeptAcademicSchema($pdo);
    try {
        $stmt = $pdo->prepare("SELECT * FROM department_instruction_feedback WHERE dept_code = ? LIMIT 1");
        $stmt->execute([$deptCode]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $feedbackData = $row;
        }
    } catch (Exception $e) {
        error_log("Instruction Feedback Query Error ($deptCode): " . $e->getMessage());
    }
}

$safeFeedbackUrl = !empty($feedbackData['feedback_url']) ? gecmSanitizeDirectLink($feedbackData['feedback_url']) : '';
$isOpen = !empty($feedbackData['is_form_open']) && $safeFeedbackUrl !== '';
?>

<!-- Tab: Feedback for Instruction Material -->
<section class="dept-tab-pane" id="<?= htmlspecialchars($fbPaneId) ?>">
    <div class="dept-section-header">
        <span class="dept-section-kicker">ACADEMIC AUDIT &amp; PEDAGOGY ENHANCEMENT</span>
        <h2>Feedback for Instruction Material</h2>
        <p>Continuous feedback mechanisms enabling students and stakeholders to assess course materials and suggest improvements.</p>
    </div>

    <div class="dept-feedback-card">
        <div class="dept-feedback-header">
            <div class="dept-feedback-icon"><i class="fas fa-comment-dots"></i></div>
            <div>
                <h3><?= htmlspecialchars($feedbackData['heading']) ?></h3>
                <?php if (!empty($feedbackData['subtitle'])): ?>
                    <p><?= htmlspecialchars($feedbackData['subtitle']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="dept-feedback-body">
            <?php if (!empty($feedbackData['process_description'])): ?>
                <p><?= nl2br(htmlspecialchars($feedbackData['process_description'])) ?></p>
            <?php endif; ?>
            <div class="dept-feedback-actions">
                <?php if ($isOpen): ?>
                    <a href="<?= htmlspecialchars($safeFeedbackUrl) ?>" target="_blank" rel="noopener noreferrer" class="dept-feedback-cta">
                        <span><?= htmlspecialchars($feedbackData['button_label'] ?: 'Open Feedback Form') ?></span>
                        <i class="fas fa-external-link-alt"></i>
                    </a>
                <?php else: ?>
                    <span class="dept-feedback-status">
                        <i class="fas fa-info-circle"></i>
                        <?= htmlspecialchars($feedbackData['status_note'] ?: 'Feedback form links will be activated during the instructional feedback window.') ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
