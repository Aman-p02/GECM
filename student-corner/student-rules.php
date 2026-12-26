<?php
$page_title = "Rules & Regulation | Government Engineering College, Modasa";
$active_page = 'student-rules';
$root_path = '../';
$extra_css = 'css/student-rules.css';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="dept-page" id="mainContent">

    <!-- Sticky Sub-Navigation Bar (Matching Central Library & Departments) -->
    <nav class="rules-subnav-bar" id="rulesSubNav" aria-label="Rules and Regulations Navigation">
        <div class="rules-nav-inner">
            <ul class="rules-nav-list" role="tablist">
                <li class="rules-nav-item active">
                    <button type="button" class="rules-nav-link active" data-tab="discipline" role="tab" aria-selected="true">
                        <span class="rules-nav-text">Study &amp; Discipline</span>
                    </button>
                </li>
                <li class="rules-nav-item">
                    <button type="button" class="rules-nav-link" data-tab="attendance" role="tab" aria-selected="false">
                        <span class="rules-nav-text">Attendance Rule</span>
                    </button>
                </li>
                <li class="rules-nav-item">
                    <button type="button" class="rules-nav-link" data-tab="evaluation" role="tab" aria-selected="false">
                        <span class="rules-nav-text">Evaluation System of GTU</span>
                    </button>
                </li>
                <li class="rules-nav-item">
                    <button type="button" class="rules-nav-link" data-tab="detention" role="tab" aria-selected="false">
                        <span class="rules-nav-text">GTU Detention Rules</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Tab Content Area -->
    <main class="dept-main-content">
        <div class="dept-container">

            <!-- TAB 1: STUDY & DISCIPLINE (WITH HERO & STATS STRIP) -->
            <section class="dept-tab-pane active" id="tab-discipline" role="tabpanel">
                <div class="dept-about-hero dept-reveal">
                    <span class="dept-kicker">STUDENT CORNER</span>
                    <h1 class="dept-heading">Rules &amp; Regulation</h1>
                    <p class="dept-tagline">
                        Official institutional code of conduct, attendance criteria, Gujarat Technological University (GTU) evaluation norms, grading system, and detention rules.
                    </p>

                    <div class="dept-stats-strip">
                        <div class="dept-stat-item">
                            <span class="dept-stat-num">75%</span>
                            <span class="dept-stat-label">MIN MANDATORY ATTENDANCE</span>
                        </div>
                        <div class="dept-stat-item">
                            <span class="dept-stat-num">70 / 30</span>
                            <span class="dept-stat-label">THEORY EXTERNAL / MID-SEM</span>
                        </div>
                        <div class="dept-stat-item">
                            <span class="dept-stat-num">50</span>
                            <span class="dept-stat-label">PRACTICAL MARKS (20+30)</span>
                        </div>
                        <div class="dept-stat-item">
                            <span class="dept-stat-num">Max 4</span>
                            <span class="dept-stat-label">PENDING BACKLOGS (FF)</span>
                        </div>
                    </div>
                </div>

                <div class="dept-section-header dept-reveal">
                    <span class="dept-section-kicker">CODE OF CONDUCT</span>
                    <h2>Study and Discipline</h2>
                    <p>University enrollment compliance, campus discipline standards, and expected student conduct.</p>
                </div>

                <div class="lib-zones-grid dept-reveal">
                    <article class="lib-zone-card">
                        <div class="lib-zone-icon"><i class="fas fa-id-card" aria-hidden="true"></i></div>
                        <h3 class="lib-zone-title">GTU Enrollment &amp; Rules</h3>
                        <p class="lib-zone-desc">
                            All students are required to get enrolled at Gujarat Technological University by filling the prescribed form available at student section. The student will be required to abide by the rules and regulations along with instructions issued by the college authorities from time to time.
                        </p>
                    </article>

                    <article class="lib-zone-card">
                        <div class="lib-zone-icon"><i class="fas fa-ban" aria-hidden="true"></i></div>
                        <h3 class="lib-zone-title">Discipline &amp; Anti-Ragging</h3>
                        <p class="lib-zone-desc">
                            No student will indulge in the activities like ragging, misbehavior, indiscipline and will not help in promoting them. Students found indulging in any such activity will be immediately expelled from college.
                        </p>
                    </article>

                    <article class="lib-zone-card">
                        <div class="lib-zone-icon"><i class="fas fa-award" aria-hidden="true"></i></div>
                        <h3 class="lib-zone-title">Academic &amp; Social Dignity</h3>
                        <p class="lib-zone-desc">
                            The students are instructed to act and behave in a way to dignify the name of the college in the field of academic, sports, social service, economic development of the nation, such that one can be proud of being a student of this institute.
                        </p>
                    </article>
                </div>
            </section>

            <!-- TAB 2: ATTENDANCE RULE -->
            <section class="dept-tab-pane" id="tab-attendance" role="tabpanel">
                <div class="dept-section-header dept-reveal">
                    <span class="dept-section-kicker">MANDATORY ACADEMIC CRITERIA</span>
                    <h2>Attendance Rule</h2>
                    <p>Minimum attendance percentage required to fill GTU examination forms and sit for End Semester Examinations.</p>
                </div>

                <div class="lib-zones-grid dept-reveal">
                    <article class="lib-zone-card">
                        <div class="lib-zone-icon"><i class="fas fa-calendar-check" aria-hidden="true"></i></div>
                        <h3 class="lib-zone-title">Minimum 75% Attendance</h3>
                        <p class="lib-zone-desc">
                            Minimum <strong>75% attendance</strong> is must for filling the GTU Examination form and to appear in End Semester or External Examination.
                        </p>
                    </article>

                    <article class="lib-zone-card">
                        <div class="lib-zone-icon"><i class="fas fa-notes-medical" aria-hidden="true"></i></div>
                        <h3 class="lib-zone-title">Illness Absentia Concession (10%)</h3>
                        <p class="lib-zone-desc">
                            10% of total absent of students due to illness may be considered by Institute. (Circular No: <strong>GTU/Circular/M.L./2011/2763</strong> Date: 02-04-2011)
                        </p>
                    </article>

                    <article class="lib-zone-card">
                        <div class="lib-zone-icon"><i class="fas fa-calculator" aria-hidden="true"></i></div>
                        <h3 class="lib-zone-title">Medical Absentia Example</h3>
                        <p class="lib-zone-desc">
                            <strong>Example:</strong> If you are absent for 20 days due to illness then present of only 2 days will be considered.
                        </p>
                    </article>
                </div>
            </section>

            <!-- TAB 3: EVALUATION SYSTEM OF GTU -->
            <section class="dept-tab-pane" id="tab-evaluation" role="tabpanel">
                <div class="dept-section-header dept-reveal">
                    <span class="dept-section-kicker">AS PER PREVAILING NORMS</span>
                    <h2>Evaluation System of Gujarat Technological University</h2>
                    <p>Examination structure for B.E. and M.E. courses, component marks distribution, passing standards, and grade points scale.</p>
                </div>

                <div class="lib-rules-grid dept-reveal">
                    <article class="lib-rule-card">
                        <h3><i class="fas fa-book-open" aria-hidden="true"></i> Theory (Written Exam) Component</h3>
                        <p>
                            Evaluation system for degree engineering (B.E.) is divided in to two part viz. <strong>Theory</strong> and <strong>Practical</strong> component. The same pattern is also followed for Master in Engineering (M.E.).
                        </p>
                        <p>
                            The theory (written exam) component is further divided into two sub components: <strong>70% weightage</strong> is given to External Exam conducted by the university and <strong>30% weightage</strong> is for Mid Semester Exam conducted by the institute.
                        </p>
                    </article>

                    <article class="lib-rule-card">
                        <h3><i class="fas fa-flask" aria-hidden="true"></i> Practical Component (50 Marks)</h3>
                        <p>
                            The practical component of the examination consisting of 50 marks, is divided into two sub components: <strong>Internal component (20 marks)</strong> and <strong>Viva Voce (30 marks)</strong>.
                        </p>
                        <p>
                            The marks for the internal component are to be awarded by the instructor on the basis of assignments, seminars, quizzes, attendance and practical work etc. The scheme of assessment is to be decided by the instructor of the course and announced at the beginning of the course.
                        </p>
                    </article>

                    <article class="lib-rule-card">
                        <h3><i class="fas fa-user-tie" aria-hidden="true"></i> Viva Voce Pattern</h3>
                        <p>
                            For the component of Viva Voce, the pattern is different for semester 1 to 4 and semester 5 to 8 of B.E. The pattern for M.E. is same as followed for BE semester 5 to 8.
                        </p>
                        <p>
                            For <strong>BE semester 1 to 4</strong>, the Viva Voce has to be conducted by the instructor of the course at the end of the semester while taking the submission of the term work/assignments. For <strong>BE semester 5 to 8 and M.E.</strong>, the Viva Voce is to be conducted by the external faculty appointed by the university.
                        </p>
                    </article>

                    <article class="lib-rule-card">
                        <h3><i class="fas fa-chart-line" aria-hidden="true"></i> Grade &amp; SPI Calculation</h3>
                        <p>
                            The final grade of the subject is given after adding the marks secured by the student in all the components. The Marks will be converted to grade and then to grade point.
                        </p>
                        <p>
                            Semester progressive index is then calculated using the grade points and credit of the subject. The passing marks required in each component as well as the grade points corresponding to each grade are as mentioned below.
                        </p>
                    </article>
                </div>

                <h3 class="rules-sub-title dept-reveal">Component Marks &amp; Passing Standard</h3>

                <!-- Desktop & Tablet Table -->
                <div class="dept-table-wrap rules-table-wide-wrap dept-reveal">
                    <table class="dept-clean-table dept-clean-table-wide">
                        <thead>
                            <tr>
                                <th rowspan="2">Sr. No.</th>
                                <th rowspan="2">Courses</th>
                                <th colspan="2">University Theory Exam</th>
                                <th colspan="2">Mid Semester Exam</th>
                                <th colspan="4">Practical / Continuous Evaluation / Viva Voce etc.</th>
                            </tr>
                            <tr>
                                <th>Max.Marks</th>
                                <th>Passing Marks</th>
                                <th>Max.Marks</th>
                                <th>Passing Marks</th>
                                <th>Internal Max.Marks</th>
                                <th>Internal Passing Marks</th>
                                <th>Viva Voce Max.Marks</th>
                                <th>Viva Voce Passing Marks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>1</strong></td>
                                <td><strong>B.E.</strong></td>
                                <td>70</td>
                                <td><strong>23</strong></td>
                                <td>30</td>
                                <td><strong>12</strong></td>
                                <td>20</td>
                                <td><strong>10</strong></td>
                                <td>30</td>
                                <td><strong>15</strong></td>
                            </tr>
                            <tr>
                                <td><strong>2</strong></td>
                                <td><strong>M.E.</strong></td>
                                <td>70</td>
                                <td><strong>35</strong></td>
                                <td>30</td>
                                <td><strong>15</strong></td>
                                <td>20</td>
                                <td><strong>10</strong></td>
                                <td>30</td>
                                <td><strong>15</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Stacked Passing Marks Cards (<= 640px) -->
                <div class="rules-mobile-marks dept-reveal" aria-label="Passing Marks Summary for Mobile">
                    <div class="rules-mobile-card">
                        <div class="rules-mobile-card-head">
                            <span>B.E. (Degree Engineering)</span>
                            <span class="dept-tag-grade">Sr. 1</span>
                        </div>
                        <div class="rules-mobile-grid">
                            <div class="rules-mobile-cell">
                                <span>University Theory (Pass / Max)</span>
                                <strong>23 / 70</strong>
                            </div>
                            <div class="rules-mobile-cell">
                                <span>Mid Semester (Pass / Max)</span>
                                <strong>12 / 30</strong>
                            </div>
                            <div class="rules-mobile-cell">
                                <span>Internal (Pass / Max)</span>
                                <strong>10 / 20</strong>
                            </div>
                            <div class="rules-mobile-cell">
                                <span>Viva Voce (Pass / Max)</span>
                                <strong>15 / 30</strong>
                            </div>
                        </div>
                    </div>

                    <div class="rules-mobile-card">
                        <div class="rules-mobile-card-head">
                            <span>M.E. (Master of Engineering)</span>
                            <span class="dept-tag-grade">Sr. 2</span>
                        </div>
                        <div class="rules-mobile-grid">
                            <div class="rules-mobile-cell">
                                <span>University Theory (Pass / Max)</span>
                                <strong>35 / 70</strong>
                            </div>
                            <div class="rules-mobile-cell">
                                <span>Mid Semester (Pass / Max)</span>
                                <strong>15 / 30</strong>
                            </div>
                            <div class="rules-mobile-cell">
                                <span>Internal (Pass / Max)</span>
                                <strong>10 / 20</strong>
                            </div>
                            <div class="rules-mobile-cell">
                                <span>Viva Voce (Pass / Max)</span>
                                <strong>15 / 30</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <h3 class="rules-sub-title dept-reveal">Grade &amp; Grade Points Scale</h3>
                <div class="dept-table-wrap dept-table-compact dept-reveal">
                    <table class="dept-clean-table">
                        <thead>
                            <tr>
                                <th>Grade</th>
                                <th>Grade Point</th>
                                <th>Marks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="dept-tag-grade">AA</span></td>
                                <td><strong>10</strong></td>
                                <td>85-100</td>
                            </tr>
                            <tr>
                                <td><span class="dept-tag-grade">AB</span></td>
                                <td><strong>9</strong></td>
                                <td>75-84</td>
                            </tr>
                            <tr>
                                <td><span class="dept-tag-grade">BB</span></td>
                                <td><strong>8</strong></td>
                                <td>65-74</td>
                            </tr>
                            <tr>
                                <td><span class="dept-tag-grade">BC</span></td>
                                <td><strong>7</strong></td>
                                <td>55-64</td>
                            </tr>
                            <tr>
                                <td><span class="dept-tag-grade">CC</span></td>
                                <td><strong>6</strong></td>
                                <td>45-54</td>
                            </tr>
                            <tr>
                                <td><span class="dept-tag-grade">CD</span></td>
                                <td><strong>5</strong></td>
                                <td>40-44</td>
                            </tr>
                            <tr>
                                <td><span class="dept-tag-grade">DD</span></td>
                                <td><strong>4</strong></td>
                                <td>35-39</td>
                            </tr>
                            <tr>
                                <td><span class="dept-tag-fail">FF</span></td>
                                <td><strong style="color: #dc2626;">0</strong></td>
                                <td><strong style="color: #dc2626;">&lt;35</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- TAB 4: GTU DETENTION RULES -->
            <section class="dept-tab-pane" id="tab-detention" role="tabpanel">
                <div class="dept-section-header dept-reveal">
                    <span class="dept-section-kicker">ACADEMIC PROGRESSION</span>
                    <h2>GTU Detention Rules</h2>
                    <p>Pending backlog limits (FF), immediate previous semester rule, backlog example, and attendance conditions.</p>
                </div>

                <div class="lib-zones-grid dept-reveal">
                    <article class="lib-zone-card">
                        <div class="lib-zone-icon"><i class="fas fa-layer-group" aria-hidden="true"></i></div>
                        <h3 class="lib-zone-title">Maximum 4 Pending Backlogs (FF)</h3>
                        <p class="lib-zone-desc">
                            At any point in time, a student can have maximum <strong>4 backlogs (FF)</strong> pending.
                        </p>
                    </article>

                    <article class="lib-zone-card">
                        <div class="lib-zone-icon"><i class="fas fa-exclamation-triangle" aria-hidden="true"></i></div>
                        <h3 class="lib-zone-title">Detention Above 4 Backlogs</h3>
                        <p class="lib-zone-desc">
                            If backlogs are more than 4 than new subjects will not be allocated and he/she is <strong>detained for one year</strong>.
                        </p>
                    </article>

                    <article class="lib-zone-card">
                        <div class="lib-zone-icon"><i class="fas fa-history" aria-hidden="true"></i></div>
                        <h3 class="lib-zone-title">Previous Semester Exclusion</h3>
                        <p class="lib-zone-desc">
                            <strong>Immediate previous semester backlogs</strong> are not counted for detain purpose.
                        </p>
                    </article>
                </div>

                <blockquote class="dept-lead-quote dept-reveal">
                    <strong>Example:</strong> Suppose you have 2 backlogs in Semester-I, 1 backlog in Semester-II and 3 backlogs in Semester-III and you are studying in 4th semester. Now Total Backlog = 6(2+1+3) but for detaining purpose only 3 (2+1) will be counted and you are not detained. But when you reach to 5th semester then all the backlogs before Semester-IV will be counted and if you have not cleared any of previous backlogs then you are detained.
                </blockquote>

                <div class="lib-rules-grid dept-reveal">
                    <article class="lib-rule-card">
                        <h3><i class="fas fa-calendar-check" aria-hidden="true"></i> Attendance Rule</h3>
                        <p>
                            Minimum <strong>75% attendance</strong> is must fill in GTU Examination form and to appear in End Semester or External Examination.
                        </p>
                    </article>

                    <article class="lib-rule-card">
                        <h3><i class="fas fa-notes-medical" aria-hidden="true"></i> Medical Absentia Rule &amp; Example</h3>
                        <p>
                            10% of total absentia of students due to illness may be considered by Institute. (Circular No: <strong>GTU/Circular/M.L./2011/2763</strong> Date: 02-04-2011).
                        </p>
                        <p>
                            <strong>Example:</strong> If you are absent for 20 days due to illness then present of only 2 days will be considered.
                        </p>
                    </article>
                </div>
            </section>

        </div>
    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navItems = document.querySelectorAll('.rules-nav-list .rules-nav-item');
    const navLinks = document.querySelectorAll('.rules-nav-list .rules-nav-link');
    const tabPanes = document.querySelectorAll('.dept-tab-pane');

    function updateSubnavTop() {
        const isMobile = window.innerWidth <= 991;
        if (isMobile) {
            document.documentElement.style.setProperty('--site-main-nav-height', '0px');
        } else {
            const mainNav = document.querySelector('.hdr-nav') || document.querySelector('.navbar');
            const h = mainNav ? mainNav.offsetHeight : 52;
            document.documentElement.style.setProperty('--site-main-nav-height', h + 'px');
        }
    }
    updateSubnavTop();
    window.addEventListener('resize', updateSubnavTop);

    function switchTab(targetTab) {
        navItems.forEach(item => item.classList.remove('active'));
        navLinks.forEach(link => {
            link.classList.remove('active');
            link.setAttribute('aria-selected', 'false');
        });
        tabPanes.forEach(pane => pane.classList.remove('active'));

        const activeBtn = document.querySelector('.rules-nav-link[data-tab="' + targetTab + '"]');
        if (activeBtn) {
            activeBtn.classList.add('active');
            activeBtn.setAttribute('aria-selected', 'true');
            if (activeBtn.parentElement) activeBtn.parentElement.classList.add('active');
        }

        const activePane = document.getElementById('tab-' + targetTab);
        if (activePane) {
            activePane.classList.add('active');
            setupRevealElements(activePane);
        }
    }

    navLinks.forEach(btn => {
        btn.addEventListener('click', function () {
            const target = this.getAttribute('data-tab');
            switchTab(target);
            if (history.pushState) {
                history.pushState(null, null, '#' + target);
            }
        });
    });

    const hash = window.location.hash.replace('#', '');
    if (hash && document.getElementById('tab-' + hash)) {
        switchTab(hash);
    }

    let revealObserver = null;
    if ('IntersectionObserver' in window) {
        revealObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    obs.unobserve(entry.target);
                }
            });
        }, {
            root: null,
            rootMargin: '0px 0px -20px 0px',
            threshold: 0.02
        });
    }

    function setupRevealElements(container) {
        if (!container) return;
        const targets = container.querySelectorAll('.dept-reveal');
        const vh = window.innerHeight || document.documentElement.clientHeight;
        let idx = 0;
        targets.forEach(el => {
            if (el.classList.contains('is-revealed')) return;
            const rect = el.getBoundingClientRect();
            if (rect.top < vh - 20 && rect.bottom > 0) {
                setTimeout(() => el.classList.add('is-revealed'), 50 + idx * 60);
                idx += 1;
                if (revealObserver) revealObserver.unobserve(el);
            } else if (revealObserver) {
                revealObserver.observe(el);
            } else {
                el.classList.add('is-revealed');
            }
        });
    }

    const initialPane = document.querySelector('.dept-tab-pane.active');
    if (initialPane) setupRevealElements(initialPane);
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
