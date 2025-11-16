<?php
require_once __DIR__ . '/auth.php';
require_admin_login();

$conn = get_db_connection();

$error = '';
$success = '';

$uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';
$uploadUrlBase = '../uploads';

if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['_action'] ?? '';

    if ($action === 'upload') {
        $title = sanitize_input($_POST['title'] ?? '');

        if ($title === '') {
            $error = 'Title is required.';
        } elseif (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Please select a PDF file to upload.';
        } else {
            $file = $_FILES['file'];
            $originalName = $file['name'];
            $tmpName = $file['tmp_name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            if ($ext !== 'pdf') {
                $error = 'Only PDF files are allowed.';
            } else {
                $safeName = preg_replace('/[^A-Za-z0-9_\-.]/', '_', basename($originalName));
                $newName = time() . '_' . $safeName;
                $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $newName;

                if (move_uploaded_file($tmpName, $targetPath)) {
                    $uploadedBy = $_SESSION['admin_name'] ?? 'Admin';
                    $stmt = $conn->prepare('INSERT INTO documents (title, filename, uploaded_by) VALUES (?, ?, ?)');
                    $stmt->bind_param('sss', $title, $newName, $uploadedBy);
                    if ($stmt->execute()) {
                        $success = 'Document uploaded successfully.';
                    } else {
                        $error = 'Unable to save document record.';
                    }
                    $stmt->close();
                } else {
                    $error = 'Unable to move uploaded file.';
                }
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare('SELECT filename FROM documents WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $filename = null;
            if ($row = $result->fetch_assoc()) {
                $filename = $row['filename'];
            }
            $stmt->close();

            if ($filename) {
                $filePath = $uploadDir . DIRECTORY_SEPARATOR . $filename;
                if (is_file($filePath)) {
                    @unlink($filePath);
                }
            }

            $stmt = $conn->prepare('DELETE FROM documents WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                $success = 'Document deleted successfully.';
            } else {
                $error = 'Unable to delete document.';
            }
            $stmt->close();
        } else {
            $error = 'Invalid document selected.';
        }
    }
}

$documents = [];
if ($result = $conn->query('SELECT id, title, filename, uploaded_by, uploaded_at FROM documents ORDER BY uploaded_at DESC')) {
    while ($row = $result->fetch_assoc()) {
        $documents[] = $row;
    }
    $result->free();
}

$pageTitle = 'Documents';
$activeMenu = 'documents';
include __DIR__ . '/partials/header.php';
?>
<div class="row mb-3">
    <div class="col-6">
        <h1 class="h4 mb-0">Documents</h1>
    </div>
    <div class="col-6 text-end">
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uploadDocumentModal">Upload Document</button>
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
                    <th>File</th>
                    <th>Uploaded By</th>
                    <th>Uploaded At</th>
                    <th style="width: 160px;" class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($documents): ?>
                    <?php foreach ($documents as $doc): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($doc['title']); ?></td>
                            <td><?php echo htmlspecialchars($doc['filename']); ?></td>
                            <td><?php echo htmlspecialchars($doc['uploaded_by'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($doc['uploaded_at']); ?></td>
                            <td class="text-end">
                                <a class="btn admin-btn-view btn-sm" href="<?php echo $uploadUrlBase . '/' . rawurlencode($doc['filename']); ?>" target="_blank" rel="noopener">View</a>
                                <form method="post" class="d-inline" onsubmit="return confirm('Delete this document?');">
                                    <input type="hidden" name="_action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$doc['id']; ?>">
                                    <button type="submit" class="btn admin-btn-delete btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">No documents available.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="uploadDocumentModal" tabindex="-1" aria-labelledby="uploadDocumentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadDocumentModalLabel">Upload Document (PDF)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="_action" value="upload">
                    <div class="mb-3">
                        <label for="docTitle" class="form-label">Title</label>
                        <input type="text" class="form-control" id="docTitle" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="docFile" class="form-label">PDF File</label>
                        <input type="file" class="form-control" id="docFile" name="file" accept="application/pdf" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
