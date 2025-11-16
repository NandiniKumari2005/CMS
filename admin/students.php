<?php
require_once __DIR__ . '/auth.php';
require_admin_login();

$conn = get_db_connection();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['_action'] ?? '';

    if ($action === 'create' || $action === 'edit') {
        $roll_no = sanitize_input($_POST['roll_no'] ?? '');
        $name = sanitize_input($_POST['name'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $phone = sanitize_input($_POST['phone'] ?? '');
        $course_id = (int)($_POST['course_id'] ?? 0);

        if ($roll_no === '' || $name === '' || $course_id <= 0) {
            $error = 'Roll number, name and course are required.';
        } else {
            if ($action === 'create') {
                $stmt = $conn->prepare('INSERT INTO students (roll_no, name, course_id, email, phone) VALUES (?, ?, ?, ?, ?)');
                $stmt->bind_param('ssiss', $roll_no, $name, $course_id, $email, $phone);
                if ($stmt->execute()) {
                    $success = 'Student added successfully.';
                } else {
                    $error = 'Unable to add student. Roll number may already exist.';
                }
                $stmt->close();
            } else {
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    $stmt = $conn->prepare('UPDATE students SET roll_no = ?, name = ?, course_id = ?, email = ?, phone = ? WHERE id = ?');
                    $stmt->bind_param('ssissi', $roll_no, $name, $course_id, $email, $phone, $id);
                    if ($stmt->execute()) {
                        $success = 'Student updated successfully.';
                    } else {
                        $error = 'Unable to update student. Roll number may already exist.';
                    }
                    $stmt->close();
                } else {
                    $error = 'Invalid student selected.';
                }
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                $success = 'Student deleted successfully.';
            } else {
                $error = 'Unable to delete student.';
            }
            $stmt->close();
        } else {
            $error = 'Invalid student selected.';
        }
    }
}

$coursesList = [];
if ($result = $conn->query('SELECT id, name FROM courses ORDER BY name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $coursesList[] = $row;
    }
    $result->free();
}

$students = [];
if ($result = $conn->query('SELECT s.id, s.roll_no, s.name, s.email, s.phone, s.course_id, c.name AS course_name FROM students s LEFT JOIN courses c ON s.course_id = c.id ORDER BY s.roll_no ASC')) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    $result->free();
}

$pageTitle = 'Students';
$activeMenu = 'students';
include __DIR__ . '/partials/header.php';
?>
<div class="row mb-3">
    <div class="col-6">
        <h1 class="h4 mb-0">Students</h1>
    </div>
    <div class="col-6 text-end">
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">Add Student</button>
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
                    <th>Roll No</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th style="width: 140px;" class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($students): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['roll_no']); ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo htmlspecialchars($student['course_name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($student['email'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($student['phone'] ?? ''); ?></td>
                            <td class="text-end">
                                <button type="button" class="btn admin-btn-edit btn-sm" data-bs-toggle="modal" data-bs-target="#editStudentModal<?php echo (int)$student['id']; ?>">Edit</button>
                                <form method="post" class="d-inline" onsubmit="return confirm('Delete this student?');">
                                    <input type="hidden" name="_action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$student['id']; ?>">
                                    <button type="submit" class="btn admin-btn-delete btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No students available.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStudentModalLabel">Add Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="_action" value="create">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="studentRoll" class="form-label">Roll No</label>
                            <input type="text" class="form-control" id="studentRoll" name="roll_no" required>
                        </div>
                        <div class="col-md-8">
                            <label for="studentName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="studentName" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="studentCourse" class="form-label">Course</label>
                            <select class="form-select" id="studentCourse" name="course_id" required>
                                <option value="">Select Course</option>
                                <?php foreach ($coursesList as $course): ?>
                                    <option value="<?php echo (int)$course['id']; ?>"><?php echo htmlspecialchars($course['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="studentEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="studentEmail" name="email">
                        </div>
                        <div class="col-md-6">
                            <label for="studentPhone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="studentPhone" name="phone">
                        </div>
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
<?php if ($students): ?>
    <?php foreach ($students as $student): ?>
        <div class="modal fade" id="editStudentModal<?php echo (int)$student['id']; ?>" tabindex="-1" aria-labelledby="editStudentModalLabel<?php echo (int)$student['id']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editStudentModalLabel<?php echo (int)$student['id']; ?>">Edit Student</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post">
                        <div class="modal-body">
                            <input type="hidden" name="_action" value="edit">
                            <input type="hidden" name="id" value="<?php echo (int)$student['id']; ?>">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="studentRoll<?php echo (int)$student['id']; ?>" class="form-label">Roll No</label>
                                    <input type="text" class="form-control" id="studentRoll<?php echo (int)$student['id']; ?>" name="roll_no" value="<?php echo htmlspecialchars($student['roll_no']); ?>" required>
                                </div>
                                <div class="col-md-8">
                                    <label for="studentName<?php echo (int)$student['id']; ?>" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="studentName<?php echo (int)$student['id']; ?>" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="studentCourse<?php echo (int)$student['id']; ?>" class="form-label">Course</label>
                                    <select class="form-select" id="studentCourse<?php echo (int)$student['id']; ?>" name="course_id" required>
                                        <option value="">Select Course</option>
                                        <?php foreach ($coursesList as $course): ?>
                                            <option value="<?php echo (int)$course['id']; ?>"<?php if ((int)$course['id'] === (int)$student['course_id']) echo ' selected'; ?>><?php echo htmlspecialchars($course['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="studentEmail<?php echo (int)$student['id']; ?>" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="studentEmail<?php echo (int)$student['id']; ?>" name="email" value="<?php echo htmlspecialchars($student['email'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="studentPhone<?php echo (int)$student['id']; ?>" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="studentPhone<?php echo (int)$student['id']; ?>" name="phone" value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>">
                                </div>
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
