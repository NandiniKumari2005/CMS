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
        $hod = sanitize_input($_POST['hod'] ?? '');
        $contact_email = sanitize_input($_POST['contact_email'] ?? '');

        if ($name === '') {
            $error = 'Department name is required.';
        } else {
            if ($action === 'create') {
                $stmt = $conn->prepare('INSERT INTO departments (name, hod, contact_email) VALUES (?, ?, ?)');
                $stmt->bind_param('sss', $name, $hod, $contact_email);
                if ($stmt->execute()) {
                    $success = 'Department added successfully.';
                } else {
                    $error = 'Unable to add department.';
                }
                $stmt->close();
            } else {
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    $stmt = $conn->prepare('UPDATE departments SET name = ?, hod = ?, contact_email = ? WHERE id = ?');
                    $stmt->bind_param('sssi', $name, $hod, $contact_email, $id);
                    if ($stmt->execute()) {
                        $success = 'Department updated successfully.';
                    } else {
                        $error = 'Unable to update department.';
                    }
                    $stmt->close();
                } else {
                    $error = 'Invalid department selected.';
                }
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare('DELETE FROM departments WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                $success = 'Department deleted successfully.';
            } else {
                $error = 'Unable to delete department. Ensure it is not linked to courses.';
            }
            $stmt->close();
        } else {
            $error = 'Invalid department selected.';
        }
    }
}

$departments = [];
if ($result = $conn->query('SELECT id, name, hod, contact_email FROM departments ORDER BY name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }
    $result->free();
}

$pageTitle = 'Departments';
$activeMenu = 'departments';
include __DIR__ . '/partials/header.php';
?>
<div class="row mb-3">
    <div class="col-6">
        <h1 class="h4 mb-0">Departments</h1>
    </div>
    <div class="col-6 text-end">
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDeptModal">Add Department</button>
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
                    <th>HOD</th>
                    <th>Contact Email</th>
                    <th style="width: 120px;" class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($departments): ?>
                    <?php foreach ($departments as $dept): ?>
                        <tr>
                            <td><?php echo (int)$dept['id']; ?></td>
                            <td><?php echo htmlspecialchars($dept['name']); ?></td>
                            <td><?php echo htmlspecialchars($dept['hod'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($dept['contact_email'] ?? ''); ?></td>
                            <td class="text-end">
                                <button type="button" class="btn admin-btn-edit btn-sm" data-bs-toggle="modal" data-bs-target="#editDeptModal<?php echo (int)$dept['id']; ?>">Edit</button>
                                <form method="post" class="d-inline" onsubmit="return confirm('Delete this department?');">
                                    <input type="hidden" name="_action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$dept['id']; ?>">
                                    <button type="submit" class="btn admin-btn-delete btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">No departments available.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="addDeptModal" tabindex="-1" aria-labelledby="addDeptModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addDeptModalLabel">Add Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="_action" value="create">
                    <div class="mb-3">
                        <label for="deptName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="deptName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="deptHod" class="form-label">Head of Department (HOD)</label>
                        <input type="text" class="form-control" id="deptHod" name="hod">
                    </div>
                    <div class="mb-3">
                        <label for="deptEmail" class="form-label">Contact Email</label>
                        <input type="email" class="form-control" id="deptEmail" name="contact_email">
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
<?php if ($departments): ?>
    <?php foreach ($departments as $dept): ?>
        <div class="modal fade" id="editDeptModal<?php echo (int)$dept['id']; ?>" tabindex="-1" aria-labelledby="editDeptModalLabel<?php echo (int)$dept['id']; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDeptModalLabel<?php echo (int)$dept['id']; ?>">Edit Department</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post">
                        <div class="modal-body">
                            <input type="hidden" name="_action" value="edit">
                            <input type="hidden" name="id" value="<?php echo (int)$dept['id']; ?>">
                            <div class="mb-3">
                                <label for="deptName<?php echo (int)$dept['id']; ?>" class="form-label">Name</label>
                                <input type="text" class="form-control" id="deptName<?php echo (int)$dept['id']; ?>" name="name" value="<?php echo htmlspecialchars($dept['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="deptHod<?php echo (int)$dept['id']; ?>" class="form-label">Head of Department (HOD)</label>
                                <input type="text" class="form-control" id="deptHod<?php echo (int)$dept['id']; ?>" name="hod" value="<?php echo htmlspecialchars($dept['hod'] ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="deptEmail<?php echo (int)$dept['id']; ?>" class="form-label">Contact Email</label>
                                <input type="email" class="form-control" id="deptEmail<?php echo (int)$dept['id']; ?>" name="contact_email" value="<?php echo htmlspecialchars($dept['contact_email'] ?? ''); ?>">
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
