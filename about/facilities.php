<?php
$page_title = "Campus Facilities | Government Engineering College, Modasa";
$active_page = "facilities";
$root_path = "../";
$extra_css = "css/facilities.css";

require_once __DIR__ . '/../includes/header.php';
?>

<div class="fac-page" id="mainContent" data-active-tab="sports-gymkhana">

    <!-- Sticky Sub-Navigation Bar (Matching Department Navigation) -->
    <nav class="dept-subnav-bar fac-subnav-bar" id="deptSubNav" data-root="<?= $root_path ?>" aria-label="Facilities Navigation">
        <div class="fac-container">
            <div class="dept-subnav-wrap">
                <ul class="dept-subnav-list" role="tablist">
                    <li class="dept-subnav-item dept-subnav-dropdown active">
                        <button type="button" class="dept-subnav-link dept-dropdown-toggle active" data-tab="sports-gymkhana" role="tab" aria-selected="true" aria-haspopup="true" aria-expanded="false" aria-controls="tab-sports-gymkhana">
                            <span>Sports &amp; Gymkhana</span>
                            <i class="fas fa-chevron-down dept-subnav-arrow" aria-hidden="true"></i>
                        </button>
                        <div class="dept-subnav-menu" role="menu" aria-label="Sports and Gymkhana Sections">
                            <a href="#sports-gymkhana" class="dept-subnav-menu-link active" data-tab="sports-gymkhana" role="menuitem">About</a>
                            <a href="#gymkhana-cultural" class="dept-subnav-menu-link" data-tab="gymkhana-cultural" role="menuitem">Cultural Activities</a>
                            <a href="#gymkhana-sports" class="dept-subnav-menu-link" data-tab="gymkhana-sports" role="menuitem">Sport Facilities</a>
                            <a href="#gymkhana-ncc" class="dept-subnav-menu-link" data-tab="gymkhana-ncc" role="menuitem">NCC</a>
                            <a href="#gymkhana-nss" class="dept-subnav-menu-link" data-tab="gymkhana-nss" role="menuitem">NSS</a>
                        </div>
                    </li>
                    <li class="dept-subnav-item">
                        <a href="<?= $root_path ?>student-corner/student-section" class="dept-subnav-link">Student Section</a>
                    </li>
                    <li class="dept-subnav-item">
                        <a href="<?= $root_path ?>academics/central-library" class="dept-subnav-link">Library</a>
                    </li>
                    <li class="dept-subnav-item">
                        <a href="<?= $root_path ?>administration/hostel-mess" class="dept-subnav-link">Hostel &amp; Mess Facility</a>
                    </li>
                    <li class="dept-subnav-item">
                        <button type="button" class="dept-subnav-link" data-tab="seminar-room" role="tab" aria-selected="false" aria-controls="tab-seminar-room">Seminar Room</button>
                    </li>
                    <li class="dept-subnav-item">
                        <button type="button" class="dept-subnav-link" data-tab="computer-internet" role="tab" aria-selected="false" aria-controls="tab-computer-internet">Computer &amp; Internet Facility</button>
                    </li>
                    <li class="dept-subnav-item">
                        <button type="button" class="dept-subnav-link" data-tab="cctv-surveillance" role="tab" aria-selected="false" aria-controls="tab-cctv-surveillance">CCTV Surveillance System</button>
                    </li>
                    <li class="dept-subnav-item">
                        <button type="button" class="dept-subnav-link" data-tab="video-conferencing" role="tab" aria-selected="false" aria-controls="tab-video-conferencing">Video Conferencing System</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Tab Panels Container -->
    <main class="fac-main-content dept-main-content">
        <div class="fac-container">

            <!-- Tab 1: Sports & Gymkhana (About) -->
            <section class="fac-tab-pane active" id="tab-sports-gymkhana" role="tabpanel">
                <header class="fac-hero">
                    <span class="fac-kicker">CAMPUS INFRASTRUCTURE</span>
                    <h1 class="fac-heading">Campus Facilities</h1>
                    <p class="fac-lead">
                        Essential academic, residential, athletic, computing, and campus-wide support infrastructure at Government Engineering College, Modasa.
                    </p>
                </header>

                <!-- Gymkhana Photo (Full Width Top) & About Info (Below) -->
                <div class="fac-banner-slot">
                    <?php if (file_exists(__DIR__ . '/../images/gymkhana_building.jpg')): ?>
                    <img src="<?= $root_path ?>images/gymkhana_building.jpg"
                         alt="Gymkhana Building at Government Engineering College, Modasa"
                         class="fac-banner-img fac-lightbox-trigger"
                         tabindex="0"
                         role="button"
                         aria-label="View full image: Gymkhana Building"
                         data-lightbox-title="Gymkhana Building"
                         data-lightbox-desc="The Gymkhana building houses the student canteen, table tennis room, tennis court, and recreation facilities.">
                    <?php else: ?>
                    <div class="fac-banner-placeholder" aria-label="Reserved space for Gymkhana building photo">
                        <i class="fas fa-image" aria-hidden="true"></i>
                        <span>Gymkhana Building Photo</span>
                        <small>Image space reserved (images/gymkhana_building.jpg)</small>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="fac-story-card">
                    <p>
                        The College has been excelling in sports for over decades. Every year the College holds <strong>Sports Carnival</strong>, <strong>Inter-class matches</strong>, and <strong>Sports Day</strong>. For proper training and grooming of players, the College provides coaching facilities across different games. The College campus has a large open ground for outdoor sports activities with teams for Cricket, Football, Hockey, Basketball, Badminton, Table Tennis, Kabaddi, Kho-Kho, and more.
                    </p>
                    <p>
                        The Gymkhana building houses the student canteen, table tennis room, tennis court, and recreation facilities.
                    </p>
                    <div class="fac-vp-badge">
                        <i class="fas fa-user-tie" aria-hidden="true"></i>
                        <span><strong>Vice President:</strong> Prof. (Dr.) U. V. Shah (Head of Mechanical Dept.)</span>
                    </div>
                </div>

                <div class="fac-table-card">
                    <div class="fac-table-header">
                        <h2 class="fac-table-title">Gymkhana &amp; Extra Curriculum Activities Team</h2>
                    </div>
                    <div class="fac-table-wrap">
                        <table class="fac-table">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Name of Staff</th>
                                    <th>Email ID</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fac-sr-cell">1</td>
                                    <td class="fac-name-cell">Dr. U. V. Shah (Vice-President) (M)</td>
                                    <td><a href="mailto:utpalvshah@gmail.com" class="fac-email-link">utpalvshah@gmail.com</a></td>
                                </tr>
                                <tr>
                                    <td class="fac-sr-cell">2</td>
                                    <td class="fac-name-cell">Prof. P. V. Patel (EC)</td>
                                    <td><a href="mailto:pvp.fetr@gmail.com" class="fac-email-link">pvp.fetr@gmail.com</a></td>
                                </tr>
                                <tr>
                                    <td class="fac-sr-cell">3</td>
                                    <td class="fac-name-cell">Prof. T. A. Chaudhari (EE)</td>
                                    <td><a href="mailto:tejalchaudhari1986@gmail.com" class="fac-email-link">tejalchaudhari1986@gmail.com</a></td>
                                </tr>
                                <tr>
                                    <td class="fac-sr-cell">4</td>
                                    <td class="fac-name-cell">Prof. J. R. Bhavsar (ME)</td>
                                    <td><a href="mailto:bhavsarjacky@gmail.com" class="fac-email-link">bhavsarjacky@gmail.com</a></td>
                                </tr>
                                <tr>
                                    <td class="fac-sr-cell">5</td>
                                    <td class="fac-name-cell">Prof. A. J. Patel (AM)</td>
                                    <td><a href="mailto:er.ankitpatel@gmail.com" class="fac-email-link">er.ankitpatel@gmail.com</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="fac-action-row">
                    <a href="<?= $root_path ?>activities/gymkhana-activities" class="fac-action-link">
                        <span>Explore Gymkhana Activities</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </section>

            <!-- Tab 1b: Cultural Activities -->
            <section class="fac-tab-pane" id="tab-gymkhana-cultural" role="tabpanel" hidden>
                <div class="fac-section-header">
                    <span class="fac-section-kicker">GYMKHANA WING</span>
                    <h2 class="fac-section-title">Cultural Activities</h2>
                    <p class="fac-section-desc">
                        Cultural activities are performed every year, reflecting our rich cultural heritage and encouraging student participation in performing and fine arts.
                    </p>
                </div>

                <div class="fac-grid fac-grid-two">
                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-music" aria-hidden="true"></i></div>
                            <span class="fac-badge">Annual</span>
                        </div>
                        <h3 class="fac-title">Annual Cultural Celebrations</h3>
                        <p class="fac-desc">
                            Cultural programmes, music, dance, drama, and traditional showcases organized annually for students across all departments.
                        </p>
                    </article>

                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-award" aria-hidden="true"></i></div>
                            <span class="fac-badge">Heritage</span>
                        </div>
                        <h3 class="fac-title">Student Talent &amp; Heritage</h3>
                        <p class="fac-desc">
                            Provides a campus platform for literary, visual, and stage arts while fostering creativity and teamwork outside the classroom.
                        </p>
                    </article>
                </div>

                <div class="fac-action-row">
                    <a href="<?= $root_path ?>activities/gymkhana-activities" class="fac-action-link">
                        <span>Explore Gymkhana Activities</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </section>

            <!-- Tab 1c: Sport Facilities -->
            <section class="fac-tab-pane" id="tab-gymkhana-sports" role="tabpanel" hidden>
                <div class="fac-section-header">
                    <span class="fac-section-kicker">GYMKHANA WING</span>
                    <h2 class="fac-section-title">Sport Facilities</h2>
                    <p class="fac-section-desc">
                        At G.E.C. Modasa, sports are an active campus lifestyle encouraging fitness, yoga, teamwork, and regular participation across competitions.
                    </p>
                </div>

                <div class="fac-story-card fac-sports-intro">
                    <p>
                        The best part of sports is the opportunity to play. At Government Engineering College, Modasa, sports develop speed, strength, skill, satisfaction, team spirit, and camaraderie. Both students and faculty are encouraged to include sports and yoga as part of their daily routine alongside regular participation in various competitions.
                    </p>
                    <p>
                        Surrounded by lush green open spaces and a calm natural environment, the campus offers large grounds thoughtfully positioned within just a couple of minutes' walking distance from the academic blocks.
                    </p>
                </div>

                <!-- Featured Ground: Cricket Ground -->
                <article class="fac-sport-featured">
                    <div class="fac-sport-media">
                        <?php if (file_exists(__DIR__ . '/../images/sports_cricket.jpg')): ?>
                        <img src="<?= $root_path ?>images/sports_cricket.jpg"
                             alt="Cricket Ground with AstroTurf Wicket at GEC Modasa"
                             class="fac-lightbox-trigger"
                             tabindex="0"
                             role="button"
                             aria-label="View full image: Cricket Ground (AstroTurf Wicket)"
                             data-lightbox-title="Cricket Ground (AstroTurf Wicket)"
                             data-lightbox-desc="Full-size cricket ground featuring an AstroTurf wicket, uniform leveling, and high-mast lighting facilities."
                             loading="lazy">
                        <?php else: ?>
                        <div class="fac-sport-placeholder" aria-label="Reserved space for Cricket Ground photo">
                            <i class="fas fa-image" aria-hidden="true"></i>
                            <span>Cricket Ground Photo</span>
                            <small>images/sports_cricket.jpg</small>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="fac-sport-body">
                        <span class="fac-badge">Featured Ground</span>
                        <h3 class="fac-sport-title">Cricket Ground (AstroTurf Wicket)</h3>
                        <p class="fac-desc">
                            Full-size cricket ground featuring an AstroTurf wicket, uniform leveling, and high-mast lighting facilities. Situated away from classrooms so matches never interfere with academics, yet remains within easy walking distance on campus.
                        </p>
                    </div>
                </article>

                <?php
                $sportsFacilities = [
                    [
                        'image' => 'images/sports_badminton.jpg',
                        'badge' => 'Indoor Court',
                        'title' => 'Indoor Badminton Court',
                        'desc'  => 'Full-size badminton court inside the Gymkhana building with open space for free player movement, accessible during college hours with lighting facilities.'
                    ],
                    [
                        'image' => 'images/sports_volleyball.jpg',
                        'badge' => 'Outdoor Court',
                        'title' => 'Volleyball Ground',
                        'desc'  => 'Full-size volleyball ground equipped with a proper high net cordon, high-mast lighting, and dedicated watering facilities for regular court upkeep.'
                    ],
                    [
                        'image' => 'images/sports_athletics.jpg',
                        'badge' => 'Tracks & Grounds',
                        'title' => 'Athletic Tracks &amp; Girls\' Grounds',
                        'desc'  => 'Dedicated athletic tracks and a separate girls\' cricket ground, along with marked grounds for traditional games such as rassa khench (tug of war) and handball.'
                    ],
                    [
                        'image' => 'images/sports_kabaddi.jpg',
                        'badge' => 'Indoor &amp; Ground',
                        'title' => 'Indoor Games &amp; Kabaddi Ground',
                        'desc'  => 'Dedicated table tennis room, chess room, and carrom room in the college premises, paired with a leveled kabaddi ground with separate watering facilities.'
                    ]
                ];
                ?>

                <div class="fac-sports-grid">
                    <?php foreach ($sportsFacilities as $sport): ?>
                    <article class="fac-sport-card">
                        <div class="fac-sport-media">
                            <?php if (file_exists(__DIR__ . '/../' . $sport['image'])): ?>
                            <img src="<?= $root_path . htmlspecialchars($sport['image']) ?>"
                                 alt="<?= $sport['title'] ?>"
                                 class="fac-lightbox-trigger"
                                 tabindex="0"
                                 role="button"
                                 aria-label="View full image: <?= $sport['title'] ?>"
                                 data-lightbox-title="<?= $sport['title'] ?>"
                                 data-lightbox-desc="<?= htmlspecialchars($sport['desc']) ?>"
                                 loading="lazy">
                            <?php else: ?>
                            <div class="fac-sport-placeholder" aria-label="Reserved space for <?= $sport['title'] ?> photo">
                                <i class="fas fa-image" aria-hidden="true"></i>
                                <span><?= $sport['title'] ?></span>
                                <small><?= htmlspecialchars($sport['image']) ?></small>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="fac-sport-body">
                            <span class="fac-badge"><?= $sport['badge'] ?></span>
                            <h3 class="fac-sport-title"><?= $sport['title'] ?></h3>
                            <p class="fac-desc"><?= $sport['desc'] ?></p>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>

                <div class="fac-action-row">
                    <a href="<?= $root_path ?>activities/gymkhana-activities" class="fac-action-link">
                        <span>Explore Gymkhana Activities</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </section>

            <!-- Tab 1d: NCC -->
            <section class="fac-tab-pane" id="tab-gymkhana-ncc" role="tabpanel" hidden>
                <div class="fac-section-header">
                    <span class="fac-section-kicker">GYMKHANA WING</span>
                    <h2 class="fac-section-title">National Cadet Corps (NCC)</h2>
                    <p class="fac-section-desc">
                        The institute is in process to start NCC.
                    </p>
                </div>

                <div class="fac-grid fac-grid-single">
                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-flag" aria-hidden="true"></i></div>
                            <span class="fac-badge">In Process</span>
                        </div>
                        <h3 class="fac-title">NCC Unit Initiation</h3>
                        <p class="fac-desc">
                            Government Engineering College, Modasa is currently in the process of initiating the National Cadet Corps (NCC) wing to promote student discipline, leadership, and civic service.
                        </p>
                    </article>
                </div>
            </section>

            <!-- Tab 1e: NSS -->
            <section class="fac-tab-pane" id="tab-gymkhana-nss" role="tabpanel" hidden>
                <div class="fac-section-header">
                    <span class="fac-section-kicker">GYMKHANA WING</span>
                    <h2 class="fac-section-title">National Service Scheme (NSS)</h2>
                    <p class="fac-section-desc">
                        Student volunteering initiatives dedicated to social outreach, environmental awareness, and community service.
                    </p>
                </div>

                <div class="fac-grid">
                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-people-carry" aria-hidden="true"></i></div>
                            <span class="fac-badge">Outreach</span>
                        </div>
                        <h3 class="fac-title">Village Visit</h3>
                        <p class="fac-desc">
                            Organized village visits encouraging student interaction, rural awareness, and community support activities.
                        </p>
                    </article>

                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-seedling" aria-hidden="true"></i></div>
                            <span class="fac-badge">Environment</span>
                        </div>
                        <h3 class="fac-title">Environment Day Celebration</h3>
                        <p class="fac-desc">
                            Campus tree plantation drives and environmental conservation activities conducted for Environment Day.
                        </p>
                    </article>

                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-heartbeat" aria-hidden="true"></i></div>
                            <span class="fac-badge">Welfare</span>
                        </div>
                        <h3 class="fac-title">Blood Donation Camp</h3>
                        <p class="fac-desc">
                            Voluntary blood donation camps and student-led health awareness drives contributing to community welfare.
                        </p>
                    </article>
                </div>
            </section>

            <!-- Tab 2: Seminar Room -->
            <section class="fac-tab-pane" id="tab-seminar-room" role="tabpanel" hidden>
                <div class="fac-section-header">
                    <span class="fac-section-kicker">ACADEMIC EVENTS &amp; TALKS</span>
                    <h2 class="fac-section-title">Seminar Room</h2>
                    <p class="fac-section-desc">
                        Purpose-built seminar halls designed for expert technical lectures, project presentations, training workshops, and institutional gatherings.
                    </p>
                </div>

                <div class="fac-grid">
                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-chalkboard-teacher" aria-hidden="true"></i></div>
                            <span class="fac-badge">Presentation</span>
                        </div>
                        <h3 class="fac-title">Audio-Visual &amp; Projection Setup</h3>
                        <p class="fac-desc">
                            Equipped with high-clarity multimedia projectors, display screens, and public address audio systems for seamless academic delivery.
                        </p>
                    </article>

                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-users" aria-hidden="true"></i></div>
                            <span class="fac-badge">Acoustics</span>
                        </div>
                        <h3 class="fac-title">Tiered &amp; Comfortable Seating</h3>
                        <p class="fac-desc">
                            Well-ventilated, acoustically treated seating environments tailored for interactive seminars, conferences, and student orientations.
                        </p>
                    </article>

                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-briefcase" aria-hidden="true"></i></div>
                            <span class="fac-badge">Workshops</span>
                        </div>
                        <h3 class="fac-title">Placement Drives &amp; Symposiums</h3>
                        <p class="fac-desc">
                            Hosts campus recruitment pre-placement talks, faculty development programmes, alumni interactions, and technical symposium sessions.
                        </p>
                    </article>
                </div>
            </section>

            <!-- Tab 3: Computer & Internet Facility -->
            <section class="fac-tab-pane" id="tab-computer-internet" role="tabpanel" hidden>
                <div class="fac-section-header">
                    <span class="fac-section-kicker">DIGITAL INFRASTRUCTURE</span>
                    <h2 class="fac-section-title">Computer &amp; Internet Facility</h2>
                    <p class="fac-section-desc">
                        Campus-wide network backbone and computing laboratories providing students and faculty with reliable digital resources and internet connectivity.
                    </p>
                </div>

                <div class="fac-grid">
                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-network-wired" aria-hidden="true"></i></div>
                            <span class="fac-badge">Backbone</span>
                        </div>
                        <h3 class="fac-title">Campus-Wide Fiber Optic Network</h3>
                        <p class="fac-desc">
                            High-speed optical fiber connectivity interconnecting academic departments, administrative offices, central library, and laboratories.
                        </p>
                    </article>

                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-wifi" aria-hidden="true"></i></div>
                            <span class="fac-badge">Connectivity</span>
                        </div>
                        <h3 class="fac-title">Wi-Fi &amp; Internet Access</h3>
                        <p class="fac-desc">
                            Managed wireless and wired internet access across academic blocks enabling access to e-journals, NPTEL/MOOC portals, and research tools.
                        </p>
                    </article>

                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-desktop" aria-hidden="true"></i></div>
                            <span class="fac-badge">Computing</span>
                        </div>
                        <h3 class="fac-title">Departmental Computing Labs</h3>
                        <p class="fac-desc">
                            Modern workstations and licensed engineering software suites supporting CAD simulation, programming, data analysis, and project work.
                        </p>
                    </article>
                </div>
            </section>

            <!-- Tab 4: CCTV Surveillance System -->
            <section class="fac-tab-pane" id="tab-cctv-surveillance" role="tabpanel" hidden>
                <div class="fac-section-header">
                    <span class="fac-section-kicker">CAMPUS SAFETY &amp; SECURITY</span>
                    <h2 class="fac-section-title">CCTV Surveillance System</h2>
                    <p class="fac-section-desc">
                        Continuous electronic surveillance across academic, administrative, and residential zones to maintain a safe and secure campus environment.
                    </p>
                </div>

                <div class="fac-grid">
                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-video" aria-hidden="true"></i></div>
                            <span class="fac-badge">24x7</span>
                        </div>
                        <h3 class="fac-title">Continuous Campus Monitoring</h3>
                        <p class="fac-desc">
                            Round-the-clock camera coverage across entry gates, main corridors, parking zones, examination areas, and campus perimeters.
                        </p>
                    </article>

                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-shield-alt" aria-hidden="true"></i></div>
                            <span class="fac-badge">Security</span>
                        </div>
                        <h3 class="fac-title">Academic &amp; Hostel Zone Safety</h3>
                        <p class="fac-desc">
                            Strategic surveillance placement across departmental blocks, central library approaches, and residential hostel premises.
                        </p>
                    </article>

                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-hdd" aria-hidden="true"></i></div>
                            <span class="fac-badge">Archive</span>
                        </div>
                        <h3 class="fac-title">Centralized Recording &amp; Review</h3>
                        <p class="fac-desc">
                            Centralized network video storage and administrative monitoring supporting campus safety protocols and incident review.
                        </p>
                    </article>
                </div>
            </section>

            <!-- Tab 5: Video Conferencing System -->
            <section class="fac-tab-pane" id="tab-video-conferencing" role="tabpanel" hidden>
                <div class="fac-section-header">
                    <span class="fac-section-kicker">REMOTE COLLABORATION</span>
                    <h2 class="fac-section-title">Video Conferencing System</h2>
                    <p class="fac-section-desc">
                        Dedicated high-definition audio-video conferencing infrastructure enabling live remote lectures, official reviews, and academic collaboration.
                    </p>
                </div>

                <div class="fac-grid">
                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-broadcast-tower" aria-hidden="true"></i></div>
                            <span class="fac-badge">HD Audio/Video</span>
                        </div>
                        <h3 class="fac-title">Dedicated Conferencing Suite</h3>
                        <p class="fac-desc">
                            Equipped with high-definition wide-angle cameras, echo-cancelling microphones, and large-format display panels for clear virtual meetings.
                        </p>
                    </article>

                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-globe" aria-hidden="true"></i></div>
                            <span class="fac-badge">Webinars</span>
                        </div>
                        <h3 class="fac-title">Expert Webinars &amp; Online Sessions</h3>
                        <p class="fac-desc">
                            Supports interactive online guest lectures, industry expert talks, and live technical workshops connected with partner institutions.
                        </p>
                    </article>

                    <article class="fac-card">
                        <div class="fac-card-header">
                            <div class="fac-icon-box"><i class="fas fa-university" aria-hidden="true"></i></div>
                            <span class="fac-badge">Governance</span>
                        </div>
                        <h3 class="fac-title">University &amp; DTE Coordination</h3>
                        <p class="fac-desc">
                            Facilitates seamless virtual meetings with Gujarat Technological University (GTU), Directorate of Technical Education (DTE), and committees.
                        </p>
                    </article>
                </div>
            </section>

        </div>
    </main>

</div>

<!-- Full Image Lightbox Popup -->
<div class="fac-lightbox-backdrop" id="facLightboxModal" role="dialog" aria-modal="true" aria-labelledby="facLightboxTitle" hidden>
    <div class="fac-lightbox-dialog">
        <div class="fac-lightbox-header">
            <div class="fac-lightbox-heading">
                <span class="fac-lightbox-counter" id="facLightboxCounter"></span>
                <h3 class="fac-lightbox-title" id="facLightboxTitle"></h3>
            </div>
            <button type="button" class="fac-lightbox-close" id="facLightboxClose" aria-label="Close full image view">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div class="fac-lightbox-body">
            <div class="fac-lightbox-stage" id="facLightboxStage">
                <button type="button" class="fac-lightbox-nav prev" id="facLightboxPrev" aria-label="Previous image">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <img id="facLightboxImg" src="" alt="">
                <button type="button" class="fac-lightbox-nav next" id="facLightboxNext" aria-label="Next image">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
            <p class="fac-lightbox-desc" id="facLightboxDesc"></p>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const pageRoot = document.getElementById("mainContent");
    const subNav = document.getElementById("deptSubNav");
    const subNavList = document.querySelector(".fac-subnav-bar .dept-subnav-list");
    const tabButtons = document.querySelectorAll(".fac-subnav-bar .dept-subnav-link[data-tab]");
    const dropdownLinks = document.querySelectorAll(".dept-subnav-menu-link[data-tab]");
    const tabPanes = document.querySelectorAll(".fac-tab-pane");
    const gymkhanaTabs = new Set([
        "sports-gymkhana",
        "gymkhana-cultural",
        "gymkhana-sports",
        "gymkhana-ncc",
        "gymkhana-nss"
    ]);
    const validTabs = new Set([
        ...Array.from(tabButtons).map((btn) => btn.getAttribute("data-tab")),
        ...Array.from(dropdownLinks).map((link) => link.getAttribute("data-tab"))
    ]);

    function activateTab(tabId, shouldScroll) {
        if (!validTabs.has(tabId)) return;

        tabButtons.forEach((btn) => {
            const btnTab = btn.getAttribute("data-tab");
            const isMatch = btnTab === tabId || (btnTab === "sports-gymkhana" && gymkhanaTabs.has(tabId));
            btn.classList.toggle("active", isMatch);
            btn.setAttribute("aria-selected", isMatch ? "true" : "false");
            const li = btn.closest(".dept-subnav-item");
            if (li) li.classList.toggle("active", isMatch);
            if (isMatch && subNavList) {
                btn.scrollIntoView({ behavior: "smooth", inline: "center", block: "nearest" });
            }
        });

        dropdownLinks.forEach((link) => {
            link.classList.toggle("active", link.getAttribute("data-tab") === tabId);
        });

        const mobileNav = document.getElementById("mainNavLinks");
        if (mobileNav && mobileNav.getAttribute("data-mode") === "department") {
            mobileNav.querySelectorAll("[data-tab]").forEach((el) => {
                const elTab = el.getAttribute("data-tab");
                el.classList.toggle("active", elTab === tabId);
                el.classList.toggle("is-active", elTab === tabId);
            });
        }

        tabPanes.forEach((pane) => {
            const isMatch = pane.id === "tab-" + tabId;
            pane.classList.toggle("active", isMatch);
            pane.hidden = !isMatch;
        });

        if (pageRoot) {
            pageRoot.setAttribute("data-active-tab", tabId);
        }
        document.body.setAttribute("data-active-tab", tabId);

        if (history.replaceState) {
            history.replaceState(null, "", "#" + tabId);
        } else {
            window.location.hash = tabId;
        }

        if (shouldScroll) {
            const mainNav = document.querySelector(".hdr-nav");
            const navOffset = (mainNav ? mainNav.offsetHeight : 52) + (subNav ? subNav.offsetHeight : 48);
            const targetPane = document.getElementById("tab-" + tabId);
            if (targetPane) {
                const topPos = targetPane.getBoundingClientRect().top + window.pageYOffset - navOffset - 16;
                window.scrollTo({ top: Math.max(0, topPos), behavior: "smooth" });
            }
        }
    }

    window.activateTab = activateTab;

    const dropdownItems = Array.from(document.querySelectorAll(".fac-subnav-bar .dept-subnav-dropdown"));
    const dropdownPairs = dropdownItems.map((item) => ({
        item: item,
        btn: item.querySelector(".dept-dropdown-toggle"),
        menu: item.querySelector(".dept-subnav-menu")
    })).filter((p) => p.btn && p.menu);

    function positionMenu(pair) {
        const rect = pair.btn.getBoundingClientRect();
        pair.menu.style.top = Math.round(rect.bottom + 2) + "px";
        const menuWidth = pair.menu.offsetWidth || 230;
        let left = Math.round(rect.left);
        if (left + menuWidth > window.innerWidth - 12) {
            left = Math.max(12, window.innerWidth - menuWidth - 12);
        }
        pair.menu.style.left = Math.max(12, left) + "px";
    }

    function closeAllMenus() {
        dropdownPairs.forEach((pair) => {
            pair.item.classList.remove("is-open");
            pair.btn.setAttribute("aria-expanded", "false");
            pair.menu.classList.remove("is-open");
            if (pair.menu.parentElement !== pair.item) {
                pair.item.appendChild(pair.menu);
            }
        });
    }

    function openMenu(pair) {
        closeAllMenus();
        if (pair.menu.parentElement !== document.body) {
            document.body.appendChild(pair.menu);
        }
        pair.item.classList.add("is-open");
        pair.btn.setAttribute("aria-expanded", "true");
        pair.menu.classList.add("is-open");
        positionMenu(pair);
    }

    dropdownPairs.forEach((pair) => {
        pair.btn.addEventListener("click", (e) => {
            const isArrowClick = e.target.closest(".dept-subnav-arrow");
            const isOpen = pair.item.classList.contains("is-open");

            if (isArrowClick) {
                e.preventDefault();
                e.stopPropagation();
                if (isOpen) closeAllMenus();
                else openMenu(pair);
                return;
            }

            const tabId = pair.btn.getAttribute("data-tab");
            if (tabId) activateTab(tabId, false);
            if (isOpen) closeAllMenus();
            else openMenu(pair);
        });

        pair.item.addEventListener("mouseenter", () => {
            if (window.innerWidth > 992) openMenu(pair);
        });

        pair.item.addEventListener("mouseleave", (e) => {
            if (window.innerWidth > 992) {
                const toEl = e.relatedTarget;
                if (toEl && (toEl === pair.menu || toEl.closest(".dept-subnav-menu") === pair.menu)) {
                    return;
                }
                closeAllMenus();
            }
        });

        pair.menu.addEventListener("mouseleave", (e) => {
            if (window.innerWidth > 992) {
                const toEl = e.relatedTarget;
                if (toEl && (toEl === pair.btn || toEl.closest(".dept-subnav-dropdown") === pair.item)) {
                    return;
                }
                closeAllMenus();
            }
        });
    });

    dropdownLinks.forEach((link) => {
        link.addEventListener("click", (e) => {
            e.preventDefault();
            closeAllMenus();
            const tabId = link.getAttribute("data-tab");
            if (tabId) activateTab(tabId, false);
        });
    });

    tabButtons.forEach((btn) => {
        if (btn.classList.contains("dept-dropdown-toggle")) return;
        btn.addEventListener("click", () => {
            closeAllMenus();
            const tabId = btn.getAttribute("data-tab");
            activateTab(tabId, false);
        });
    });

    document.addEventListener("click", (e) => {
        if (!e.target.closest(".dept-subnav-dropdown") && !e.target.closest(".dept-subnav-menu")) {
            closeAllMenus();
        }
    });

    window.addEventListener("scroll", closeAllMenus, { passive: true });
    window.addEventListener("resize", closeAllMenus, { passive: true });

    const initialHash = (window.location.hash || "").replace(/^#/, "").trim();
    if (initialHash && validTabs.has(initialHash)) {
        activateTab(initialHash, false);
    } else {
        activateTab("sports-gymkhana", false);
    }

    // Full Image Lightbox Popup Controller
    const lightboxModal = document.getElementById("facLightboxModal");
    const lightboxClose = document.getElementById("facLightboxClose");
    const lightboxPrev = document.getElementById("facLightboxPrev");
    const lightboxNext = document.getElementById("facLightboxNext");
    const lightboxStage = document.getElementById("facLightboxStage");
    const lightboxImg = document.getElementById("facLightboxImg");
    const lightboxTitle = document.getElementById("facLightboxTitle");
    const lightboxDesc = document.getElementById("facLightboxDesc");
    const lightboxCounter = document.getElementById("facLightboxCounter");
    let lightboxItems = [];
    let lightboxIndex = 0;
    let lastLightboxTrigger = null;

    function renderLightboxImage(index) {
        if (!lightboxItems.length || !lightboxImg) return;
        lightboxIndex = (index + lightboxItems.length) % lightboxItems.length;
        const item = lightboxItems[lightboxIndex];
        const title = item.getAttribute("data-lightbox-title") || item.getAttribute("alt") || "Campus Facility";
        const desc = item.getAttribute("data-lightbox-desc") || "";

        lightboxImg.src = item.currentSrc || item.src;
        lightboxImg.alt = item.getAttribute("alt") || title;
        if (lightboxTitle) lightboxTitle.textContent = title;
        if (lightboxDesc) {
            lightboxDesc.textContent = desc;
            lightboxDesc.hidden = desc.trim() === "";
        }
        const multi = lightboxItems.length > 1;
        if (lightboxCounter) {
            lightboxCounter.textContent = multi ? ("Photo " + (lightboxIndex + 1) + " of " + lightboxItems.length) : "Full View";
        }
        if (lightboxPrev) lightboxPrev.hidden = !multi;
        if (lightboxNext) lightboxNext.hidden = !multi;
    }

    function openLightbox(triggerEl) {
        if (!lightboxModal || !triggerEl) return;
        const pane = triggerEl.closest(".fac-tab-pane") || document;
        lightboxItems = Array.from(pane.querySelectorAll(".fac-lightbox-trigger"));
        const idx = Math.max(0, lightboxItems.indexOf(triggerEl));
        lastLightboxTrigger = triggerEl;

        renderLightboxImage(idx);
        lightboxModal.hidden = false;
        document.body.classList.add("fac-modal-open");
        requestAnimationFrame(() => lightboxModal.classList.add("is-open"));
        if (lightboxClose) setTimeout(() => lightboxClose.focus(), 50);
    }

    function closeLightbox() {
        if (!lightboxModal || lightboxModal.hidden) return;
        lightboxModal.classList.remove("is-open");
        setTimeout(() => {
            if (!lightboxModal.classList.contains("is-open")) {
                lightboxModal.hidden = true;
            }
        }, 200);
        document.body.classList.remove("fac-modal-open");
        if (lastLightboxTrigger && typeof lastLightboxTrigger.focus === "function") {
            lastLightboxTrigger.focus();
        }
        lastLightboxTrigger = null;
    }

    document.querySelectorAll(".fac-lightbox-trigger").forEach((imgEl) => {
        imgEl.addEventListener("click", () => openLightbox(imgEl));
        imgEl.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                openLightbox(imgEl);
            }
        });
    });

    if (lightboxClose) lightboxClose.addEventListener("click", closeLightbox);
    if (lightboxPrev) lightboxPrev.addEventListener("click", () => renderLightboxImage(lightboxIndex - 1));
    if (lightboxNext) lightboxNext.addEventListener("click", () => renderLightboxImage(lightboxIndex + 1));

    if (lightboxModal) {
        lightboxModal.addEventListener("click", (e) => {
            if (e.target === lightboxModal) closeLightbox();
        });
    }

    if (lightboxStage) {
        let touchStartX = 0;
        let touchStartY = 0;
        lightboxStage.addEventListener("touchstart", (e) => {
            if (!e.changedTouches || !e.changedTouches.length) return;
            touchStartX = e.changedTouches[0].clientX;
            touchStartY = e.changedTouches[0].clientY;
        }, { passive: true });
        lightboxStage.addEventListener("touchend", (e) => {
            if (lightboxItems.length < 2 || !e.changedTouches || !e.changedTouches.length) return;
            const dx = e.changedTouches[0].clientX - touchStartX;
            const dy = e.changedTouches[0].clientY - touchStartY;
            if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
                if (dx < 0) renderLightboxImage(lightboxIndex + 1);
                else renderLightboxImage(lightboxIndex - 1);
            }
        }, { passive: true });
    }

    document.addEventListener("keydown", (e) => {
        if (!lightboxModal || lightboxModal.hidden) return;
        if (e.key === "Escape") {
            e.preventDefault();
            closeLightbox();
        } else if (lightboxItems.length > 1) {
            if (e.key === "ArrowLeft") {
                e.preventDefault();
                renderLightboxImage(lightboxIndex - 1);
            } else if (e.key === "ArrowRight") {
                e.preventDefault();
                renderLightboxImage(lightboxIndex + 1);
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
