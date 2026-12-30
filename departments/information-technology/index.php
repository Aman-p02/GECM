<?php
// Set Page Variables
$page_title = "Department of Information Technology - Government Engineering College, Modasa";
$page_description = "Department of Information Technology at GEC Modasa. Discover IT faculty profiles, curriculum, computer laboratories, technical events, syllabus, and publications.";
$page_keywords = "Information Technology GEC Modasa, IT Engineering GECM, GTU IT Engineering, IT Faculty Modasa, Gujarat IT Admissions";
$active_page = "departments";
$root_path = "../../";
$extra_css = "departments/information-technology/css/department.css";
$extra_js = "departments/information-technology/js/department.js";

$deptCode = 'IT';
$deptName = 'Information Technology';

// Include Header
include_once __DIR__ . '/../../includes/header.php';
include_once __DIR__ . '/../includes/department-seo.php';
?>
<link rel="stylesheet" href="../includes/faculty.css?v=<?= @filemtime(__DIR__ . '/../includes/faculty.css') ?: '1' ?>">
<link rel="stylesheet" href="../includes/activities.css?v=<?= @filemtime(__DIR__ . '/../includes/activities.css') ?: '1' ?>">
<link rel="stylesheet" href="../includes/publications.css?v=<?= @filemtime(__DIR__ . '/../includes/publications.css') ?: '1' ?>">
<link rel="stylesheet" href="../includes/advisory-board.css?v=<?= @filemtime(__DIR__ . '/../includes/advisory-board.css') ?: '1' ?>">
<link rel="stylesheet" href="../includes/newsletters.css?v=<?= @filemtime(__DIR__ . '/../includes/newsletters.css') ?: '1' ?>">

<div class="dept-page" id="mainContent" data-active-tab="about">

    <!-- Sticky sub-navigation bar -->
    <nav class="dept-subnav-bar" id="deptSubNav" aria-label="Department Navigation">
        <div class="dept-container">
            <div class="dept-subnav-wrapper">
                <ul class="dept-subnav-list" role="tablist">
                    <li class="dept-subnav-item active">
                        <button type="button" class="dept-subnav-link active" data-tab="about" role="tab" aria-selected="true">About</button>
                    </li>
                    <li class="dept-subnav-item">
                        <button type="button" class="dept-subnav-link" data-tab="vision-mission" role="tab" aria-selected="false">Vision &amp; Mission</button>
                    </li>
                    <li class="dept-subnav-item">
                        <a href="https://syllabus.gtu.ac.in/" target="_blank" rel="noopener noreferrer" class="dept-subnav-link" aria-label="GTU Official Syllabus Portal">
                            <span>Syllabus</span>
                        </a>
                    </li>
                    <li class="dept-subnav-item">
                        <button type="button" class="dept-subnav-link" data-tab="faculty" role="tab" aria-selected="false">Faculty</button>
                    </li>
                    <li class="dept-subnav-item">
                        <button type="button" class="dept-subnav-link" data-tab="activities" role="tab" aria-selected="false">Activities</button>
                    </li>
                    <li class="dept-subnav-item">
                        <button type="button" class="dept-subnav-link" data-tab="facilities" role="tab" aria-selected="false">Facilities &amp; Labs</button>
                    </li>
                    <li class="dept-subnav-item">
                        <button type="button" class="dept-subnav-link" data-tab="publications" role="tab" aria-selected="false">Publications</button>
                    </li>
                    <li class="dept-subnav-item">
                        <button type="button" class="dept-subnav-link" data-tab="advisory-board" role="tab" aria-selected="false">Advisory Board</button>
                    </li>
                    <li class="dept-subnav-item">
                        <button type="button" class="dept-subnav-link" data-tab="newsletters" role="tab" aria-selected="false">Newsletters</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Tab panels container -->
    <main class="dept-main-content">
        <div class="dept-container">

            <!-- Tab 1: About Department -->
            <section class="dept-tab-pane active" id="tab-about">
                <div class="dept-about-hero" style="margin-bottom: 56px;">
                    <!-- Two-column hero grid (7 cols left, 5 cols right) -->
                    <div class="dept-hero-grid">
                        <div class="dept-hero-text">
                            <span class="dept-kicker">DEPARTMENT OF</span>
                            <h1 class="dept-heading">Information Technology</h1>
                            <p class="dept-tagline">
                                Empowering next-generation IT professionals through technical innovation, software engineering, network administration, and hands-on laboratory learning since 1999.
                            </p>
                        </div>
                        <div class="dept-hero-media">
                            <img src="images/department_building.jpg" alt="Government Engineering College Modasa - Computer and Information Technology Department Building" class="dept-hero-photo">
                        </div>
                    </div>

                    <!-- Key metrics counter strip -->
                    <div class="dept-stats-strip">
                        <div class="dept-stat-item">
                            <span class="dept-stat-num">1999</span>
                            <span class="dept-stat-label">YEAR OF ESTABLISHMENT</span>
                        </div>
                        <div class="dept-stat-item">
                            <span class="dept-stat-num">120</span>
                            <span class="dept-stat-label">ANNUAL APPROVED INTAKE</span>
                        </div>
                        <div class="dept-stat-item">
                            <span class="dept-stat-num">10</span>
                            <span class="dept-stat-label">SPECIALIZED LABS &amp; HALLS</span>
                        </div>
                        <div class="dept-stat-item">
                            <span class="dept-stat-num">15</span>
                            <span class="dept-stat-label">FACULTY MEMBERS</span>
                        </div>
                    </div>
                </div>

                <div class="dept-section-header">
                    <span class="dept-section-kicker">ACADEMIC OVERVIEW</span>
                    <h2>About the Department</h2>
                    <p>Pioneering software engineering, network administration, and laboratory discovery at Government Engineering College, Modasa since 1999.</p>
                </div>

                <div class="dept-story-body">
                    <blockquote class="dept-lead-quote">
                        "Equipping future IT leaders with core engineering foundations, robust networking acumen, and industry-aligned software design expertise."
                    </blockquote>
                    <p>
                        This department is running since 1999. The staff has developed required laboratories in the areas like Computer Hardware, Computer Networking &amp; Security, Database Management System, Computer Graphics and Internet Technology in tune with real-time systems. The IT Department is equipped with around 100+ computers with multimedia software and LAN Systems with Internet connection.
                    </p>
                    <p>
                        The internet access is provided to the students to update their knowledge in the various fields. The campus-wide area network is managed through this department.
                    </p>
                    <p>
                        Computer Engineering and Information Technology department run in a newly constructed, well-furnished building. The main strength of the department is highly qualified and well-experienced faculties. Also, the department is well equipped with an ample number of computer systems, networking of more than 250 nodes and required software and hardware. Department has well equipped 10 computer laboratories and two seminar halls. Campus Wide Network of college is handled by the department with 30 Wi-Fi access points with 1 controller. It has High-End Servers available for various activities.
                    </p>
                </div>

                <!-- About the Programme Section -->
                <div class="dept-programme-section">
                    <div class="dept-section-header">
                        <span class="dept-section-kicker">DISCIPLINE &amp; CAREER PATHS</span>
                        <h2>About the Programme</h2>
                        <p>Integrating computer science, telecommunications, and software systems to develop robust, secure, and scalable information networks.</p>
                    </div>

                    <p class="dept-programme-lead">
                        The field of information technology (IT) covers the design, administration and support of computer and telecommunications systems. Professionals in the IT field work with businesses and organizations to set up and support viable computer networks that will keep systems efficient and reliable. At the professional level, the discipline offers vital career avenues:
                    </p>

                    <div class="dept-avenues-grid">
                        <div class="dept-avenue-card">
                            <div class="dept-avenue-header">
                                <div class="dept-avenue-icon"><i class="fas fa-network-wired"></i></div>
                                <h4>Network &amp; Security Engineering</h4>
                            </div>
                            <p>Design, secure, and administer enterprise computer networks, telecommunications frameworks, cloud architectures, firewalls, and IoT infrastructure.</p>
                        </div>

                        <div class="dept-avenue-card">
                            <div class="dept-avenue-header">
                                <div class="dept-avenue-icon"><i class="fas fa-laptop-code"></i></div>
                                <h4>Software &amp; Web Systems</h4>
                            </div>
                            <p>Develop, test, and deploy database-driven web applications, modern RESTful APIs, cloud microservices, and mobile software systems using open-source technologies.</p>
                        </div>
                    </div>

                    <div class="dept-story-body">
                        <p>
                            Aspiring IT professionals typically need a bachelor's degree in a technology field, such as computer science, information systems management, programming or networking. Even without a degree, experience in an entry-level help desk position could help IT professionals advance with professional certification or vocational training. The fundamentals of a degree program generally include computer hardware, programming, networking, and technical theory. Depending on the major, students also learn IT management, website development, computer circuitry, systems analysis, and database management. Some programs also include internship opportunities.
                        </p>
                    </div>

                    <!-- Under Graduate Courses Table -->
                    <div class="dept-section-header" style="margin-top: 56px;">
                        <span class="dept-section-kicker">ACADEMIC DEGREE OFFERINGS</span>
                        <h2>Undergraduate Programme</h2>
                        <p>Approved by the All India Council for Technical Education (AICTE), New Delhi and affiliated with Gujarat Technological University (GTU), Ahmedabad.</p>
                    </div>

                    <div class="dept-table-wrap">
                        <table class="dept-clean-table">
                            <thead>
                                <tr>
                                    <th>Name of Course</th>
                                    <th>Degree Type</th>
                                    <th>Period (Years)</th>
                                    <th>Approved Intake</th>
                                    <th>Year of Starting</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Information Technology</strong></td>
                                    <td><span class="dept-tag-ug">UG (B.E.)</span></td>
                                    <td>4 Years (8 Semesters)</td>
                                    <td><span class="dept-badge">120 Seats</span></td>
                                    <td>1999</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Tab 2: Vision & Mission -->
            <section class="dept-tab-pane" id="tab-vision-mission">
                <div class="dept-section-header">
                    <span class="dept-section-kicker">ACADEMIC CHARTER</span>
                    <h2>Vision &amp; Mission</h2>
                    <p>Guiding principles, strategic commitments, and educational objectives defining our engineering pedagogy.</p>
                </div>

                <div class="dept-charter-card dept-vision-hero-card">
                    <span class="dept-vision-quote-mark">“</span>
                    <blockquote class="dept-vision-statement">
                        To become a prominent department producing technically competent and skilled intellectual IT professionals with research, innovation and entrepreneurial skills, inculcating moral values and societal concerns.
                    </blockquote>
                </div>

                <div class="dept-charter-card" style="margin-bottom: 48px;">
                    <h3 style="font-size: 1.15rem; font-weight: 700; color: #111; margin-bottom: 24px; text-transform: uppercase; letter-spacing: 0.05em;">Mission of the Department</h3>
                    <ul class="dept-mission-steps">
                        <li class="dept-mission-item">
                            <span class="dept-mission-index">I</span>
                            <div class="dept-mission-text">
                                To create globally competent students having ability to provide technical solutions in the field of Information Technology.
                            </div>
                        </li>
                        <li class="dept-mission-item">
                            <span class="dept-mission-index">II</span>
                            <div class="dept-mission-text">
                                To create facilities and expertise in the field of Information Technology where students and faculty can enhance their understanding of technology.
                            </div>
                        </li>
                        <li class="dept-mission-item">
                            <span class="dept-mission-index">III</span>
                            <div class="dept-mission-text">
                                To enhance industry institute interaction programme to get acquainted with corporate culture.
                            </div>
                        </li>
                        <li class="dept-mission-item">
                            <span class="dept-mission-index">IV</span>
                            <div class="dept-mission-text">
                                To induce moral, ethical values and spirit of social commitment.
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Objectives (PEOs and PSOs) -->
                <div class="dept-objectives-grid">
                    <div class="dept-obj-card">
                        <h4>Program Educational Objectives (PEOs)</h4>
                        <div class="dept-obj-lead">Graduates will:</div>
                        <ul class="dept-obj-list">
                            <li><strong>PEO 1:</strong> Be prepared to gain employment as a successful IT professional and/or pursue higher studies.</li>
                            <li><strong>PEO 2:</strong> Be capable to adapt advanced state of the art Information technology for professional excellence and Research and be a lifelong learner.</li>
                            <li><strong>PEO 3:</strong> Work productively exhibiting ethical qualities for the betterment of society.</li>
                            <li><strong>PEO 4:</strong> Possess leadership and entrepreneurial qualities, work harmoniously as a team member with effective communication skills.</li>
                        </ul>
                    </div>

                    <div class="dept-obj-card">
                        <h4>Program Specific Outcomes (PSOs)</h4>
                        <div class="dept-obj-lead">Information Technology Graduate will be able to:</div>
                        <ul class="dept-obj-list">
                            <li><strong>PSO 1:</strong> Effectively integrate IT-based solutions into the user environment.</li>
                            <li><strong>PSO 2:</strong> Possess professional skill set of software design process using open source technologies.</li>
                            <li><strong>PSO 3:</strong> Apply concepts of core areas of Information Technology- Data Structures, Database Management Systems, Operating Systems, Computer Network and Software Engineering to provide innovative solution.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Tab: Faculty Directory (Dynamic from Admin Panel) -->
            <?php include __DIR__ . '/../includes/faculty-tab.php'; ?>

            <!-- Tab: Activities & Events (Dynamic from Admin Panel) -->
            <?php include __DIR__ . '/../includes/activities-tab.php'; ?>

            <!-- Tab 3: Facilities & Labs -->
            <section class="dept-tab-pane" id="tab-facilities">
                <div class="dept-section-header">
                    <span class="dept-section-kicker">EXPERIMENTAL INFRASTRUCTURE</span>
                    <h2>Laboratories &amp; Facilities</h2>
                    <p>Modern computing infrastructure supporting coursework from fundamental algorithmic programming to advanced capstone innovation.</p>
                </div>

                <div class="dept-labs-showcase">
                    <!-- Lab 1 -->
                    <div class="dept-lab-card">
                        <div class="dept-lab-image-frame">
                            <img src="images/labs/lab_8212_project.jpg" alt="Room 8212 - IT Project &amp; Research Lab" loading="lazy" onerror="this.src='../../images/slider/default.jpg'">
                        </div>
                        <div class="dept-lab-details">
                            <span class="dept-lab-room">Room 8212</span>
                            <h3 class="dept-lab-title">IT Project &amp; Research Lab</h3>
                            <p class="dept-lab-desc">Equipped for final-year undergraduate capstone development, multidisciplinary software research, and prototype validation with high-spec desktop machines.</p>
                        </div>
                    </div>

                    <!-- Lab 2 -->
                    <div class="dept-lab-card">
                        <div class="dept-lab-image-frame">
                            <img src="images/labs/8213-lab.png" alt="Room 8213 - Web Technology &amp; Cloud Computing Lab" loading="lazy" onerror="this.src='../../images/slider/default.jpg'">
                        </div>
                        <div class="dept-lab-details">
                            <span class="dept-lab-room">Room 8213</span>
                            <h3 class="dept-lab-title">Web Technology &amp; Cloud Computing Lab</h3>
                            <p class="dept-lab-desc">Dedicated to Web Development, Cloud Computing, RESTful API Design, and Full-Stack framework development utilizing modern Linux environments.</p>
                        </div>
                    </div>

                    <!-- Lab 3 -->
                    <div class="dept-lab-card">
                        <div class="dept-lab-image-frame">
                            <img src="images/labs/lab_8215_programming2.jpg" alt="Room 8215 - Database &amp; Software Systems Lab" loading="lazy" onerror="this.src='../../images/slider/default.jpg'">
                        </div>
                        <div class="dept-lab-details">
                            <span class="dept-lab-room">Room 8215</span>
                            <h3 class="dept-lab-title">Database &amp; Software Systems Lab</h3>
                            <p class="dept-lab-desc">Equipped with enterprise relational database servers (Oracle, MySQL, PostgreSQL) and software testing suites for practical coursework.</p>
                        </div>
                    </div>

                    <!-- Lab 4 -->
                    <div class="dept-lab-card">
                        <div class="dept-lab-image-frame">
                            <img src="images/labs/lab_8216_pps.jpg" alt="Room 8216 - Programming for Problem Solving Lab" loading="lazy" onerror="this.src='../../images/slider/default.jpg'">
                        </div>
                        <div class="dept-lab-details">
                            <span class="dept-lab-room">Room 8216</span>
                            <h3 class="dept-lab-title">Programming for Problem Solving Lab</h3>
                            <p class="dept-lab-desc">Designed for first-year IT students to master algorithmic thinking, data structures, and core programming paradigms using C, C++, and Python.</p>
                        </div>
                    </div>

                    <!-- Lab 5 -->
                    <div class="dept-lab-card">
                        <div class="dept-lab-image-frame">
                            <img src="images/labs/lab_8217_programming3.jpg" alt="Room 8217 - Network Security &amp; IoT Lab" loading="lazy" onerror="this.src='../../images/slider/default.jpg'">
                        </div>
                        <div class="dept-lab-details">
                            <span class="dept-lab-room">Room 8217</span>
                            <h3 class="dept-lab-title">Network Security &amp; IoT Lab</h3>
                            <p class="dept-lab-desc">Advanced networking facility with managed switches, traffic analysis tools, Wireshark packet capture stations, and IoT sensor interface nodes.</p>
                        </div>
                    </div>

                    <!-- Lab 6 -->
                    <div class="dept-lab-card">
                        <div class="dept-lab-image-frame">
                            <img src="images/labs/seminar_hall.jpg" alt="IT Department Seminar Hall" loading="lazy" onerror="this.src='../../images/slider/default.jpg'">
                        </div>
                        <div class="dept-lab-details">
                            <span class="dept-lab-room">Presentation Complex</span>
                            <h3 class="dept-lab-title">IT Department Seminar Hall</h3>
                            <p class="dept-lab-desc">Air-conditioned presentation auditorium equipped with digital audiovisual systems for expert guest lectures, workshops, and project viva defenses.</p>
                        </div>
                    </div>
                </div>

                <!-- Key Department Facilities (Below Laboratory Showcase) -->
                <div class="dept-section-header" style="margin-top: 56px;">
                    <span class="dept-section-kicker">INFRASTRUCTURE HIGHLIGHTS</span>
                    <h2>Department Facilities</h2>
                    <p>Modern campus-wide connectivity, state-of-the-art computing laboratories, and high-tech academic amenities powering student innovation.</p>
                </div>

                <div class="dept-facilities-grid">
                    <div class="dept-facility-item">
                        <div class="dept-facility-icon"><i class="fas fa-wifi"></i></div>
                        <div class="dept-facility-info">
                            <h4>Wi-Fi enabled Department</h4>
                            <p>High-speed wireless connectivity coverage across all departmental classrooms, laboratories, and study areas.</p>
                        </div>
                    </div>
                    <div class="dept-facility-item">
                        <div class="dept-facility-icon"><i class="fas fa-network-wired"></i></div>
                        <div class="dept-facility-info">
                            <h4>Campus Wide Fiber Optic Cable Network</h4>
                            <p>High-bandwidth optical fiber backbone connecting IT department infrastructure with the central campus network.</p>
                        </div>
                    </div>
                    <div class="dept-facility-item">
                        <div class="dept-facility-icon"><i class="fas fa-desktop"></i></div>
                        <div class="dept-facility-info">
                            <h4>System Lab</h4>
                            <p>Configured with high-performance desktop systems for system software, kernel engineering, and foundational computing.</p>
                        </div>
                    </div>
                    <div class="dept-facility-item">
                        <div class="dept-facility-icon"><i class="fas fa-project-diagram"></i></div>
                        <div class="dept-facility-info">
                            <h4>Network Lab</h4>
                            <p>Enterprise switches, routers, and network packet simulation testbeds for practical data communications study.</p>
                        </div>
                    </div>
                    <div class="dept-facility-item">
                        <div class="dept-facility-icon"><i class="fab fa-android"></i></div>
                        <div class="dept-facility-info">
                            <h4>Android Lab</h4>
                            <p>Dedicated mobile application development environment with modern Android SDKs, emulators, and test devices.</p>
                        </div>
                    </div>
                    <div class="dept-facility-item">
                        <div class="dept-facility-icon"><i class="fas fa-laptop-code"></i></div>
                        <div class="dept-facility-info">
                            <h4>Advance Project Lab</h4>
                            <p>Specialized workspace for final-year engineering capstone initiatives, innovative prototyping, and research projects.</p>
                        </div>
                    </div>
                    <div class="dept-facility-item">
                        <div class="dept-facility-icon"><i class="fas fa-code"></i></div>
                        <div class="dept-facility-info">
                            <h4>Appl. Development Lab</h4>
                            <p>Full-stack software engineering suites, modern frameworks, and cross-platform application development tools.</p>
                        </div>
                    </div>
                    <div class="dept-facility-item">
                        <div class="dept-facility-icon"><i class="fas fa-database"></i></div>
                        <div class="dept-facility-info">
                            <h4>DBMS Lab</h4>
                            <p>Enterprise database engines including Oracle, MySQL, and PostgreSQL for query optimization and relational schema design.</p>
                        </div>
                    </div>
                    <div class="dept-facility-item">
                        <div class="dept-facility-icon"><i class="fas fa-microchip"></i></div>
                        <div class="dept-facility-info">
                            <h4>DLD Lab</h4>
                            <p>Digital electronics breadboards, IC testers, logic gates trainer kits, and combinational circuit experiment boards.</p>
                        </div>
                    </div>
                    <div class="dept-facility-item">
                        <div class="dept-facility-icon"><i class="fas fa-terminal"></i></div>
                        <div class="dept-facility-info">
                            <h4>Operating System Lab</h4>
                            <p>Multi-platform Unix/Linux testbeds for process management, thread synchronization, and shell scripting practice.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Tab: Publications (Dynamic from Admin Panel) -->
            <?php include __DIR__ . '/../includes/publications-tab.php'; ?>

            <!-- Tab 7: Advisory Board (Dynamic from Admin Panel) -->
            <?php include __DIR__ . '/../includes/advisory-board-tab.php'; ?>

            <!-- Tab 8: Newsletters (Dynamic from Admin Panel) -->
            <?php include __DIR__ . '/../includes/newsletters-tab.php'; ?>

        </div>
    </main>

</div>

<?php
// Include Footer
include_once __DIR__ . '/../../includes/footer.php';
?>

