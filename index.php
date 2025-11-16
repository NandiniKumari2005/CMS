<?php
require_once __DIR__ . '/config.php';

$conn = get_db_connection();

$courses = [];
if ($result = $conn->query('SELECT c.name, c.duration, c.eligibility, d.name AS department_name FROM courses c LEFT JOIN departments d ON c.dept_id = d.id ORDER BY c.name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    $result->free();
}

$notices = [];
if ($result = $conn->query('SELECT title, category, publish_date, body FROM notices ORDER BY publish_date DESC, id DESC LIMIT 3')) {
    while ($row = $result->fetch_assoc()) {
        $notices[] = $row;
    }
    $result->free();
}

$pageTitle = 'Home';
$activePage = 'home';
include __DIR__ . '/partials/public_header.php';
?>
<section class="hero-section fade-in-up" id="home">
    <div class="hero-inner">
        <h1 class="hero-heading mb-3">University of Technology (UIT), Kolkata</h1>
        <p class="hero-subtitle">Located in the heart of Salt Lake Sector 2, UIT Kolkata is a modern technical institute focused on rigorous academics, hands-on learning, and industry-ready graduates. A compact and vibrant campus, experienced faculty, and strong industry connect make UIT a preferred destination for engineering aspirants in Kolkata.</p>
        <div class="d-flex justify-content-center flex-wrap hero-cta">
            <a href="student/login.php" class="btn hero-btn hero-btn-student">Student Portal</a>
            <a href="faculty/login.php" class="btn hero-btn hero-btn-faculty">Faculty Portal</a>
            <a href="admin/login.php" class="btn hero-btn hero-btn-admin">Admin Login</a>
        </div>
    </div>
    <a href="#contact" class="hero-scroll-indicator">
        <span>Scroll to explore</span>
        <i class="bi bi-chevron-double-down"></i>
    </a>
    </section>
<section class="quick-contact-section" id="contact">
    <div class="row g-4 align-items-start">
        <div class="col-12 col-md-6">
            <h2 class="section-heading quick-contact-heading mb-3">Quick Contact</h2>
            <p class="body-text mb-4">For admissions, records, and urgent assistance, please reach out to the UIT Administration Office during working hours.</p>
            <div class="quick-contact-item">
                <span class="icon-pill quick-contact-icon-phone"><i class="fas fa-phone"></i></span>
                <span class="fw-semibold">+91 98312 45098</span>
            </div>
            <div class="quick-contact-item">
                <span class="icon-pill quick-contact-icon-email"><i class="fas fa-envelope"></i></span>
                <span>contact@uitkol.in</span>
            </div>
            <div class="quick-contact-item">
                <span class="icon-pill quick-contact-icon-hours"><i class="fas fa-clock"></i></span>
                <span>MonSat, 10:00 AM  5:00 PM</span>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="quick-contact-address-box small">
                <h3 class="h6 fw-semibold mb-2 quick-contact-address-heading"><i class="fas fa-map-marker-alt me-2"></i>Campus &amp; Administration Office</h3>
                <p class="mb-1"><strong>University of Technology (UIT)</strong></p>
                <p class="mb-1">Plot No. 122, Ring Road, Sector 2, Salt Lake, Kolkata  700091</p>
                <p class="mb-2">Located in the education hub of Salt Lake, the campus is well connected by public transport and key city routes, with convenient access from major parts of Kolkata.</p>
                <p class="mb-0 text-muted small">For official communication and document submission, please visit the Administration Office during working hours.</p>
            </div>
        </div>
    </div>
</section>
<section class="about-section" id="about">
    <div class="about-inner">
        <h2 class="about-heading">About University of Technology</h2>
        <div class="about-heading-underline"></div>
        <p class="about-lead">Established in 2008, the University of Technology (UIT) has emerged as a dedicated institution for technical education in Kolkata. Located in the vibrant education hub of Salt Lake Sector 2, the campus brings together academic blocks, laboratories, seminar halls, and project spaces in a compact yet thoughtfully planned environment. UIT is committed to nurturing future engineers and technology professionals through a blend of rigorous academics, structured mentoring, and a campus culture that balances discipline with energetic student life.</p>
        <p class="about-body">The campus is equipped with specialised laboratories for Computer Science, Electronics and Communication, and allied disciplines, each designed to support hands-on learning with modern hardware, development tools, and simulation environments. A centrally managed computing facility, smart classrooms with audio-visual aids, and a modern auditorium create the right platform for lectures, workshops, and conferences. The central library houses more than 50,000 books, journals, and digital resources, while WiFi connectivity across academic zones, hostel accommodation, cafeteria services, sports facilities, and a health centre ensure that students have access to the essential academic and support infrastructure they need.</p>
        <p class="about-body">UITs academic strength lies in its team of over 100 faculty members, many with advanced qualifications and industry exposure. Classroom teaching is complemented by tutorials, project-based assignments, laboratory work, and regular assessments that encourage students to apply concepts to real-world problems. The curriculum is periodically reviewed in consultation with industry experts so that programmes remain aligned with current technologies, tools, and hiring expectations. Strong linkages with organisations across IT services, product engineering, analytics, and consulting open up internship and placement opportunities for students in their final years.</p>
        <p class="about-body mb-0">Beyond formal coursework, UIT actively promotes research, innovation, and holistic development. Students participate in technical competitions, hackathons, and national-level symposiums, often showcasing projects developed through the institutes Innovation Cell and departmental clubs. Co-curricular and extra-curricular activities in coding, robotics, cultural events, sports, and social outreach (including NSS initiatives) help learners build confidence, teamwork, and leadership skills, preparing them to contribute meaningfully in their professional careers and to society at large.</p>
        <div class="about-stats-bar">
            <div class="about-stats-grid">
                <div class="about-stat">
                    <div class="about-stat-icon"><i class="fas fa-users"></i></div>
                    <div class="about-stat-number">2000+</div>
                    <div class="about-stat-label">Students Enrolled</div>
                </div>
                <div class="about-stat">
                    <div class="about-stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div class="about-stat-number">100+</div>
                    <div class="about-stat-label">Expert Faculty</div>
                </div>
                <div class="about-stat">
                    <div class="about-stat-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="about-stat-number">15+</div>
                    <div class="about-stat-label">Years of Excellence</div>
                </div>
                <div class="about-stat">
                    <div class="about-stat-icon"><i class="fas fa-briefcase"></i></div>
                    <div class="about-stat-number">95%</div>
                    <div class="about-stat-label">Placement Rate</div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="programmes-section mb-4" id="courses">
    <div class="text-center mb-4">
        <h2 class="section-heading mb-3">Programmes Offered</h2>
        <p class="body-text text-muted mx-auto mb-0">UIT offers undergraduate and postgraduate programmes that balance strong theoretical foundations with industry-relevant skills, enabling students to pursue careers in technology, research, and higher studies.</p>
    </div>
    <?php if ($courses): ?>
        <div class="row g-4 justify-content-center">
            <?php foreach ($courses as $course): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="programme-card h-100">
                        <div class="card-body">
                            <h3 class="programme-card-title"><?php echo htmlspecialchars($course['name']); ?></h3>
                            <div class="programme-meta-row">
                                <?php if (!empty($course['department_name'])): ?>
                                    <span class="text-secondary me-1"><?php echo htmlspecialchars($course['department_name']); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($course['duration'])): ?>
                                    <span class="programme-duration-badge"><?php echo htmlspecialchars($course['duration']); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($course['eligibility'])): ?>
                                <p class="programme-eligibility mb-1"><strong>Eligibility:</strong> <?php echo htmlspecialchars($course['eligibility']); ?></p>
                            <?php endif; ?>
                            <a href="#contact" class="btn btn-sm programme-learn-more mt-2">Learn More</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-muted small mb-0">Course information will be updated shortly. For details, please contact the UIT Administration Office.</p>
    <?php endif; ?>
        </section>
<section class="mb-4" id="notices">
    <div class="text-center mb-4">
        <h2 class="section-heading mb-1">Latest Updates</h2>
        <p class="small-text text-muted mb-0 updates-subtitle">Recent announcements from the UIT Administration Office.</p>
    </div>
    <?php if ($notices): ?>
        <div class="row g-4 mb-4">
            <?php foreach ($notices as $notice): ?>
                <div class="col-md-4">
                    <div class="notice-card h-100">
                        <div class="card-body small d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="notice-date-badge"><?php echo htmlspecialchars($notice['publish_date']); ?></span>
                                <?php if (!empty($notice['category'])): ?>
                                    <span class="notice-category-tag ms-2"><?php echo htmlspecialchars($notice['category']); ?></span>
                                <?php endif; ?>
                            </div>
                            <h3 class="fw-semibold mb-1" style="font-size: 1rem;">
                                <?php echo htmlspecialchars($notice['title']); ?>
                            </h3>
                            <div class="text-muted mb-0 flex-grow-1"><?php echo nl2br(htmlspecialchars($notice['body'])); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center">
            <a href="#notices" class="btn programme-learn-more">View All Notices</a>
        </div>
    <?php else: ?>
        <p class="text-muted small mb-0 text-center">Notices will be published here. For urgent information, please contact the UIT Administration Office.</p>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/partials/public_footer.php'; ?>
