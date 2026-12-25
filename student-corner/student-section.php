<?php
$page_title = "Student Section | Government Engineering College, Modasa";
$active_page = 'student-section';
$root_path = '../';
$extra_css = 'css/student-section.css';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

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
                                <button type="button" 
                                        class="student-dropdown-link" 
                                        data-tab="<?= $tab['key'] ?>"
                                        data-name="<?= htmlspecialchars($tab['name']) ?>"
                                        role="menuitem">
                                    <?= htmlspecialchars($tab['name']) ?>
                                </button>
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
                            <i class="fas fa-chevron-circle-right" aria-hidden="true"></i>
                            <span>Student Registration</span>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="fees-payment">
                            <i class="fas fa-chevron-circle-right" aria-hidden="true"></i>
                            <span>Fees Payment</span>
                        </button>
                        <a href="<?= $root_path ?>student-corner/scholarships" class="student-act-item">
                            <i class="fas fa-chevron-circle-right" aria-hidden="true"></i>
                            <span>Scholarships</span>
                        </a>
                        <button type="button" class="student-act-item" data-jump-tab="admission-cancellation">
                            <i class="fas fa-chevron-circle-right" aria-hidden="true"></i>
                            <span>Admission Cancellation</span>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="institute-transfer">
                            <i class="fas fa-chevron-circle-right" aria-hidden="true"></i>
                            <span>Institute Transfer</span>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="student-icard">
                            <i class="fas fa-chevron-circle-right" aria-hidden="true"></i>
                            <span>Student I-Card</span>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="gtu-certificates">
                            <i class="fas fa-chevron-circle-right" aria-hidden="true"></i>
                            <span>GTU certificates</span>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="bonafide-certificate" data-jump-more="true" data-jump-name="Bonafide / Character Certificate">
                            <i class="fas fa-chevron-circle-right" aria-hidden="true"></i>
                            <span>Bona fide / Character Certificate</span>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="name-correction" data-jump-more="true" data-jump-name="Name Correction">
                            <i class="fas fa-chevron-circle-right" aria-hidden="true"></i>
                            <span>Name Correction</span>
                        </button>
                        <button type="button" class="student-act-item" data-jump-tab="transcript" data-jump-more="true" data-jump-name="Transcript">
                            <i class="fas fa-chevron-circle-right" aria-hidden="true"></i>
                            <span>Transcript</span>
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

            <?php foreach (array_merge(array_slice($primaryTabs, 1), $moreTabs) as $tab): ?>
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
