    <!-- Footer -->
    <footer id="contact" class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col about-col">
                    <a href="<?= ($root_path ?? '') ?>" class="footer-logo-container">
                        <div class="footer-logo-bg">
                            <img src="<?= $root_path ?? '' ?>logos/logo.png" alt="GEC Modasa Logo" class="footer-logo" width="48" height="48" loading="lazy" decoding="async">
                        </div>
                        <div class="footer-brand-text">
                            <span class="footer-logo-text">GEC Modasa</span>
                            <span class="footer-logo-sub">Government of Gujarat · Est. 1984</span>
                        </div>
                    </a>
                    <p class="footer-about-desc">
                        Government Engineering College, Modasa aims to impart quality technical education and foster holistic development of students to meet global engineering challenges.
                    </p>
                    <div class="footer-socials" aria-label="Official Social Links">
                        <span class="footer-social-badge" title="Facebook (Official page link coming soon)">
                            <img src="<?= $root_path ?? '' ?>logos/social/facebook.svg" alt="Facebook" width="36" height="36" loading="lazy" decoding="async">
                        </span>
                        <span class="footer-social-badge" title="Twitter / X (Official page link coming soon)">
                            <img src="<?= $root_path ?? '' ?>logos/social/twitter.svg" alt="Twitter" width="36" height="36" loading="lazy" decoding="async">
                        </span>
                        <span class="footer-social-badge" title="Instagram (Official page link coming soon)">
                            <img src="<?= $root_path ?? '' ?>logos/social/instagram.svg" alt="Instagram" width="36" height="36" loading="lazy" decoding="async">
                        </span>
                        <span class="footer-social-badge" title="LinkedIn (Official page link coming soon)">
                            <img src="<?= $root_path ?? '' ?>logos/social/linkedin.svg" alt="LinkedIn" width="36" height="36" loading="lazy" decoding="async">
                        </span>
                        <span class="footer-social-badge" title="YouTube (Official page link coming soon)">
                            <img src="<?= $root_path ?? '' ?>logos/social/youtube.svg" alt="YouTube" width="36" height="36" loading="lazy" decoding="async">
                        </span>
                    </div>
                </div>

                <div class="footer-col links-col">
                    <h3>Institute</h3>
                    <ul>
                        <li><a href="<?= ($root_path ?? '') ?>about/overview">About GECM</a></li>
                        <li><a href="<?= ($root_path ?? '') ?>administration/principal">Principal Profile</a></li>
                        <li><a href="<?= ($root_path ?? '') ?>administration/council-of-heads">Council of Heads</a></li>
                        <li><a href="<?= ($root_path ?? '') ?>about/facilities">Facilities</a></li>
                        <li><a href="<?= ($root_path ?? '') ?>contact">Contact Us</a></li>
                    </ul>
                </div>

                <div class="footer-col links-col">
                    <h3>Academics &amp; Portal</h3>
                    <ul>
                        <li><a href="<?= ($root_path ?? '') ?>academics/admission">Admissions</a></li>
                        <li><a href="<?= ($root_path ?? '') ?>academics/courses">Courses &amp; Intake</a></li>
                        <li><a href="<?= ($root_path ?? '') ?>about/mandatory-disclosure">Mandatory Disclosures</a></li>
                        <li><a href="<?= ($root_path ?? '') ?>administration/committees?c=anti-ragging">Anti-Ragging Committee</a></li>
                        <li><a href="<?= $root_path ?? '' ?>developers/">Developers Team</a></li>
                    </ul>
                </div>

                <div class="footer-col contact-col">
                    <h3>Campus &amp; Location</h3>
                    <ul class="contact-list">
                        <li>
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            <span>Shamlaji Road, Modasa, Dist. Aravalli, Gujarat - 383315</span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt" aria-hidden="true"></i>
                            <a href="tel:+912774242631">+91 2774 242631</a>
                        </li>
                        <li>
                            <i class="fas fa-envelope" aria-hidden="true"></i>
                            <a href="mailto:gec-modasa-dte@gujarat.gov.in">gec-modasa-dte@gujarat.gov.in</a>
                        </li>
                    </ul>
                    <div class="footer-map-card">
                        <div class="map-container map-facade"
                             data-map-src="https://maps.google.com/maps?q=Government+Engineering+College+Modasa,+Shamlaji+Road,+Modasa,+Gujarat+383315&amp;t=&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
                             data-map-title="Government Engineering College Modasa Map">
                            <div class="map-facade-body">
                                <span class="map-facade-pin"><i class="fas fa-map-marked-alt" aria-hidden="true"></i> GEC Modasa Campus</span>
                                <span class="map-facade-coords">Shamlaji Road, Aravalli 383315</span>
                                <button type="button" class="map-load-btn">
                                    <i class="fas fa-location-arrow" aria-hidden="true"></i> Load Interactive Map
                                </button>
                            </div>
                        </div>
                        <a href="https://maps.google.com/?q=Government+Engineering+College+Modasa,+Shamlaji+Road,+Modasa,+Gujarat+383315"
                           target="_blank" rel="noopener noreferrer" class="footer-map-link">
                            <span>View Campus on Google Maps</span>
                            <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
<?php
$footerVisitorStats = function_exists('getSiteVisitorSummary') ? getSiteVisitorSummary() : ['total_unique_visitors' => 0];
$totalUniqueVisitors = (int)($footerVisitorStats['total_unique_visitors'] ?? 0);
?>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Government Engineering College, Modasa. All Rights Reserved.</p>
                <div class="footer-visitor-stat" title="Total unique devices visited">
                    <span class="visitor-stat-label">Unique Visitors</span>
                    <span class="visitor-stat-value"><?php echo number_format($totalUniqueVisitors); ?></span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Floating Button -->
    <button type="button" id="backToTopBtn" class="back-to-top-btn" aria-label="Back to Top" title="Back to Top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Scripts -->
    <script defer src="<?= $root_path ?? '' ?>js/global.js?v=<?= file_exists(__DIR__ . '/../js/global.js') ? filemtime(__DIR__ . '/../js/global.js') : time() ?>"></script>
<?php if (isset($extra_js)): ?>
    <?php if (is_array($extra_js)): ?>
        <?php foreach ($extra_js as $js_file): ?>
    <script defer src="<?= ($root_path ?? '') . htmlspecialchars($js_file); ?>?v=<?= file_exists(__DIR__ . '/../' . $js_file) ? filemtime(__DIR__ . '/../' . $js_file) : time() ?>"></script>
        <?php endforeach; ?>
    <?php else: ?>
    <script defer src="<?= ($root_path ?? '') . htmlspecialchars($extra_js); ?>?v=<?= file_exists(__DIR__ . '/../' . $extra_js) ? filemtime(__DIR__ . '/../' . $extra_js) : time() ?>"></script>
    <?php endif; ?>
<?php endif; ?>
    <script>
    window.addEventListener('load', function () {
        var endpoint = <?= json_encode(($root_path ?? '') . 'api/track_visit.php', JSON_UNESCAPED_SLASHES) ?>;
        var payload = JSON.stringify({
            path: window.location.pathname + window.location.search,
            title: <?= json_encode((string)($page_title ?? 'GEC Modasa'), JSON_UNESCAPED_UNICODE) ?>
        });
        if (navigator.sendBeacon) {
            navigator.sendBeacon(endpoint, new Blob([payload], { type: 'application/json' }));
        } else if (window.fetch) {
            fetch(endpoint, { method: 'POST', body: payload, headers: { 'Content-Type': 'application/json' }, keepalive: true }).catch(function () {});
        }
    });
    </script>
</body>

</html>
