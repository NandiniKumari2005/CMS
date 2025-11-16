<?php
require_once __DIR__ . '/auth.php';
require_faculty_login();

$conn = get_db_connection();

$students = [];
if ($result = $conn->query('SELECT s.roll_no, s.name, s.email, c.name AS course_name FROM students s LEFT JOIN courses c ON s.course_id = c.id ORDER BY c.name ASC, s.roll_no ASC')) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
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

$courses = [];
if ($result = $conn->query('SELECT c.name, c.duration, c.eligibility, d.name AS department_name FROM courses c LEFT JOIN departments d ON c.dept_id = d.id ORDER BY c.name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    $result->free();
}

$pageTitle = 'Faculty Portal';
$activePage = 'faculty';
include __DIR__ . '/../partials/public_header.php';
?>
<section class="mb-4">
    <h1 class="h4 fw-semibold mb-2">Faculty Portal</h1>
    <p class="small mb-2">This page provides a quick view of student and course information. Official updates to records, marks, and attendance are processed through the UIT Administration Office and examination section.</p>
    <p class="small mb-0">For any correction or clarification, please route the request through the departmental office.</p>
</section>
<section class="mb-4" id="faculty-students">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 mb-0">Student Directory</h2>
    </div>
    <?php if ($students): ?>
        <div class="table-responsive d-none d-md-block">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Roll No</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Email</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['roll_no']); ?></td>
                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                        <td><?php echo htmlspecialchars($student['course_name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($student['email'] ?? ''); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="d-md-none">
            <div class="row g-2">
                <?php foreach ($students as $student): ?>
                    <div class="col-12">
                        <div class="card shadow-sm border-0">
                            <div class="card-body small">
                                <h3 class="h6 fw-semibold mb-1"><?php echo htmlspecialchars($student['name']); ?></h3>
                                <p class="mb-1 text-secondary"><?php echo htmlspecialchars($student['roll_no']); ?></p>
                                <p class="mb-1"><strong>Course:</strong> <?php echo htmlspecialchars($student['course_name'] ?? ''); ?></p>
                                <?php if (!empty($student['email'])): ?>
                                    <p class="mb-0"><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <p class="text-muted small mb-0">Student records will be available once the database is updated.</p>
    <?php endif; ?>
</section>
<section class="mb-4" id="faculty-departments">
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
<section class="mb-4" id="faculty-courses">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 mb-0">Course Information</h2>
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
        <p class="text-muted small mb-0">Course details will be available once the database is updated.</p>
    <?php endif; ?>
</section>
<section class="mb-4" id="faculty-other">
    <h2 class="h5 mb-3">Other Faculty Modules</h2>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body small">
                    <h3 class="h6 fw-semibold mb-2">Attendance & Class Records</h3>
                    <p class="mb-2">This module is under development. For urgent assistance please visit the UIT Administration Office (address on Home Page). Thank you for your patience.</p>
                    <a href="../index.php#contact" class="btn btn-outline-primary btn-sm">Visit Administration Office</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body small">
                    <h3 class="h6 fw-semibold mb-2">Internal Assessment & Marks</h3>
                    <p class="mb-2">This module is under development. For urgent assistance please visit the UIT Administration Office (address on Home Page). Thank you for your patience.</p>
                    <a href="../index.php#contact" class="btn btn-outline-primary btn-sm">Visit Administration Office</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body small">
                    <h3 class="h6 fw-semibold mb-2">Study Material & Uploads</h3>
                    <p class="mb-2">This module is under development. For urgent assistance please visit the UIT Administration Office (address on Home Page). Thank you for your patience.</p>
                    <a href="../index.php#contact" class="btn btn-outline-primary btn-sm">Visit Administration Office</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body small">
                    <h3 class="h6 fw-semibold mb-2">Profile & Service Details</h3>
                    <p class="mb-2">This module is under development. For urgent assistance please visit the UIT Administration Office (address on Home Page). Thank you for your patience.</p>
                    <a href="../index.php#contact" class="btn btn-outline-primary btn-sm">Visit Administration Office</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/../partials/public_footer.php'; ?>
