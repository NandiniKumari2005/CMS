<?php
require_once __DIR__ . '/auth.php';
require_admin_login();

$conn = get_db_connection();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['_action'] ?? '';

    if ($action === 'create' || $action === 'edit') {
        $title = sanitize_input($_POST['title'] ?? '');
        $category = sanitize_input($_POST['category'] ?? '');
        $body = trim($_POST['body'] ?? '');
        $publish_date = sanitize_input($_POST['publish_date'] ?? '');

        if ($title === '' || $body === '' || $publish_date === '') {
            $error = 'Title, body and publish date are required.';
        } else {
            if ($action === 'create') {
                $stmt = $conn->prepare('INSERT INTO notices (title, body, category, publish_date) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('ssss', $title, $body, $category, $publish_date);
                if ($stmt->execute()) {
                    $success = 'Notice published successfully.';
                } else {
                    $error = 'Unable to publish notice.';
                }
                $stmt->close();
            } else {
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    $stmt = $conn->prepare('UPDATE notices SET title = ?, body = ?, category = ?, publish_date = ? WHERE id = ?');
                    $stmt->bind_param('ssssi', $title, $body, $category, $publish_date, $id);
                    if ($stmt->execute()) {
                        $success = 'Notice updated successfully.';
                    } else {
                        $error = 'Unable to update notice.';
                    }
                    $stmt->close();
                } else {
                    $error = 'Invalid notice selected.';
                }
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare('DELETE FROM notices WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                $success = 'Notice deleted successfully.';
            } else {
                $error = 'Unable to delete notice.';
            }
            $stmt->close();
        } else {
            $error = 'Invalid notice selected.';
        }
    }
}

$notices = [];
if ($result = $conn->query('SELECT id, title, category, publish_date, body FROM notices ORDER BY publish_date DESC, id DESC')) {
    while ($row = $result->fetch_assoc()) {
        $notices[] = $row;
    }
    $result->free();
}

$pageTitle = 'Notices';
$activeMenu = 'notices';
include __DIR__ . '/partials/header.php';
?>
<div class="row mb-3">
    <div class="col-6">
        <h1 class="h4 mb-0">Notices</h1>
    </div>
    <div class="col-6 text-end">
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addNoticeModal">Publish Notice</button>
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
                    <th>Title</th>
                    <th>Category</th>
                    <th>Publish Date</th>
                    <th style="width: 140px;" class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($notices): ?>
                    <?php foreach ($notices as $notice): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($notice['title']); ?></td>
                            <td><?php echo htmlspecialchars($notice['category'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($notice['publish_date']); ?></td>
                            <td class="text-end">
                                <button type="button" class="btn admin-btn-edit btn-sm" data-bs-toggle="modal" data-bs-target="#editNoticeModal<?php echo (int)$notice['id']; ?>">Edit</button>
                                <form method="post" class="d-inline" onsubmit="return confirm('Delete this notice?');">
                                    <input type="hidden" name="_action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$notice['id']; ?>">
                                    <button type="submit" class="btn admin-btn-delete btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">No notices available.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="addNoticeModal" tabindex="-1" aria-labelledby="addNoticeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addNoticeModalLabel">Publish Notice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="_action" value="create">
                    <div class="mb-3">
                        <label for="noticeTitle" class="form-label">Title</label>
                        <input type="text" class="form-control" id="noticeTitle" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="noticeCategory" class="form-label">Category</label>
                        <input type="text" class="form-control" id="noticeCategory" name="category">
                    </div>
                    <div class="mb-3">
                        <label for="noticeDate" class="form-label">Publish Date</label>
                        <input type="date" class="form-control" id="noticeDate" name="publish_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="noticeBody" class="form-label">Body</label>
                        <textarea class="form-control" id="noticeBody" name="body" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Publish</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php if ($notices): ?>
    <?php foreach ($notices as $notice): ?>
        <div class="modal fade" id="editNoticeModal<?php echo (int)$notice['id']; ?>" tabindex="-1" aria-labelledby="editNoticeModalLabel<?php echo (int)$notice['id']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editNoticeModalLabel<?php echo (int)$notice['id']; ?>">Edit Notice</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post">
                        <div class="modal-body">
                            <input type="hidden" name="_action" value="edit">
                            <input type="hidden" name="id" value="<?php echo (int)$notice['id']; ?>">
                            <div class="mb-3">
                                <label for="noticeTitle<?php echo (int)$notice['id']; ?>" class="form-label">Title</label>
                                <input type="text" class="form-control" id="noticeTitle<?php echo (int)$notice['id']; ?>" name="title" value="<?php echo htmlspecialchars($notice['title']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="noticeCategory<?php echo (int)$notice['id']; ?>" class="form-label">Category</label>
                                <input type="text" class="form-control" id="noticeCategory<?php echo (int)$notice['id']; ?>" name="category" value="<?php echo htmlspecialchars($notice['category'] ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="noticeDate<?php echo (int)$notice['id']; ?>" class="form-label">Publish Date</label>
                                <input type="date" class="form-control" id="noticeDate<?php echo (int)$notice['id']; ?>" name="publish_date" value="<?php echo htmlspecialchars($notice['publish_date']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="noticeBody<?php echo (int)$notice['id']; ?>" class="form-label">Body</label>
                                <textarea class="form-control" id="noticeBody<?php echo (int)$notice['id']; ?>" name="body" rows="4" required><?php echo htmlspecialchars($notice['body']); ?></textarea>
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
