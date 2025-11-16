<?php
require_once __DIR__ . '/auth.php';
require_student_login();

$conn = get_db_connection();

$courses = [];
if ($result = $conn->query('SELECT c.name, c.duration, c.eligibility, d.name AS department_name FROM courses c LEFT JOIN departments d ON c.dept_id = d.id ORDER BY c.name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    $result->free();
}

$departments = [];
if ($result = $conn->query('SELECT id, name, hod, contact_email FROM departments ORDER BY name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }
    $result->free();
}

$faculty = [];
if ($result = $conn->query('SELECT f.name, f.qualification, f.email, d.name AS department_name FROM faculty f LEFT JOIN departments d ON f.dept_id = d.id ORDER BY d.name ASC, f.name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $faculty[] = $row;
    }
    $result->free();
}

$pageTitle = 'Student Portal';
$activePage = 'student';
include __DIR__ . '/../partials/public_header.php';
?>
<section class="mb-4">
    <h1 class="h4 fw-semibold mb-2">Student Portal</h1>
    <p class="small mb-2">This page provides read-only access to course and faculty information. Record updates, applications, and official requests are handled through the UIT Administration Office.</p>
    <p class="small mb-0">For urgent assistance, please refer to the contact details on the Home page.</p>
</section>
<section class="mb-4" id="student-courses">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 mb-0">View Course Information</h2>
    </div>
    <?php if ($courses): ?>
        <div class="row g-3">
            <?php foreach ($courses as $course): ?>
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body small">
                            <h3 class="h6 fw-semibold mb-1"><?php echo htmlspecialchars($course['name']); ?></h3>
                            <p class="mb-1 text-secondary"><?php echo htmlspecialchars($course['department_name'] ?? ''); ?></p>
                            <p class="mb-1"><strong>Duration:</strong> <?php echo htmlspecialchars($course['duration']); ?></p>
                            <?php if (!empty($course['eligibility'])): ?>
                                <p class="mb-0"><strong>Eligibility:</strong> <?php echo htmlspecialchars($course['eligibility']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-muted small mb-0">Course details will be updated by the institute shortly.</p>
    <?php endif; ?>
</section>
<section class="mb-4" id="student-departments">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 mb-0">Departments</h2>
    </div>
    <?php if ($departments): ?>
        <div class="row g-3">
            <?php foreach ($departments as $dept): ?>
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body small">
                            <h3 class="h6 fw-semibold mb-1"><?php echo htmlspecialchars($dept['name']); ?></h3>
                            <?php if (!empty($dept['hod'])): ?>
                                <p class="mb-1"><strong>Head of Department:</strong> <?php echo htmlspecialchars($dept['hod']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($dept['contact_email'])): ?>
                                <p class="mb-0"><strong>Contact:</strong> <?php echo htmlspecialchars($dept['contact_email']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-muted small mb-0">Department information will be updated by the institute shortly.</p>
    <?php endif; ?>
</section>
<section class="mb-4" id="student-faculty">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 mb-0">Faculty Directory</h2>
    </div>
    <?php if ($faculty): ?>
        <div class="row g-3">
            <?php foreach ($faculty as $member): ?>
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body small">
                            <h3 class="h6 fw-semibold mb-1"><?php echo htmlspecialchars($member['name']); ?></h3>
                            <p class="mb-1 text-secondary"><?php echo htmlspecialchars($member['department_name'] ?? ''); ?></p>
                            <?php if (!empty($member['qualification'])): ?>
                                <p class="mb-1"><strong>Qualification:</strong> <?php echo htmlspecialchars($member['qualification']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($member['email'])): ?>
                                <p class="mb-0"><strong>Email:</strong> <?php echo htmlspecialchars($member['email']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-muted small mb-0">Faculty details will be updated by the institute shortly.</p>
    <?php endif; ?>
</section>
<section class="mb-4" id="student-other">
    <h2 class="h5 mb-3">Other Student Modules</h2>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body small">
                    <h3 class="h6 fw-semibold mb-2">Attendance</h3>
                    <p class="mb-2">This module is under development. For urgent assistance please visit the UIT Administration Office (address on Home Page). Thank you for your patience.</p>
                    <a href="../index.php#contact" class="btn btn-outline-primary btn-sm">Visit Administration Office</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body small">
                    <h3 class="h6 fw-semibold mb-2">Assignments</h3>
                    <p class="mb-2">This module is under development. For urgent assistance please visit the UIT Administration Office (address on Home Page). Thank you for your patience.</p>
                    <a href="../index.php#contact" class="btn btn-outline-primary btn-sm">Visit Administration Office</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body small">
                    <h3 class="h6 fw-semibold mb-2">Internal Marks</h3>
                    <p class="mb-2">This module is under development. For urgent assistance please visit the UIT Administration Office (address on Home Page). Thank you for your patience.</p>
                    <a href="../index.php#contact" class="btn btn-outline-primary btn-sm">Visit Administration Office</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body small">
                    <h3 class="h6 fw-semibold mb-2">Profile & Documents</h3>
                    <p class="mb-2">This module is under development. For urgent assistance please visit the UIT Administration Office (address on Home Page). Thank you for your patience.</p>
                    <a href="../index.php#contact" class="btn btn-outline-primary btn-sm">Visit Administration Office</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/../partials/public_footer.php'; ?>
