<?php
$page_title = "Student Section | Government Engineering College, Modasa";
$active_page = 'student-section';
$root_path = '../';
$extra_css = 'css/student-section.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fee_structure_helper.php';
require_once __DIR__ . '/../includes/student_forms_helper.php';

$activeFee = gecmGetActiveFeeStructure($pdo ?? null);
$studentForms = gecmGetStudentFormsMap($pdo ?? null);
$gtuCancelForm = $studentForms['gtu_cancellation_form'] ?? [];
$gtuCancelHasFile = !empty($gtuCancelForm['file_path']) && is_file(__DIR__ . '/../' . ltrim((string)$gtuCancelForm['file_path'], '/'));
$nocForm = $studentForms['no_due_certificate_form'] ?? [];
$nocHasFile = !empty($nocForm['file_path']) && is_file(__DIR__ . '/../' . ltrim((string)$nocForm['file_path'], '/'));

// Primary visible tabs
$primaryTabs = [
    ['key' => 'about', 'name' => 'About'],
    ['key' => 'registration', 'name' => 'Registration Process'],
    ['key' => 'fees-structure', 'name' => 'Fees Structure'],
    ['key' => 'fees-payment', 'name' => 'Fees Payment'],
    ['key' => 'bus-concession', 'name' => 'Bus concession'],
    ['key' => 'admission-cancellation', 'name' => 'Admission Cancellation'],
    ['key' => 'institute-transfer', 'name' => 'Institute Transfer'],
    ['key' => 'student-icard', 'name' => 'Student I-Card'],
    ['key' => 'gtu-certificates', 'name' => 'GTU Certificates']
];

// Tabs placed under the "More" dropdown
$moreTabs = [
    ['key' => 'bonafide-certificate', 'name' => 'Bonafide / Character Certificate'],
    ['key' => 'name-correction', 'name' => 'Name Correction'],
    ['key' => 'transcript', 'name' => 'Transcript'],
    ['key' => 'no-due-certificate', 'name' => 'No Due Certificate'],
    ['key' => 'education-verification', 'name' => 'Student Education Verification']
];
?>

<div class="student-page" id="mainContent" data-active-tab="about">

    <!-- Sub-Navigation Bar (Full width, No horizontal scroll, with More Dropdown) -->
    <nav class="student-subnav-bar" id="studentSubNav" aria-label="Student Section Navigation">
        <div class="student-subnav-container">
            <div class="student-subnav-wrap">
                <ul class="student-subnav-list" role="tablist">
                    
                    <!-- Primary Tabs -->
                    <?php foreach ($primaryTabs as $index => $tab): ?>
                        <li class="student-subnav-item <?= ($index === 0) ? 'active' : '' ?>">
                            <button type="button" 
                                    class="student-subnav-link <?= ($index === 0) ? 'active' : '' ?>" 
                                    data-tab="<?= $tab['key'] ?>" 
                                    data-name="<?= htmlspecialchars($tab['name']) ?>"
                                    role="tab" 
                                    aria-selected="<?= ($index === 0) ? 'true' : 'false' ?>">
                                <?= htmlspecialchars($tab['name']) ?>
                            </button>
                        </li>
                    <?php endforeach; ?>

                    <!-- More Dropdown for remaining tabs -->
                    <li class="student-subnav-item student-more-item" id="moreDropdownItem">
                        <button type="button" 
                                class="student-subnav-link student-more-btn" 
                                id="moreDropdownBtn" 
                                aria-expanded="false" 
                                aria-haspopup="true">
                            <span id="moreBtnLabel">More</span>
                            <i class="fas fa-chevron-down more-chevron"></i>
                        </button>
                        <div class="student-more-dropdown" id="moreDropdownMenu" role="menu">
                            <?php foreach ($moreTabs as $tab): ?>
                                <?php if ($tab['key'] === 'no-due-certificate' && $nocHasFile): ?>
                                    <a href="<?= htmlspecialchars($root_path . ltrim((string)$nocForm['file_path'], '/')) ?>"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="student-dropdown-link"
                                       role="menuitem">
                                        <?= htmlspecialchars($tab['name']) ?>
                                    </a>
                                <?php else: ?>
                                    <button type="button" 
                                            class="student-dropdown-link" 
                                            data-tab="<?= $tab['key'] ?>"
                                            data-name="<?= htmlspecialchars($tab['name']) ?>"
                                            role="menuitem">
                                        <?= htmlspecialchars($tab['name']) ?>
                                    </button>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="student-main-content">

        <!-- Page Hero Banner (Shown only inside About tab) -->
        <header class="student-hero" id="studentHero">
            <div class="student-hero-inner">
                <span class="student-kicker">STUDENT CORNER</span>
                <h1 class="student-heading">Student Section</h1>
                <p class="student-lead">
                    Central administrative service desk for admissions reporting, university enrollment, official certificates, fee structures, and student verification.
                </p>
            </div>
        </header>

        <div class="student-card">
            <!-- TAB 1: ABOUT -->
            <div class="student-tab-pane active" id="tab-about">
                <div class="student-about-story student-reveal">
                    <span class="student-section-kicker">STUDENT SECTION, GEC MODASA</span>
                    <p class="student-story-text">
                        The prime objective of the student section is to assist the students for their various kinds of activities seeking from the institution such as enrollment, examination, scholarship, anti ragging, student grievance, student affairs and certifications. Section performed following activities for the students:
                    </p>

                    <div class="student-activities-grid">
                        <button type="button" class="student-act-item" data-jump-tab="registration">
                            <span class="student-act-icon"><i class="fas fa-user-plus" aria-hidden="true"></i></span>
                            <span class="student-act-label">Student Registration</span>
                            <i class="fas fa-chevron-right student-act-arrow" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="fees-payment">
                            <span class="student-act-icon"><i class="fas fa-credit-card" aria-hidden="true"></i></span>
                            <span class="student-act-label">Fees Payment</span>
                            <i class="fas fa-chevron-right student-act-arrow" aria-hidden="true"></i>
                        </button>
                        <a href="<?= $root_path ?>student-corner/scholarships" class="student-act-item">
                            <span class="student-act-icon"><i class="fas fa-graduation-cap" aria-hidden="true"></i></span>
                            <span class="student-act-label">Scholarships</span>
                            <i class="fas fa-chevron-right student-act-arrow" aria-hidden="true"></i>
                        </a>
                        <button type="button" class="student-act-item" data-jump-tab="admission-cancellation">
                            <span class="student-act-icon"><i class="fas fa-user-minus" aria-hidden="true"></i></span>
                            <span class="student-act-label">Admission Cancellation</span>
                            <i class="fas fa-chevron-right student-act-arrow" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="institute-transfer">
                            <span class="student-act-icon"><i class="fas fa-exchange-alt" aria-hidden="true"></i></span>
                            <span class="student-act-label">Institute Transfer</span>
                            <i class="fas fa-chevron-right student-act-arrow" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="student-icard">
                            <span class="student-act-icon"><i class="fas fa-id-card" aria-hidden="true"></i></span>
                            <span class="student-act-label">Student I-Card</span>
                            <i class="fas fa-chevron-right student-act-arrow" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="gtu-certificates">
                            <span class="student-act-icon"><i class="fas fa-certificate" aria-hidden="true"></i></span>
                            <span class="student-act-label">GTU certificates</span>
                            <i class="fas fa-chevron-right student-act-arrow" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="bonafide-certificate" data-jump-more="true" data-jump-name="Bonafide / Character Certificate">
                            <span class="student-act-icon"><i class="fas fa-file-signature" aria-hidden="true"></i></span>
                            <span class="student-act-label">Bona fide / Character Certificate</span>
                            <i class="fas fa-chevron-right student-act-arrow" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="name-correction" data-jump-more="true" data-jump-name="Name Correction">
                            <span class="student-act-icon"><i class="fas fa-edit" aria-hidden="true"></i></span>
                            <span class="student-act-label">Name Correction</span>
                            <i class="fas fa-chevron-right student-act-arrow" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="transcript" data-jump-more="true" data-jump-name="Transcript">
                            <span class="student-act-icon"><i class="fas fa-scroll" aria-hidden="true"></i></span>
                            <span class="student-act-label">Transcript</span>
                            <i class="fas fa-chevron-right student-act-arrow" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <!-- Student Section Team Table -->
                <div class="student-team-card student-reveal">
                    <div class="student-team-header">
                        <div>
                            <span class="student-section-kicker" style="margin-bottom: 4px;">INSTITUTIONAL COMMITTEE</span>
                            <h2 class="student-section-heading">Student Section Team</h2>
                        </div>
                        <span class="student-team-note">Departmental Student Section Team Members</span>
                    </div>
                    <div class="theme-table-wrap" style="margin: 0; border: none; border-radius: 0;">
                        <table class="theme-table student-team-table">
                            <thead>
                                <tr>
                                    <th style="width: 90px;">Sr No.</th>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th style="width: 170px;">Designation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="student-sr-cell">1</td>
                                    <td class="student-name-cell">Dr. Lalit Narsingani</td>
                                    <td>Science &amp; Humanities Department</td>
                                    <td><span class="student-role-pill role-convener">Convener</span></td>
                                </tr>
                                <tr>
                                    <td class="student-sr-cell">2</td>
                                    <td class="student-name-cell">Dr. D. H. Sahay</td>
                                    <td>General Department</td>
                                    <td><span class="student-role-pill role-co-convener">Co-Convener</span></td>
                                </tr>
                                <tr>
                                    <td class="student-sr-cell">3</td>
                                    <td class="student-name-cell">Dr. K. K. Bhatt</td>
                                    <td>Electrical Engineering</td>
                                    <td><span class="student-role-pill role-member">Member</span></td>
                                </tr>
                                <tr>
                                    <td class="student-sr-cell">4</td>
                                    <td class="student-name-cell">Prof. K. R. Patel</td>
                                    <td>Electronics and Communication Engineering</td>
                                    <td><span class="student-role-pill role-member">Member</span></td>
                                </tr>
                                <tr>
                                    <td class="student-sr-cell">5</td>
                                    <td class="student-name-cell">Dr. N. N. Maltare</td>
                                    <td>IT</td>
                                    <td><span class="student-role-pill role-member">Member</span></td>
                                </tr>
                                <tr>
                                    <td class="student-sr-cell">6</td>
                                    <td class="student-name-cell">Prof. N.D. Goriya</td>
                                    <td>Computer Engineering</td>
                                    <td><span class="student-role-pill role-member">Member</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Contact Strip -->
                <div class="desk-grid student-reveal" style="margin-top: 24px;">
                    <div class="desk-card">
                        <div class="desk-card-icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></div>
                        <div class="desk-card-body">
                            <span class="desk-card-label">Administrative Desk</span>
                            <p class="desk-card-val">For more details, please contact the Student Section (Admin Block).</p>
                        </div>
                    </div>
                    <div class="desk-card">
                        <div class="desk-card-icon"><i class="fas fa-envelope" aria-hidden="true"></i></div>
                        <div class="desk-card-body">
                            <span class="desk-card-label">Email ID</span>
                            <p class="desk-card-val"><a href="mailto:sts@gecmodasa.ac.in" class="desk-link">sts@gecmodasa.ac.in</a></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: REGISTRATION PROCESS -->
            <div class="student-tab-pane" id="tab-registration">
                <div class="pane-title-wrap student-reveal">
                    <span class="pane-kicker">ADMISSION REPORTING</span>
                    <h2 class="pane-heading">Registration Process</h2>
                    <p class="pane-desc">
                        First-year students and students admitted through the Diploma-to-Degree program are required to submit the following documents.
                    </p>
                </div>

                <div class="student-doc-stack">
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-file-alt" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">PRIMARY ADMISSION</span>
                                    <h3 class="student-doc-title">Admission Documents</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">03 Required</span>
                        </div>
                        <div class="student-doc-pills student-doc-pills-three">
                            <div class="student-doc-pill">
                                <span class="student-doc-num">01</span>
                                <span>Information letter</span>
                            </div>
                            <div class="student-doc-pill">
                                <span class="student-doc-num">02</span>
                                <span>Admission slip</span>
                            </div>
                            <div class="student-doc-pill">
                                <span class="student-doc-num">03</span>
                                <span>Bank challan</span>
                            </div>
                        </div>
                    </article>

                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-certificate" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">QUALIFYING &amp; CATEGORY</span>
                                    <h3 class="student-doc-title">Other Certificates</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">07 Certificates</span>
                        </div>
                        <div class="student-doc-pills student-doc-pills-two">
                            <div class="student-doc-pill">
                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                <span>12th standard mark sheet / Diploma final year marksheet</span>
                            </div>
                            <div class="student-doc-pill">
                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                <span>GUJCET/JEE marksheet</span>
                            </div>
                            <div class="student-doc-pill">
                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                <span>School leaving certificate</span>
                            </div>
                            <div class="student-doc-pill">
                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                <span>Income certificate</span>
                            </div>
                            <div class="student-doc-pill">
                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                <span>Caste certificate, if applicable</span>
                            </div>
                            <div class="student-doc-pill">
                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                <span>Non-creamy layer certificate, if applicable</span>
                            </div>
                            <div class="student-doc-pill">
                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                <span>Aadhar card</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <!-- TAB 3: FEES STRUCTURE -->
            <div class="student-tab-pane" id="tab-fees-structure">
                <div class="pane-title-wrap student-reveal">
                    <span class="pane-kicker">TUITION &amp; TERM FEES</span>
                    <h2 class="pane-heading">Fees Structure</h2>
                    <p class="pane-desc">
                        Official term-wise fee breakdown at Government Engineering College, Modasa.
                    </p>
                </div>

                <?php if (!empty($activeFee['norms_note'])): ?>
                <div class="student-about-story student-reveal">
                    <span class="student-section-kicker">GOVERNMENT OF GUJARAT NORMS</span>
                    <p class="student-story-text">
                        <?= nl2br(htmlspecialchars($activeFee['norms_note'])) ?>
                    </p>
                </div>
                <?php endif; ?>

                <div class="student-team-card student-reveal">
                    <div class="student-team-header">
                        <div>
                            <span class="student-section-kicker" style="margin-bottom: 4px;">GOVERNMENT ENGINEERING COLLEGE, MODASA</span>
                            <h3 class="student-section-heading"><?= htmlspecialchars($activeFee['term_title']) ?></h3>
                        </div>
                        <div class="student-fee-meta">
                            <?php if (!empty($activeFee['term_date'])): ?>
                                <span class="student-team-note">Date: <?= htmlspecialchars($activeFee['term_date']) ?></span>
                            <?php endif; ?>
                            <span class="student-team-note">Amount in Rs.</span>
                        </div>
                    </div>
                    <div class="theme-table-wrap" style="margin: 0; border: none; border-radius: 0;">
                        <table class="theme-table student-fee-table">
                            <thead>
                                <tr>
                                    <?php foreach ($activeFee['headers'] as $colHead): ?>
                                        <th><?= htmlspecialchars((string)$colHead) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($activeFee['rows'] as $feeRow):
                                    $rowType = $feeRow['type'] ?? 'normal';
                                    $rowClass = ($rowType === 'grand_total') ? 'fee-grand-total-row' : (($rowType === 'subtotal') ? 'fee-subtotal-row' : '');
                                    $cells = $feeRow['cells'] ?? [];
                                ?>
                                    <tr class="<?= $rowClass ?>">
                                        <?php foreach ($activeFee['headers'] as $colIdx => $_unused): ?>
                                            <td><?= htmlspecialchars((string)($cells[$colIdx] ?? '')) ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 4: FEES PAYMENT -->
            <div class="student-tab-pane" id="tab-fees-payment">
                <div class="pane-title-wrap student-reveal">
                    <span class="pane-kicker">ONLINE FEE PORTAL</span>
                    <h2 class="pane-heading">Fees Payment</h2>
                    <p class="pane-desc">
                        Official guidelines and step-by-step SBI Collect procedure for online fee transactions.
                    </p>
                </div>

                <div class="student-pay-grid">
                    <!-- Left Card: Payment Guidelines -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-clipboard-check" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">IMPORTANT INSTRUCTIONS</span>
                                    <h3 class="student-doc-title">Before &amp; After Payment</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">05 Guidelines</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-id-card" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Make sure that your Enrollment Number and Mobile Number is correct.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-user-check" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Verify your personal details before making payment transaction.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-file-pdf" aria-hidden="true"></i></span>
                                <span class="student-pay-text">After payment transaction PDF file is generated as your fee receipt.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-receipt" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Please note your Reference Number generated for any correspondence.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-print" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Take print out of that PDF, keep it with you and submit when required.</span>
                            </div>
                        </div>
                    </article>

                    <!-- Right Card: SBI Collect Steps & Direct Link -->
                    <article class="student-doc-card student-reveal" style="display: flex; flex-direction: column;">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-credit-card" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">SBI COLLECT PROCEDURE</span>
                                    <h3 class="student-doc-title">Steps Required for Fee Payment</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">05 Steps</span>
                        </div>

                        <div class="student-pay-list" style="flex: 1;">
                            <div class="student-pay-row">
                                <span class="student-doc-num">01</span>
                                <span class="student-pay-text"><strong>onlinesbi.sbi</strong></span>
                                <span class="student-pay-mini-icon"><i class="fas fa-globe" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">02</span>
                                <span class="student-pay-text"><strong>SB collect</strong></span>
                                <span class="student-pay-mini-icon"><i class="fas fa-landmark" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">03</span>
                                <span class="student-pay-text"><strong>Proceed</strong></span>
                                <span class="student-pay-mini-icon"><i class="fas fa-mouse-pointer" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">04</span>
                                <span class="student-pay-text">Select State - <strong>Gujarat</strong></span>
                                <span class="student-pay-mini-icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">05</span>
                                <span class="student-pay-text">Select type - <strong>Educational Institute</strong> Name - <strong>Principal, Government Engineering college, Modasa</strong></span>
                                <span class="student-pay-mini-icon"><i class="fas fa-university" aria-hidden="true"></i></span>
                            </div>
                        </div>

                        <div class="student-portal-actions">
                            <a href="https://www.onlinesbi.sbi/sbicollect/icollecthome.htm" target="_blank" rel="noopener noreferrer" class="student-portal-btn">
                                <span>Pay on SBI Collect</span>
                                <i class="fas fa-external-link-alt" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </div>
            </div>

            <!-- TAB 5: BUS CONCESSION -->
            <div class="student-tab-pane" id="tab-bus-concession">
                <div class="pane-title-wrap student-reveal">
                    <span class="pane-kicker">GSRTC TRAVEL PASS</span>
                    <h2 class="pane-heading">Bus concession</h2>
                    <p class="pane-desc">
                        Step-by-step verification workflow for GSRTC student bus concession forms.
                    </p>
                </div>

                <article class="student-doc-card student-reveal">
                    <div class="student-doc-header">
                        <div class="student-doc-head-left">
                            <div class="student-service-icon"><i class="fas fa-bus" aria-hidden="true"></i></div>
                            <div>
                                <span class="student-section-kicker" style="margin-bottom: 2px;">CONCESSION PROCEDURE</span>
                                <h3 class="student-doc-title">Bus Concession Form Verification</h3>
                            </div>
                        </div>
                        <span class="student-service-tag">03 Steps</span>
                    </div>

                    <div class="student-bus-steps">
                        <div class="student-bus-step-card">
                            <div class="student-bus-step-top">
                                <span class="student-doc-num">01</span>
                                <span class="student-act-icon"><i class="fas fa-print" aria-hidden="true"></i></span>
                            </div>
                            <p class="student-bus-step-text">Fill in your Bus Concession Pass details online on the GSRTC portal (pass.gsrtc.in) and take a printout of the filled form.</p>
                        </div>
                        <div class="student-bus-step-card">
                            <div class="student-bus-step-top">
                                <span class="student-doc-num">02</span>
                                <span class="student-act-icon"><i class="fas fa-user-check" aria-hidden="true"></i></span>
                            </div>
                            <p class="student-bus-step-text">Bring the printed form to college and get it verified and signed by your respective department Faculty.</p>
                        </div>
                        <div class="student-bus-step-card">
                            <div class="student-bus-step-top">
                                <span class="student-doc-num">03</span>
                                <span class="student-act-icon"><i class="fas fa-stamp" aria-hidden="true"></i></span>
                            </div>
                            <p class="student-bus-step-text">Get the printed form verified by the Student Section and take the final signature from a departmental representative.</p>
                        </div>
                    </div>

                    <div class="student-portal-actions">
                        <a href="https://pass.gsrtc.in/" target="_blank" rel="noopener noreferrer" class="student-portal-btn">
                            <span>Apply on GSRTC Pass Portal</span>
                        </a>
                    </div>
                </article>
            </div>

            <!-- TAB 6: ADMISSION CANCELLATION -->
            <div class="student-tab-pane" id="tab-admission-cancellation">
                <div class="pane-title-wrap student-reveal">
                    <span class="pane-kicker">AS PER GTU NORMS</span>
                    <h2 class="pane-heading">Admission Cancellation</h2>
                    <p class="pane-desc">
                        Categories, application requirements, and mandatory documents for admission cancellation.
                    </p>
                </div>

                <div class="student-about-story student-reveal">
                    <span class="student-section-kicker">GENERAL INSTRUCTIONS (AS PER GTU NORMS)</span>
                    <p class="student-story-text">
                        There are two categories of students who apply for cancellation of admission. Student must submit listed documents for admission cancellation. Application without details/Documents will not be processed. Student has to submit his/her admission cancellation application by himself/herself at institute.
                    </p>
                </div>

                <div class="student-pay-grid">
                    <!-- Category 1: ACPC Only -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-user-times" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">CATEGORY 01</span>
                                    <h3 class="student-doc-title">Admitted via ACPC (Not Enrolled to GTU)</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">04 Items</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-user" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Student has to personally come to student section to apply for cancellation of admission with following documents.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-pen-nib" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Student's application in his/her own handwriting and counter signed by his/her guardian and institute head.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-id-badge" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Photo copy of photo-id of student and guardian having his/her specimen signature.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-receipt" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Copy of admission slip, fees receipt generated by ACPC and copy of Institute fee receipt.</span>
                            </div>
                        </div>
                    </article>

                    <!-- Category 2: Enrolled to GTU -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-university" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">CATEGORY 02</span>
                                    <h3 class="student-doc-title">Student Enrolled to GTU</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">06 Items</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-user-check" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Student has to personally come to student section to apply for cancellation of admission with following documents.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-file-signature" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Student's application in his/her own handwriting and counter signed by his/her guardian and institute head.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-id-card" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Photo copy of photo-id of student and guardian having his/her specimen signature.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-file-alt" aria-hidden="true"></i></span>
                                <span class="student-pay-text">
                                    Fill GTU form for Enrollment cancellation
                                    <?php if ($gtuCancelHasFile): ?>
                                        <a href="<?= htmlspecialchars($root_path . ltrim((string)$gtuCancelForm['file_path'], '/')) ?>" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                            <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                            <span>Download Form (<?= htmlspecialchars($gtuCancelForm['file_size'] ?: 'PDF') ?>)</span>
                                        </a>
                                    <?php else: ?>
                                        <span class="student-inline-tag">GTU Cancellation Form</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-file-invoice-dollar" aria-hidden="true"></i></span>
                                <span class="student-pay-text">Copy of institute fee receipt.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-check-double" aria-hidden="true"></i></span>
                                <span class="student-pay-text">
                                    No due certificate
                                    <?php if ($nocHasFile): ?>
                                        <a href="<?= htmlspecialchars($root_path . ltrim((string)$nocForm['file_path'], '/')) ?>" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                            <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                            <span>Download NOC Form (<?= htmlspecialchars($nocForm['file_size'] ?: 'PDF') ?>)</span>
                                        </a>
                                    <?php else: ?>
                                        <span class="student-inline-tag">No Due Certificate Form</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="desk-grid student-reveal" style="margin-top: 22px;">
                    <div class="desk-card">
                        <div class="desk-card-icon"><i class="fas fa-users" aria-hidden="true"></i></div>
                        <div class="desk-card-body">
                            <span class="desk-card-label">Departmental Guidance</span>
                            <p class="desk-card-val">
                                Consult the concerned departmental member of the Student Section team.
                                <button type="button" class="student-inline-link" data-jump-tab="about" style="margin-left: 6px;">View Student Section Team</button>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <?php foreach (array_merge(array_slice($primaryTabs, 6), $moreTabs) as $tab): ?>
                <div class="student-tab-pane" id="tab-<?= htmlspecialchars($tab['key']) ?>"></div>
            <?php endforeach; ?>
        </div>
    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pageRoot = document.getElementById('mainContent');
    const studentHero = document.getElementById('studentHero');
    const primaryLinks = document.querySelectorAll('.student-subnav-link:not(.student-more-btn)');
    const dropdownLinks = document.querySelectorAll('.student-dropdown-link');
    const tabPanes = document.querySelectorAll('.student-tab-pane');
    const moreItem = document.getElementById('moreDropdownItem');
    const moreBtn = document.getElementById('moreDropdownBtn');
    const moreBtnLabel = document.getElementById('moreBtnLabel');

    // Toggle More dropdown on click
    if (moreBtn && moreItem) {
        moreBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = moreItem.classList.toggle('open');
            moreBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function (e) {
            if (!moreItem.contains(e.target)) {
                moreItem.classList.remove('open');
                moreBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Function to activate any tab
    function activateTab(tabKey, isFromDropdown, tabName) {
        // Handle Primary Links
        primaryLinks.forEach(link => {
            const isMatch = (link.getAttribute('data-tab') === tabKey);
            const parentItem = link.closest('.student-subnav-item');
            if (isMatch) {
                link.classList.add('active');
                link.setAttribute('aria-selected', 'true');
                if (parentItem) parentItem.classList.add('active');
            } else {
                link.classList.remove('active');
                link.setAttribute('aria-selected', 'false');
                if (parentItem) parentItem.classList.remove('active');
            }
        });

        // Handle Dropdown Links
        dropdownLinks.forEach(link => {
            const isMatch = (link.getAttribute('data-tab') === tabKey);
            if (isMatch) {
                link.classList.add('active');
                if (!tabName) tabName = link.getAttribute('data-name');
            } else {
                link.classList.remove('active');
            }
        });

        // Handle More Dropdown active state
        if (moreItem && moreBtn) {
            if (isFromDropdown) {
                moreItem.classList.add('active');
                moreBtn.classList.add('active');
                if (moreBtnLabel && tabName) {
                    moreBtnLabel.textContent = 'More: ' + tabName;
                }
            } else {
                moreItem.classList.remove('active');
                moreBtn.classList.remove('active');
                if (moreBtnLabel) {
                    moreBtnLabel.textContent = 'More';
                }
            }
            moreItem.classList.remove('open');
            moreBtn.setAttribute('aria-expanded', 'false');
        }

        // Toggle Hero Banner only on About tab
        if (pageRoot) {
            pageRoot.setAttribute('data-active-tab', tabKey);
        }
        if (studentHero) {
            studentHero.hidden = (tabKey !== 'about');
        }

        // Switch Panes
        const targetPaneId = 'tab-' + tabKey;
        let activePane = null;
        tabPanes.forEach(pane => {
            if (pane.getAttribute('id') === targetPaneId) {
                pane.classList.add('active');
                activePane = pane;
            } else {
                pane.classList.remove('active');
            }
        });

        if (activePane) {
            setupRevealElements(activePane);
        }
    }

    let revealObserver = null;
    if ('IntersectionObserver' in window) {
        revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            root: null,
            rootMargin: '0px 0px 20px 0px',
            threshold: 0.02
        });
    }

    function setupRevealElements(container) {
        if (!container) return;
        const targets = container.querySelectorAll('.student-reveal');
        const viewportHeight = window.innerHeight || document.documentElement.clientHeight;
        let inViewIndex = 0;

        targets.forEach(el => {
            if (el.classList.contains('is-revealed')) return;
            const rect = el.getBoundingClientRect();
            if (rect.top < viewportHeight - 24 && rect.bottom > 0) {
                const delay = 60 + Math.min(inViewIndex, 5) * 65;
                inViewIndex += 1;
                setTimeout(() => el.classList.add('is-revealed'), delay);
                if (revealObserver) revealObserver.unobserve(el);
            } else if (revealObserver) {
                revealObserver.observe(el);
            } else {
                el.classList.add('is-revealed');
            }
        });
    }

    if (studentHero) {
        studentHero.classList.add('student-reveal');
        setupRevealElements(studentHero.parentElement);
    }
    const initialActivePane = document.querySelector('.student-tab-pane.active');
    if (initialActivePane) {
        setupRevealElements(initialActivePane);
    }

    // Click on primary links
    primaryLinks.forEach(link => {
        link.addEventListener('click', function () {
            const tabKey = this.getAttribute('data-tab');
            activateTab(tabKey, false);

            if (history.pushState) {
                history.pushState(null, null, '#' + tabKey);
            } else {
                window.location.hash = tabKey;
            }
        });
    });

    // Click on dropdown links
    dropdownLinks.forEach(link => {
        link.addEventListener('click', function () {
            const tabKey = this.getAttribute('data-tab');
            if (!tabKey) {
                if (moreItem && moreBtn) {
                    moreItem.classList.remove('open');
                    moreBtn.setAttribute('aria-expanded', 'false');
                }
                return;
            }
            const tabName = this.getAttribute('data-name');
            activateTab(tabKey, true, tabName);

            if (history.pushState) {
                history.pushState(null, null, '#' + tabKey);
            } else {
                window.location.hash = tabKey;
            }
        });
    });

    // Quick jump buttons from About tab activity list
    document.querySelectorAll('[data-jump-tab]').forEach(btn => {
        btn.addEventListener('click', function () {
            const tabKey = this.getAttribute('data-jump-tab');
            const isMore = this.getAttribute('data-jump-more') === 'true';
            const tabName = this.getAttribute('data-jump-name') || undefined;
            if (!tabKey) return;
            activateTab(tabKey, isMore, tabName);

            if (history.pushState) {
                history.pushState(null, null, '#' + tabKey);
            } else {
                window.location.hash = tabKey;
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });

    // Handle initial hash on page load
    const currentHash = window.location.hash.replace('#', '').toLowerCase();
    if (currentHash) {
        // Check if primary
        const primaryMatch = document.querySelector('.student-subnav-link[data-tab="' + currentHash + '"]');
        if (primaryMatch) {
            activateTab(currentHash, false);
            return;
        }

        // Check if dropdown
        const dropMatch = document.querySelector('.student-dropdown-link[data-tab="' + currentHash + '"]');
        if (dropMatch) {
            activateTab(currentHash, true, dropMatch.getAttribute('data-name'));
        }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
