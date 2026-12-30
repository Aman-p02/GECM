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
$projectRootDir = dirname(__DIR__);
$gtuCancelPdf = gecmResolveStudentFormPdf($studentForms, 'gtu_cancellation_form', $projectRootDir);
$nocPdf = gecmResolveStudentFormPdf($studentForms, 'no_due_certificate_form', $projectRootDir);
$itGujGuidelinePdf = gecmResolveStudentFormPdf($studentForms, 'institute_transfer_guj_guideline', $projectRootDir);
$itCteRulePdf = gecmResolveStudentFormPdf($studentForms, 'institute_transfer_cte_rule', $projectRootDir);
$itNoticeFormPdf = gecmResolveStudentFormPdf($studentForms, 'institute_transfer_notice_form', $projectRootDir);
$gtuCircularPdf = gecmResolveStudentFormPdf($studentForms, 'gtu_online_services_circular', $projectRootDir);
$bonafideFormPdf = gecmResolveStudentFormPdf($studentForms, 'bonafide_application_form', $projectRootDir);
$ncFirstYearPdf = gecmResolveStudentFormPdf($studentForms, 'name_correction_first_year_form', $projectRootDir);
$ncGtuMarksheetPdf = gecmResolveStudentFormPdf($studentForms, 'name_correction_gtu_marksheet_form', $projectRootDir);
$transcriptHnguManualPdf = gecmResolveStudentFormPdf($studentForms, 'transcript_hngu_manual_pdf', $projectRootDir);
$eduVerificationPdf = gecmResolveStudentFormPdf($studentForms, 'student_education_verification_pdf', $projectRootDir);
$gtuCancelForm = $gtuCancelPdf ? ['file_path' => $gtuCancelPdf['rel_path'], 'file_size' => $gtuCancelPdf['file_size']] : [];
$gtuCancelHasFile = ($gtuCancelPdf !== null);
$nocForm = $nocPdf ? ['file_path' => $nocPdf['rel_path'], 'file_size' => $nocPdf['file_size']] : [];
$nocHasFile = ($nocPdf !== null);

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
                                <?php elseif ($tab['key'] === 'education-verification' && $eduVerificationPdf !== null): ?>
                                    <a href="<?= htmlspecialchars($root_path . $eduVerificationPdf['rel_path']) ?>"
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
                                            <span>Download Form</span>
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
                                            <span>Download NOC Form</span>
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

            <!-- TAB 7: INSTITUTE TRANSFER -->
            <div class="student-tab-pane" id="tab-institute-transfer">
                <div class="pane-title-wrap student-reveal">
                    <span class="pane-kicker">AS PER CTE NORMS</span>
                    <h2 class="pane-heading">Institute Transfer</h2>
                    <p class="pane-desc">
                        Official CTE transfer schedule, government guidelines, and mandatory document checklist.
                    </p>
                </div>

                <div class="student-pay-grid">
                    <!-- Left Card: Transfer Process & Official Downloads -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-exchange-alt" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">TRANSFER WORKFLOW</span>
                                    <h3 class="student-doc-title">Process &amp; Guidelines</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">03 Rules</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-gavel" aria-hidden="true"></i></span>
                                <div class="student-pay-text">
                                    Rules for student eligibility for institute transfer are as per guidelines provided by Commissionerate of Technical Education, Education Department, Government of Gujarat.
                                    <div class="student-row-actions">
                                        <?php if ($itGujGuidelinePdf): ?>
                                            <a href="<?= htmlspecialchars($root_path . $itGujGuidelinePdf['rel_path']) ?>" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>Gujarat Government Institute Transfer Rule Guideline</span>
                                            </a>
                                        <?php else: ?>
                                            <button type="button" class="student-inline-pdf student-inline-pdf-pending" disabled aria-disabled="true" title="Upload PDF from Admin Panel -> Student Forms">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>Gujarat Government Institute Transfer Rule Guideline</span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-calendar-alt" aria-hidden="true"></i></span>
                                <div class="student-pay-text">
                                    Student has to apply for transfer during <strong>1st August to 15th September</strong>. The application will be dispatched from institute on <strong>16th September</strong>. Student has to strictly follow given deadlines as per norms.
                                    <div class="student-row-actions">
                                        <?php if ($itCteRulePdf): ?>
                                            <a href="<?= htmlspecialchars($root_path . $itCteRulePdf['rel_path']) ?>" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>CTE Rule for Institute Transfer</span>
                                            </a>
                                        <?php else: ?>
                                            <button type="button" class="student-inline-pdf student-inline-pdf-pending" disabled aria-disabled="true" title="Upload PDF from Admin Panel -> Student Forms">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>CTE Rule for Institute Transfer</span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-file-alt" aria-hidden="true"></i></span>
                                <div class="student-pay-text">
                                    The application has to be submitted as per <strong>Student college transfer Notice &amp; Form 31/08/2023</strong> with necessary documents (Documents 1 to 5 are mandatory).
                                    <div class="student-row-actions">
                                        <?php if ($itNoticeFormPdf): ?>
                                            <a href="<?= htmlspecialchars($root_path . $itNoticeFormPdf['rel_path']) ?>" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>Notice &amp; Form (31/08/2023)</span>
                                            </a>
                                        <?php else: ?>
                                            <button type="button" class="student-inline-pdf student-inline-pdf-pending" disabled aria-disabled="true" title="Upload PDF from Admin Panel -> Student Forms">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>Notice &amp; Form (31/08/2023)</span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Right Card: Documents Checklist (1-5 Mandatory, 6-7 Conditional) -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-folder-open" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">CHECKLIST (1 TO 5 MANDATORY)</span>
                                    <h3 class="student-doc-title">Required Documents</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">07 Items</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-doc-num">01</span>
                                <span class="student-pay-text">Application counter signed by department head with remarks.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">02</span>
                                <span class="student-pay-text">Mark sheets of all earlier semesters.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">03</span>
                                <span class="student-pay-text">Student I-card.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">04</span>
                                <span class="student-pay-text">Copy of earlier year Institute fee receipt.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">05</span>
                                <span class="student-pay-text">
                                    No Due certificate.
                                    <?php if ($nocPdf): ?>
                                        <a href="<?= htmlspecialchars($root_path . $nocPdf['rel_path']) ?>" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                            <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                            <span>Download NOC Form</span>
                                        </a>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">06</span>
                                <span class="student-pay-text">Death certificate of parent(s), in case of death of parent(s). <span class="student-inline-tag">If Applicable</span></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">07</span>
                                <span class="student-pay-text">Earlier Medical reports by Government hospital / reputed hospital, in case of health issues. <span class="student-inline-tag">If Applicable</span></span>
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

            <!-- TAB 8: STUDENT I-CARD -->
            <div class="student-tab-pane" id="tab-student-icard">
                <div class="pane-title-wrap student-reveal">
                    <span class="pane-kicker">NEW I-CARD PREPARATION PROCESS</span>
                    <h2 class="pane-heading">Student I-Card</h2>
                    <p class="pane-desc">
                        New I-Card preparation process for B.E., M.E., and Diploma-to-Degree (D to D) students.
                    </p>
                </div>

                <div class="student-pay-grid">
                    <!-- Left Card: Mandatory Details -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-id-card" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">STEP 01 PREREQUISITE (MANDATORY)</span>
                                    <h3 class="student-doc-title">Details to Keep Ready</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">08 Details</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-user" aria-hidden="true"></i></span>
                                <span class="student-pay-text"><strong>Full Name:</strong> As per HSC / Diploma / BE Mark sheet (write in CAPITAL LETTER ONLY)</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-hashtag" aria-hidden="true"></i></span>
                                <span class="student-pay-text"><strong>Enrolment No.</strong></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-calendar-day" aria-hidden="true"></i></span>
                                <span class="student-pay-text"><strong>Date of Birth:</strong> separated by dot i.e. 01.09.1999</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-tint" aria-hidden="true"></i></span>
                                <span class="student-pay-text"><strong>Blood Group</strong></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-map-marked-alt" aria-hidden="true"></i></span>
                                <span class="student-pay-text"><strong>Full Address with PIN:</strong> First Letter Of Each Word Must Be Capital</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-mobile-alt" aria-hidden="true"></i></span>
                                <span class="student-pay-text"><strong>Contact No. (Self)</strong></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-phone" aria-hidden="true"></i></span>
                                <span class="student-pay-text"><strong>Parents Contact No.</strong></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-act-icon"><i class="fas fa-camera" aria-hidden="true"></i></span>
                                <span class="student-pay-text"><strong>Passport Size Latest Formal Photo (Hard copy)</strong></span>
                            </div>
                        </div>
                    </article>

                    <!-- Right Card: Submission Process Steps -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-tasks" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">SUBMISSION WORKFLOW</span>
                                    <h3 class="student-doc-title">Preparation Process</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">05 Steps</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-doc-num">01</span>
                                <span class="student-pay-text">Keep ready all mandatory details listed (Name, Enrolment No., DOB, Blood Group, Address, Contacts, and Hard-copy Photo).</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-clipboard-list" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">02</span>
                                <span class="student-pay-text">Contact your Departmental Representative Faculty.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-chalkboard-teacher" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">03</span>
                                <span class="student-pay-text">Enter required information in Excel sheet (soft copy) given by faculty.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-file-excel" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">04</span>
                                <span class="student-pay-text">Stick your photo in a given sheet (hard copy) according to your enrolment number and clearly sign with <strong>BLUE pen</strong> on space provided below the photo.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-pen-alt" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">05</span>
                                <span class="student-pay-text">Carefully check all information you have provided.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-check-circle" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="desk-grid student-reveal" style="margin-top: 22px;">
                    <div class="desk-card">
                        <div class="desk-card-icon"><i class="fas fa-exclamation-circle" aria-hidden="true"></i></div>
                        <div class="desk-card-body">
                            <span class="desk-card-label">Lost I-Card Note</span>
                            <p class="desk-card-val">
                                Note: If your I-card is lost, contact your departmental in charge faculty for temporary I card.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 9: GTU CERTIFICATES -->
            <div class="student-tab-pane" id="tab-gtu-certificates">
                <div class="pane-title-wrap student-reveal">
                    <span class="pane-kicker">GTU STUDENT PORTAL</span>
                    <h2 class="pane-heading">GTU Certificates</h2>
                    <p class="pane-desc">
                        Online certificate application services provided through the official Gujarat Technological University (GTU) Student Portal.
                    </p>
                </div>

                <div class="student-about-story student-reveal">
                    <span class="student-section-kicker">ONLINE SERVICES PORTAL</span>
                    <p class="student-story-text">
                        Below mentioned services are found in GTU Student Portal. All students have to apply directly on GTU Student Portal (<strong>student.gtu.ac.in</strong>) for the documents listed below.
                    </p>
                    <div class="student-portal-actions" style="flex-wrap: wrap; gap: 12px;">
                        <a href="https://www.student.gtu.ac.in/Login.aspx" target="_blank" rel="noopener noreferrer" class="student-portal-btn">
                            <span>Open GTU Student Portal</span>
                        </a>
                        <?php if ($gtuCircularPdf): ?>
                            <a href="<?= htmlspecialchars($root_path . $gtuCircularPdf['rel_path']) ?>" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                <span>GTU Circular for Online Services</span>
                            </a>
                        <?php else: ?>
                            <span class="student-inline-tag" style="margin-left: 0; padding: 8px 14px; font-size: 0.84rem;">GTU Circular for Online Services for Students</span>
                        <?php endif; ?>
                    </div>
                </div>

                <article class="student-doc-card student-reveal">
                    <div class="student-doc-header">
                        <div class="student-doc-head-left">
                            <div class="student-service-icon"><i class="fas fa-certificate" aria-hidden="true"></i></div>
                            <div>
                                <span class="student-section-kicker" style="margin-bottom: 2px;">AVAILABLE SERVICES</span>
                                <h3 class="student-doc-title">Certificates Available on GTU Portal</h3>
                            </div>
                        </div>
                        <span class="student-service-tag">06 Services</span>
                    </div>

                    <div class="student-doc-pills student-doc-pills-two">
                        <div class="student-pay-row">
                            <span class="student-act-icon"><i class="fas fa-language" aria-hidden="true"></i></span>
                            <span class="student-pay-text">
                                <strong>Language Certificate</strong><br>
                                <small style="color: #64748b;">Started from 1st Jan 2019</small>
                            </span>
                        </div>
                        <div class="student-pay-row">
                            <span class="student-act-icon"><i class="fas fa-percentage" aria-hidden="true"></i></span>
                            <span class="student-pay-text">
                                <strong>CGPA to Percentage Certificate</strong><br>
                                <small style="color: #64748b;">Started from 1st Jan 2019</small>
                            </span>
                        </div>
                        <div class="student-pay-row">
                            <span class="student-act-icon"><i class="fas fa-file-alt" aria-hidden="true"></i></span>
                            <span class="student-pay-text">
                                <strong>Backlog Certificate</strong><br>
                                <small style="color: #64748b;">Started from 1st Jan 2019</small>
                            </span>
                        </div>
                        <div class="student-pay-row">
                            <span class="student-act-icon"><i class="fas fa-medal" aria-hidden="true"></i></span>
                            <span class="student-pay-text">
                                <strong>Rank Certificate</strong><br>
                                <small style="color: #64748b;">Started from 18th Feb 2019</small>
                            </span>
                        </div>
                        <div class="student-pay-row">
                            <span class="student-act-icon"><i class="fas fa-route" aria-hidden="true"></i></span>
                            <span class="student-pay-text">
                                <strong>Migration Certificate</strong><br>
                                <small style="color: #64748b;">Started from 18th Feb 2019</small>
                            </span>
                        </div>
                        <div class="student-pay-row">
                            <span class="student-act-icon"><i class="fas fa-scroll" aria-hidden="true"></i></span>
                            <span class="student-pay-text">
                                <strong>Transcript Certificates</strong><br>
                                <small style="color: #64748b;">Started from 20th April 2019</small>
                            </span>
                        </div>
                    </div>
                </article>
            </div>

            <!-- TAB 10: BONAFIDE / CHARACTER CERTIFICATE -->
            <div class="student-tab-pane" id="tab-bonafide-certificate">
                <div class="pane-title-wrap student-reveal">
                    <span class="pane-kicker">STUDENT CERTIFICATES</span>
                    <h2 class="pane-heading">Bonafide / Character Certificate</h2>
                    <p class="pane-desc">
                        To get the Bonafide certificate / Character certificate, students have to follow the application process and submit the required documents at Student Section, Admin Block.
                    </p>
                </div>

                <div class="student-pay-grid">
                    <!-- Left Card: Application Process -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-clipboard-check" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">STEP-BY-STEP WORKFLOW</span>
                                    <h3 class="student-doc-title">Application Process</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">05 Steps</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-doc-num">01</span>
                                <div class="student-pay-text">
                                    Download the application form from the link below.
                                    <div class="student-row-actions">
                                        <?php if ($bonafideFormPdf): ?>
                                            <a href="<?= htmlspecialchars($root_path . $bonafideFormPdf['rel_path']) ?>" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>Download Application Form</span>
                                            </a>
                                        <?php else: ?>
                                            <span class="student-inline-tag">Application Form PDF</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <span class="student-pay-mini-icon"><i class="fas fa-file-download" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">02</span>
                                <span class="student-pay-text">Take print out of that form and fill the details given in the form.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-print" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">03</span>
                                <span class="student-pay-text">Attach required self attested proof mentioned in form.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-paperclip" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">04</span>
                                <span class="student-pay-text">Submit the form with proof to Student Section, Admin Block.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-building" aria-hidden="true"></i></span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">05</span>
                                <span class="student-pay-text">Duration to get the certificate: <strong>02 working days</strong>.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-clock" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </article>

                    <!-- Right Card: Documents Checklist -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-folder-open" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">SUBMISSION CHECKLIST</span>
                                    <h3 class="student-doc-title">Required Documents</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">05 Items</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-doc-num">01</span>
                                <span class="student-pay-text">Application for certificate with counter signed by department head / departmental coordinator with remarks.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">02</span>
                                <span class="student-pay-text">Photo copy of College I-card of student having his/her specimen signature.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">03</span>
                                <span class="student-pay-text">College term fee receipt of current year.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">04</span>
                                <span class="student-pay-text">Last exam Mark sheet / Final or Provisional Degree Certificate.</span>
                            </div>
                            <div class="student-pay-row">
                                <span class="student-doc-num">05</span>
                                <span class="student-pay-text">In case of not availability of college I-card, student can submit photo copy of Aadhaar card / PAN card / Driving License having his/her specimen signature.</span>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="desk-grid student-reveal" style="margin-top: 22px;">
                    <div class="desk-card">
                        <div class="desk-card-icon"><i class="fas fa-info-circle" aria-hidden="true"></i></div>
                        <div class="desk-card-body">
                            <span class="desk-card-label">Mandatory Instruction</span>
                            <p class="desk-card-val">
                                Consult the concerned departmental member of the Student Section team. Both the Student Section online form entry and the submission of documents with the form are compulsory.
                                <button type="button" class="student-inline-link" data-jump-tab="about" style="margin-left: 6px;">View Student Section Team</button>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 11: NAME CORRECTION -->
            <div class="student-tab-pane" id="tab-name-correction">
                <div class="pane-title-wrap student-reveal">
                    <span class="pane-kicker">AS PER GTU NORMS</span>
                    <h2 class="pane-heading">Student Name Correction Application</h2>
                    <p class="pane-desc">
                        Official procedure and application forms for student name correction at the time of admission enrollment or in GTU mark sheets.
                    </p>
                </div>

                <div class="student-pay-grid">
                    <!-- Left Card: Newly Admitted Students (First Year / D to D) -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-user-edit" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">FIRST YEAR / D TO D ENROLLMENT</span>
                                    <h3 class="student-doc-title">Newly Admitted Students</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">05 Steps</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-doc-num">01</span>
                                <div class="student-pay-text">
                                    Download the application form for name correction from the link below.
                                    <div class="student-row-actions">
                                        <?php if ($ncFirstYearPdf): ?>
                                            <a href="<?= htmlspecialchars($root_path . $ncFirstYearPdf['rel_path']) ?>" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>Name Correction Application (First Year / D to D)</span>
                                            </a>
                                        <?php else: ?>
                                            <button type="button" class="student-inline-pdf student-inline-pdf-pending" disabled aria-disabled="true" title="Upload PDF from Admin Panel -> Student Forms">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>Name Correction Application (First Year / D to D)</span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <span class="student-pay-mini-icon"><i class="fas fa-file-download" aria-hidden="true"></i></span>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-doc-num">02</span>
                                <span class="student-pay-text">Take print out of that form and fill the details given in the form.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-print" aria-hidden="true"></i></span>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-doc-num">03</span>
                                <span class="student-pay-text">Attach self attested photo copy of student's mark sheet of HSC / SSC / School leaving certificate / Gujarat Government Gazette copy.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-file-contract" aria-hidden="true"></i></span>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-doc-num">04</span>
                                <span class="student-pay-text">Attach Student's application for name correction in his/her handwriting (addressed to Principal GEC Modasa) and counter signed by department head.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-pen-nib" aria-hidden="true"></i></span>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-doc-num">05</span>
                                <span class="student-pay-text">Submit the form with proof to departmental coordinator of Enrollment process, Student section.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-user-check" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </article>

                    <!-- Right Card: Correction in GTU Mark sheets -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-file-signature" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">ENROLLED STUDENTS</span>
                                    <h3 class="student-doc-title">Correction in GTU Mark Sheets</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">02 Steps</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-doc-num">01</span>
                                <div class="student-pay-text">
                                    Download and fill the application form for name correction in GTU Mark sheets.
                                    <div class="student-row-actions">
                                        <?php if ($ncGtuMarksheetPdf): ?>
                                            <a href="<?= htmlspecialchars($root_path . $ncGtuMarksheetPdf['rel_path']) ?>" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>Name Correction Application (GTU Mark Sheet)</span>
                                            </a>
                                        <?php else: ?>
                                            <button type="button" class="student-inline-pdf student-inline-pdf-pending" disabled aria-disabled="true" title="Upload PDF from Admin Panel -> Student Forms">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>Name Correction Application (GTU Mark Sheet)</span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <span class="student-pay-mini-icon"><i class="fas fa-file-download" aria-hidden="true"></i></span>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-doc-num">02</span>
                                <span class="student-pay-text">
                                    Consult the concerned departmental member of the Student Section team.
                                    <button type="button" class="student-inline-link" data-jump-tab="about" style="margin-left: 6px;">View Student Section Team</button>
                                </span>
                                <span class="student-pay-mini-icon"><i class="fas fa-users" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <!-- TAB 12: TRANSCRIPT -->
            <div class="student-tab-pane" id="tab-transcript">
                <div class="pane-title-wrap student-reveal">
                    <span class="pane-kicker">OFFICIAL ACADEMIC RECORD</span>
                    <h2 class="pane-heading">Transcript</h2>
                    <p class="pane-desc">
                        Online application instructions, official portals, and verification manuals for GTU and HNGU students.
                    </p>
                </div>

                <div class="student-pay-grid">
                    <!-- Left Card: For GTU Students -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-scroll" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">GUJARAT TECHNOLOGICAL UNIVERSITY</span>
                                    <h3 class="student-doc-title">For GTU Students</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">05 Points</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-doc-num">01</span>
                                <div class="student-pay-text">
                                    Student has to apply directly through the GTU Student Portal.
                                    <div class="student-row-actions">
                                        <a href="https://www.student.gtu.ac.in" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                            <i class="fas fa-globe" aria-hidden="true"></i>
                                            <span>Open GTU Student Portal</span>
                                        </a>
                                    </div>
                                </div>
                                <span class="student-pay-mini-icon"><i class="fas fa-laptop" aria-hidden="true"></i></span>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-doc-num">02</span>
                                <div class="student-pay-text">
                                    Non pass out students needs to get bonafide certificate for transcript from college.
                                    <button type="button" class="student-inline-link" data-jump-tab="bonafide-certificate" style="margin-left: 6px;">View Bonafide Certificate Process</button>
                                </div>
                                <span class="student-pay-mini-icon"><i class="fas fa-certificate" aria-hidden="true"></i></span>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-doc-num">03</span>
                                <div class="student-pay-text">
                                    For more information, visit the official GTU Website.
                                    <div class="student-row-actions">
                                        <a href="https://www.gtu.ac.in" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                            <i class="fas fa-university" aria-hidden="true"></i>
                                            <span>Visit GTU Website</span>
                                        </a>
                                    </div>
                                </div>
                                <span class="student-pay-mini-icon"><i class="fas fa-info-circle" aria-hidden="true"></i></span>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-doc-num">04</span>
                                <span class="student-pay-text">Transcript for GTU students are obtained only from GTU Website.</span>
                                <span class="student-pay-mini-icon"><i class="fas fa-check-circle" aria-hidden="true"></i></span>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-doc-num">05</span>
                                <div class="student-pay-text">
                                    For more information to get Transcript, watch the video guide below.
                                    <div class="student-row-actions">
                                        <a href="https://youtu.be/VYJVVkB1J8Q?si=ShZfMV7yvhDrOlGG" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                            <i class="fab fa-youtube" aria-hidden="true"></i>
                                            <span>Watch Transcript Video Guide</span>
                                        </a>
                                    </div>
                                </div>
                                <span class="student-pay-mini-icon"><i class="fas fa-book-open" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </article>

                    <!-- Right Card: For HNGU Students -->
                    <article class="student-doc-card student-reveal">
                        <div class="student-doc-header">
                            <div class="student-doc-head-left">
                                <div class="student-service-icon"><i class="fas fa-graduation-cap" aria-hidden="true"></i></div>
                                <div>
                                    <span class="student-section-kicker" style="margin-bottom: 2px;">HEMCHANDRACHARYA NORTH GUJARAT UNIVERSITY</span>
                                    <h3 class="student-doc-title">For HNGU Students</h3>
                                </div>
                            </div>
                            <span class="student-service-tag">02 Points</span>
                        </div>

                        <div class="student-pay-list">
                            <div class="student-pay-row">
                                <span class="student-doc-num">01</span>
                                <div class="student-pay-text">
                                    Refer Manual for Students: <strong>User Manual for Document Verification</strong>.
                                    <div class="student-row-actions">
                                        <?php if ($transcriptHnguManualPdf): ?>
                                            <a href="<?= htmlspecialchars($root_path . $transcriptHnguManualPdf['rel_path']) ?>" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>User Manual for Document Verification</span>
                                            </a>
                                        <?php else: ?>
                                            <button type="button" class="student-inline-pdf student-inline-pdf-pending" disabled aria-disabled="true" title="Upload PDF from Admin Panel -> Student Forms">
                                                <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                <span>User Manual for Document Verification</span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <span class="student-pay-mini-icon"><i class="fas fa-file-alt" aria-hidden="true"></i></span>
                            </div>

                            <div class="student-pay-row">
                                <span class="student-doc-num">02</span>
                                <div class="student-pay-text">
                                    Student has to apply directly through the HNGU Student Portal.
                                    <div class="student-row-actions">
                                        <a href="https://student.ngu.ac.in/" target="_blank" rel="noopener noreferrer" class="student-inline-pdf">
                                            <i class="fas fa-globe" aria-hidden="true"></i>
                                            <span>Open HNGU Student Portal</span>
                                        </a>
                                    </div>
                                </div>
                                <span class="student-pay-mini-icon"><i class="fas fa-laptop" aria-hidden="true"></i></span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <?php foreach ($moreTabs as $tab): if (in_array($tab['key'], ['bonafide-certificate', 'name-correction', 'transcript'], true)) continue; ?>
                <div class="student-tab-pane" id="tab-<?= htmlspecialchars($tab['key']) ?>">
                    <?php if ($tab['key'] === 'education-verification'): ?>
                        <div class="pane-title-wrap student-reveal">
                            <span class="pane-kicker">VERIFICATION DOCUMENT</span>
                            <h2 class="pane-heading">Student Education Verification</h2>
                            <p class="pane-desc">
                                Official document for student education verification will open directly once uploaded by the Student Section Admin.
                            </p>
                        </div>
                        <div class="student-about-story student-reveal">
                            <span class="student-section-kicker">OFFICIAL PDF DOCUMENT</span>
                            <p class="student-story-text">
                                The Student Education Verification PDF has not been uploaded yet. Please upload it from the Admin Panel (Student Forms), or contact the Student Section team.
                            </p>
                            <div class="student-portal-actions">
                                <button type="button" class="student-inline-pdf student-inline-pdf-pending" disabled aria-disabled="true" title="Upload PDF from Admin Panel -> Student Forms">
                                    <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                    <span>Student Education Verification Document</span>
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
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
    const moreDropdownMenu = document.getElementById('moreDropdownMenu');

    function positionMoreDropdown() {
        if (!moreItem || !moreDropdownMenu) return;
        moreDropdownMenu.classList.remove('align-left');
        moreDropdownMenu.style.left = '';
        moreDropdownMenu.style.right = '';

        const vw = document.documentElement.clientWidth || window.innerWidth;
        const itemRect = moreItem.getBoundingClientRect();
        const dropWidth = Math.max(moreDropdownMenu.offsetWidth || 0, vw <= 768 ? 240 : 280);

        if (itemRect.right - dropWidth < 12) {
            if (itemRect.left + dropWidth <= vw - 12) {
                moreDropdownMenu.classList.add('align-left');
            } else {
                const clampedLeft = Math.max(12 - itemRect.left, vw - 12 - dropWidth - itemRect.left);
                moreDropdownMenu.style.left = clampedLeft + 'px';
                moreDropdownMenu.style.right = 'auto';
            }
        }
    }

    // Toggle More dropdown on click
    if (moreBtn && moreItem) {
        positionMoreDropdown();
        moreItem.addEventListener('mouseenter', positionMoreDropdown);
        window.addEventListener('resize', positionMoreDropdown);

        moreBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            positionMoreDropdown();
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
            positionMoreDropdown();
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
