<?php
require_once __DIR__ . '/auth.php';
require_admin_login();

$conn = get_db_connection();

function output_csv($filename, $header, $rows)
{
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $output = fopen('php://output', 'w');
    if ($output === false) {
        exit;
    }
    fputcsv($output, $header);
    foreach ($rows as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

if (isset($_GET['export'])) {
    $type = $_GET['export'];

    if ($type === 'students_per_course') {
        $rows = [];
        if ($result = $conn->query('SELECT c.name AS course_name, COUNT(s.id) AS total_students FROM courses c LEFT JOIN students s ON s.course_id = c.id GROUP BY c.id, c.name ORDER BY c.name ASC')) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = [$row['course_name'], (int)$row['total_students']];
            }
            $result->free();
        }
        output_csv('students_per_course.csv', ['Course', 'Total Students'], $rows);
    } elseif ($type === 'faculty_per_department') {
        $rows = [];
        if ($result = $conn->query('SELECT d.name AS department_name, COUNT(f.id) AS total_faculty FROM departments d LEFT JOIN faculty f ON f.dept_id = d.id GROUP BY d.id, d.name ORDER BY d.name ASC')) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = [$row['department_name'], (int)$row['total_faculty']];
            }
            $result->free();
        }
        output_csv('faculty_per_department.csv', ['Department', 'Total Faculty'], $rows);
    }
}

$studentsPerCourse = [];
if ($result = $conn->query('SELECT c.name AS course_name, COUNT(s.id) AS total_students FROM courses c LEFT JOIN students s ON s.course_id = c.id GROUP BY c.id, c.name ORDER BY c.name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $studentsPerCourse[] = $row;
    }
    $result->free();
}

$facultyPerDepartment = [];
if ($result = $conn->query('SELECT d.name AS department_name, COUNT(f.id) AS total_faculty FROM departments d LEFT JOIN faculty f ON f.dept_id = d.id GROUP BY d.id, d.name ORDER BY d.name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $facultyPerDepartment[] = $row;
    }
    $result->free();
}

$pageTitle = 'Reports';
$activeMenu = 'reports';
include __DIR__ . '/partials/header.php';
?>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Students per Course</span>
                <a class="btn btn-secondary btn-sm" href="reports.php?export=students_per_course">Export CSV</a>
            </div>
            <div class="card-body">
                <?php if ($studentsPerCourse): ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Course</th>
                                <th class="text-end">Total Students</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($studentsPerCourse as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                                    <td class="text-end"><?php echo (int)($row['total_students'] ?? 0); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0 small">No data available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Faculty per Department</span>
                <a class="btn btn-secondary btn-sm" href="reports.php?export=faculty_per_department">Export CSV</a>
            </div>
            <div class="card-body">
                <?php if ($facultyPerDepartment): ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Department</th>
                                <th class="text-end">Total Faculty</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($facultyPerDepartment as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['department_name']); ?></td>
                                    <td class="text-end"><?php echo (int)($row['total_faculty'] ?? 0); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0 small">No data available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
