<?php
require_once __DIR__ . '/auth.php';
require_admin_login();

$conn = get_db_connection();

$counts = [
    'students' => 0,
    'faculty' => 0,
    'courses' => 0,
    'departments' => 0,
    'notices' => 0,
];

$queries = [
    'students' => 'SELECT COUNT(*) AS c FROM students',
    'faculty' => 'SELECT COUNT(*) AS c FROM faculty',
    'courses' => 'SELECT COUNT(*) AS c FROM courses',
    'departments' => 'SELECT COUNT(*) AS c FROM departments',
    'notices' => 'SELECT COUNT(*) AS c FROM notices',
];

foreach ($queries as $key => $sql) {
    if ($result = $conn->query($sql)) {
        if ($row = $result->fetch_assoc()) {
            $counts[$key] = (int)($row['c'] ?? 0);
        }
        $result->free();
    }
}

$latestNotices = [];
if ($result = $conn->query("SELECT title, category, publish_date FROM notices ORDER BY publish_date DESC LIMIT 3")) {
    while ($row = $result->fetch_assoc()) {
        $latestNotices[] = $row;
    }
    $result->free();
}

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
include __DIR__ . '/partials/header.php';
?>
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="admin-stat-card admin-stat-card--students">
            <div class="admin-stat-icon"><i class="fas fa-user-graduate"></i></div>
            <div class="admin-stat-number"><?php echo $counts['students']; ?></div>
            <div class="admin-stat-label">Students</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="admin-stat-card admin-stat-card--faculty">
            <div class="admin-stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="admin-stat-number"><?php echo $counts['faculty']; ?></div>
            <div class="admin-stat-label">Faculty</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="admin-stat-card admin-stat-card--courses">
            <div class="admin-stat-icon"><i class="fas fa-book"></i></div>
            <div class="admin-stat-number"><?php echo $counts['courses']; ?></div>
            <div class="admin-stat-label">Courses</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="admin-stat-card admin-stat-card--departments">
            <div class="admin-stat-icon"><i class="fas fa-building"></i></div>
            <div class="admin-stat-number"><?php echo $counts['departments']; ?></div>
            <div class="admin-stat-label">Departments</div>
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-transparent fw-semibold">Quick Links</div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6 col-md-4">
                        <a href="departments.php" class="btn btn-primary w-100">Manage Departments</a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="courses.php" class="btn btn-primary w-100">Manage Courses</a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="students.php" class="btn btn-primary w-100">Manage Students</a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="faculty.php" class="btn btn-primary w-100">Manage Faculty</a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="notices.php" class="btn btn-primary w-100">Publish Notices</a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="documents.php" class="btn btn-primary w-100">Upload Documents</a>
                    </div>
                    <div class="col-6 col-md-4">
                        <a href="reports.php" class="btn btn-warning w-100">View Reports</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-transparent fw-semibold">Latest Notices</div>
            <div class="card-body">
                <?php if ($latestNotices): ?>
                    <ul class="list-group list-group-flush small">
                        <?php foreach ($latestNotices as $notice): ?>
                            <li class="list-group-item px-0 d-flex flex-column">
                                <span class="fw-semibold"><?php echo htmlspecialchars($notice['title']); ?></span>
                                <span class="text-secondary"><?php echo htmlspecialchars($notice['category'] ?? ''); ?></span>
                                <span class="text-muted"><?php echo htmlspecialchars($notice['publish_date']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0 small">No notices available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
