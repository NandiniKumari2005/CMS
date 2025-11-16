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
        $qualification = sanitize_input($_POST['qualification'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $phone = sanitize_input($_POST['phone'] ?? '');
        $dept_id = (int)($_POST['dept_id'] ?? 0);

        if ($name === '' || $dept_id <= 0) {
            $error = 'Name and department are required.';
        } else {
            if ($action === 'create') {
                $stmt = $conn->prepare('INSERT INTO faculty (name, dept_id, qualification, email, phone) VALUES (?, ?, ?, ?, ?)');
                $stmt->bind_param('sisss', $name, $dept_id, $qualification, $email, $phone);
                if ($stmt->execute()) {
                    $success = 'Faculty member added successfully.';
                } else {
                    $error = 'Unable to add faculty member.';
                }
                $stmt->close();
            } else {
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    $stmt = $conn->prepare('UPDATE faculty SET name = ?, dept_id = ?, qualification = ?, email = ?, phone = ? WHERE id = ?');
                    $stmt->bind_param('sisssi', $name, $dept_id, $qualification, $email, $phone, $id);
                    if ($stmt->execute()) {
                        $success = 'Faculty member updated successfully.';
                    } else {
                        $error = 'Unable to update faculty member.';
                    }
                    $stmt->close();
                } else {
                    $error = 'Invalid faculty member selected.';
                }
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare('DELETE FROM faculty WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                $success = 'Faculty member deleted successfully.';
            } else {
                $error = 'Unable to delete faculty member.';
            }
            $stmt->close();
        } else {
            $error = 'Invalid faculty member selected.';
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

$facultyList = [];
if ($result = $conn->query('SELECT f.id, f.name, f.qualification, f.email, f.phone, f.dept_id, d.name AS department_name FROM faculty f LEFT JOIN departments d ON f.dept_id = d.id ORDER BY f.name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $facultyList[] = $row;
    }
    $result->free();
}

$pageTitle = 'Faculty';
$activeMenu = 'faculty';
include __DIR__ . '/partials/header.php';
?>
<div class="row mb-3">
    <div class="col-6">
        <h1 class="h4 mb-0">Faculty</h1>
    </div>
    <div class="col-6 text-end">
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addFacultyModal">Add Faculty</button>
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
                    <th>Name</th>
                    <th>Department</th>
                    <th>Qualification</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th style="width: 140px;" class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($facultyList): ?>
                    <?php foreach ($facultyList as $faculty): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($faculty['name']); ?></td>
                            <td><?php echo htmlspecialchars($faculty['department_name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($faculty['qualification'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($faculty['email'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($faculty['phone'] ?? ''); ?></td>
                            <td class="text-end">
                                <button type="button" class="btn admin-btn-edit btn-sm" data-bs-toggle="modal" data-bs-target="#editFacultyModal<?php echo (int)$faculty['id']; ?>">Edit</button>
                                <form method="post" class="d-inline" onsubmit="return confirm('Delete this faculty member?');">
                                    <input type="hidden" name="_action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$faculty['id']; ?>">
                                    <button type="submit" class="btn admin-btn-delete btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No faculty members available.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="addFacultyModal" tabindex="-1" aria-labelledby="addFacultyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addFacultyModalLabel">Add Faculty</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="_action" value="create">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="facultyName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="facultyName" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="facultyDept" class="form-label">Department</label>
                            <select class="form-select" id="facultyDept" name="dept_id" required>
                                <option value="">Select Department</option>
                                <?php foreach ($departmentsList as $dept): ?>
                                    <option value="<?php echo (int)$dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="facultyQual" class="form-label">Qualification</label>
                            <input type="text" class="form-control" id="facultyQual" name="qualification">
                        </div>
                        <div class="col-md-6">
                            <label for="facultyEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="facultyEmail" name="email">
                        </div>
                        <div class="col-md-6">
                            <label for="facultyPhone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="facultyPhone" name="phone">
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
<?php if ($facultyList): ?>
    <?php foreach ($facultyList as $faculty): ?>
        <div class="modal fade" id="editFacultyModal<?php echo (int)$faculty['id']; ?>" tabindex="-1" aria-labelledby="editFacultyModalLabel<?php echo (int)$faculty['id']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editFacultyModalLabel<?php echo (int)$faculty['id']; ?>">Edit Faculty</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post">
                        <div class="modal-body">
                            <input type="hidden" name="_action" value="edit">
                            <input type="hidden" name="id" value="<?php echo (int)$faculty['id']; ?>">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="facultyName<?php echo (int)$faculty['id']; ?>" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="facultyName<?php echo (int)$faculty['id']; ?>" name="name" value="<?php echo htmlspecialchars($faculty['name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="facultyDept<?php echo (int)$faculty['id']; ?>" class="form-label">Department</label>
                                    <select class="form-select" id="facultyDept<?php echo (int)$faculty['id']; ?>" name="dept_id" required>
                                        <option value="">Select Department</option>
                                        <?php foreach ($departmentsList as $dept): ?>
                                            <option value="<?php echo (int)$dept['id']; ?>"<?php if ((int)$dept['id'] === (int)$faculty['dept_id']) echo ' selected'; ?>><?php echo htmlspecialchars($dept['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="facultyQual<?php echo (int)$faculty['id']; ?>" class="form-label">Qualification</label>
                                    <input type="text" class="form-control" id="facultyQual<?php echo (int)$faculty['id']; ?>" name="qualification" value="<?php echo htmlspecialchars($faculty['qualification'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="facultyEmail<?php echo (int)$faculty['id']; ?>" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="facultyEmail<?php echo (int)$faculty['id']; ?>" name="email" value="<?php echo htmlspecialchars($faculty['email'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="facultyPhone<?php echo (int)$faculty['id']; ?>" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="facultyPhone<?php echo (int)$faculty['id']; ?>" name="phone" value="<?php echo htmlspecialchars($faculty['phone'] ?? ''); ?>">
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
