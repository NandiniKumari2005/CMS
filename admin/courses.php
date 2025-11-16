<?php
require_once __DIR__ . '/auth.php';
require_admin_login();

$conn = get_db_connection();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['_action'] ?? '';

    if ($action === 'create' || $action === 'edit') {
        $name = sanitize_input($_POST['name'] ?? '');
        $duration = sanitize_input($_POST['duration'] ?? '');
        $eligibility = sanitize_input($_POST['eligibility'] ?? '');
        $dept_id = (int)($_POST['dept_id'] ?? 0);

        if ($name === '' || $duration === '' || $dept_id <= 0) {
            $error = 'Course name, duration and department are required.';
        } else {
            if ($action === 'create') {
                $stmt = $conn->prepare('INSERT INTO courses (name, duration, dept_id, eligibility) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('ssis', $name, $duration, $dept_id, $eligibility);
                if ($stmt->execute()) {
                    $success = 'Course added successfully.';
                } else {
                    $error = 'Unable to add course.';
                }
                $stmt->close();
            } else {
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    $stmt = $conn->prepare('UPDATE courses SET name = ?, duration = ?, dept_id = ?, eligibility = ? WHERE id = ?');
                    $stmt->bind_param('ssisi', $name, $duration, $dept_id, $eligibility, $id);
                    if ($stmt->execute()) {
                        $success = 'Course updated successfully.';
                    } else {
                        $error = 'Unable to update course.';
                    }
                    $stmt->close();
                } else {
                    $error = 'Invalid course selected.';
                }
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare('DELETE FROM courses WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                $success = 'Course deleted successfully.';
            } else {
                $error = 'Unable to delete course. Ensure it is not linked to students.';
            }
            $stmt->close();
        } else {
            $error = 'Invalid course selected.';
        }
    }
}

$departmentsList = [];
if ($result = $conn->query('SELECT id, name FROM departments ORDER BY name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $departmentsList[] = $row;
    }
    $result->free();
}

$courses = [];
if ($result = $conn->query('SELECT c.id, c.name, c.duration, c.eligibility, c.dept_id, d.name AS department_name FROM courses c LEFT JOIN departments d ON c.dept_id = d.id ORDER BY c.name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    $result->free();
}

$pageTitle = 'Courses';
$activeMenu = 'courses';
include __DIR__ . '/partials/header.php';
?>
<div class="row mb-3">
    <div class="col-6">
        <h1 class="h4 mb-0">Courses</h1>
    </div>
    <div class="col-6 text-end">
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCourseModal">Add Course</button>
    </div>
</div>
<?php if ($error): ?>
    <div class="alert alert-danger" role="alert"><?php echo $error; ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success" role="alert"><?php echo $success; ?></div>
<?php endif; ?>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Department</th>
                    <th>Eligibility</th>
                    <th style="width: 120px;" class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($courses): ?>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><?php echo (int)$course['id']; ?></td>
                            <td><?php echo htmlspecialchars($course['name']); ?></td>
                            <td><?php echo htmlspecialchars($course['duration']); ?></td>
                            <td><?php echo htmlspecialchars($course['department_name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($course['eligibility'] ?? ''); ?></td>
                            <td class="text-end">
                                <button type="button" class="btn admin-btn-edit btn-sm" data-bs-toggle="modal" data-bs-target="#editCourseModal<?php echo (int)$course['id']; ?>">Edit</button>
                                <form method="post" class="d-inline" onsubmit="return confirm('Delete this course?');">
                                    <input type="hidden" name="_action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$course['id']; ?>">
                                    <button type="submit" class="btn admin-btn-delete btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No courses available.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="addCourseModal" tabindex="-1" aria-labelledby="addCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCourseModalLabel">Add Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="_action" value="create">
                    <div class="mb-3">
                        <label for="courseName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="courseName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="courseDuration" class="form-label">Duration</label>
                        <input type="text" class="form-control" id="courseDuration" name="duration" placeholder="e.g. 4 Years" required>
                    </div>
                    <div class="mb-3">
                        <label for="courseDept" class="form-label">Department</label>
                        <select class="form-select" id="courseDept" name="dept_id" required>
                            <option value="">Select Department</option>
                            <?php foreach ($departmentsList as $dept): ?>
                                <option value="<?php echo (int)$dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="courseEligibility" class="form-label">Eligibility</label>
                        <textarea class="form-control" id="courseEligibility" name="eligibility" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php if ($courses): ?>
    <?php foreach ($courses as $course): ?>
        <div class="modal fade" id="editCourseModal<?php echo (int)$course['id']; ?>" tabindex="-1" aria-labelledby="editCourseModalLabel<?php echo (int)$course['id']; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editCourseModalLabel<?php echo (int)$course['id']; ?>">Edit Course</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post">
                        <div class="modal-body">
                            <input type="hidden" name="_action" value="edit">
                            <input type="hidden" name="id" value="<?php echo (int)$course['id']; ?>">
                            <div class="mb-3">
                                <label for="courseName<?php echo (int)$course['id']; ?>" class="form-label">Name</label>
                                <input type="text" class="form-control" id="courseName<?php echo (int)$course['id']; ?>" name="name" value="<?php echo htmlspecialchars($course['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="courseDuration<?php echo (int)$course['id']; ?>" class="form-label">Duration</label>
                                <input type="text" class="form-control" id="courseDuration<?php echo (int)$course['id']; ?>" name="duration" value="<?php echo htmlspecialchars($course['duration']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="courseDept<?php echo (int)$course['id']; ?>" class="form-label">Department</label>
                                <select class="form-select" id="courseDept<?php echo (int)$course['id']; ?>" name="dept_id" required>
                                    <option value="">Select Department</option>
                                    <?php foreach ($departmentsList as $dept): ?>
                                        <option value="<?php echo (int)$dept['id']; ?>"<?php if ((int)$dept['id'] === (int)$course['dept_id']) echo ' selected'; ?>><?php echo htmlspecialchars($dept['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="courseEligibility<?php echo (int)$course['id']; ?>" class="form-label">Eligibility</label>
                                <textarea class="form-control" id="courseEligibility<?php echo (int)$course['id']; ?>" name="eligibility" rows="2"><?php echo htmlspecialchars($course['eligibility'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?php include __DIR__ . '/partials/footer.php'; ?>
