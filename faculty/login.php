<?php
require_once __DIR__ . '/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name && $password) {
        if (login_faculty($name, $password)) {
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid name or password.';
        }
    } else {
        $error = 'Please enter your name and password.';
    }
}

$conn = get_db_connection();
$facultyNames = [];
if ($result = $conn->query('SELECT name FROM faculty ORDER BY name ASC')) {
    while ($row = $result->fetch_assoc()) {
        $facultyNames[] = $row['name'];
    }
    $result->free();
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Faculty Login - UIT Information System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #262626;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(135deg, rgba(234, 179, 8, 0.7), rgba(0, 0, 0, 0.9)),
                url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(2px);
            transform: scale(1.03);
            z-index: -1;
        }

        html[data-bs-theme="dark"] body {
            color: #e5e5e5;
        }

        .login-wrapper {
            width: 100%;
            max-width: 460px;
            padding-inline: 1.25rem;
        }

        .login-card {
            background-color: #fffbeb;
            border-radius: 20px;
            border: 2px solid #fef3c7;
            box-shadow: 0 20px 60px rgba(234, 179, 8, 0.25);
        }

        html[data-bs-theme="dark"] .login-card {
            background-color: #1a1a1a;
            border-color: rgba(234, 179, 8, 0.6);
            box-shadow: 0 24px 70px rgba(234, 179, 8, 0.35);
        }

        .login-card .card-body {
            padding: 3rem;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            border-radius: 999px;
            background-color: #fef3c7;
            box-shadow: 0 12px 30px rgba(234, 179, 8, 0.4);
            margin-bottom: 1.5rem;
        }

        .brand-mark i {
            color: #eab308;
            font-size: 2rem;
        }

        html[data-bs-theme="dark"] .brand-mark {
            background-color: rgba(251, 191, 36, 0.25);
        }

        .login-title {
            font-weight: 700;
            font-size: 2rem;
            letter-spacing: -0.02em;
            color: #0a3d0a;
        }

        html[data-bs-theme="dark"] .login-title {
            color: #ffffff;
        }

        .login-subtitle {
            font-size: 0.94rem;
            color: #525252;
        }

        html[data-bs-theme="dark"] .login-subtitle {
            color: #a3a3a3;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: #0a3d0a;
        }

        html[data-bs-theme="dark"] .form-label {
            color: #e5e5e5;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #fef3c7;
            padding-block: 0.9rem;
            font-size: 1rem;
            background-color: #fefce8;
            color: #1a1a1a;
        }

        .form-control:focus {
            border-color: #eab308;
            box-shadow: 0 0 0 1px rgba(234, 179, 8, 0.4);
            background-color: #ffffff;
        }

        html[data-bs-theme="dark"] .form-control {
            background-color: #111827;
            border-color: #92400e;
            color: #e5e5e5;
        }

        .password-input-group .form-control {
            border-right: none;
        }

        .password-toggle-btn {
            border-radius: 0 10px 10px 0;
            border: 2px solid #fef3c7;
            border-left: none;
            background-color: #fefce8;
            color: #525252;
            padding-inline: 0.9rem;
        }

        .password-toggle-btn i {
            font-size: 0.95rem;
        }

        html[data-bs-theme="dark"] .password-toggle-btn {
            background-color: #111827;
            border-color: #92400e;
            color: #e5e5e5;
        }

        .btn-login {
            background-color: #eab308;
            border-color: #eab308;
            border-radius: 10px;
            min-height: 56px;
            font-weight: 600;
            font-size: 1.0625rem;
            color: #1a1a1a;
            box-shadow: 0 6px 18px rgba(234, 179, 8, 0.35);
            transform: translateY(0);
            transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }

        .btn-login:hover {
            background-color: #ca8a04;
            border-color: #ca8a04;
            transform: translateY(-1px) scale(1.02);
            box-shadow: 0 10px 24px rgba(234, 179, 8, 0.45);
        }

        .btn-login:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 4px 10px rgba(161, 98, 7, 0.4);
        }

        .alert {
            border-radius: 10px;
            font-size: 0.9rem;
        }

        .helper-text {
            font-size: 0.85rem;
            color: #737373;
        }

        html[data-bs-theme="dark"] .helper-text {
            color: #a3a3a3;
        }

        .names-list {
            max-height: 140px;
            overflow-y: auto;
            font-size: 0.85rem;
            background-color: #fefce8;
            border-radius: 10px;
            border: 1px solid #fef3c7;
            padding: 0.5rem 0.75rem;
        }

        html[data-bs-theme="dark"] .names-list {
            background-color: #020617;
            border-color: #92400e;
        }

        .back-link {
            font-size: 0.95rem;
            margin-top: 1.5rem;
        }

        .back-link a {
            color: #eab308;
            text-decoration: none;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="card login-card">
        <div class="card-body">
            <div class="text-center mb-3">
                <div class="brand-mark"><i class="fas fa-chalkboard-teacher"></i></div>
                <h1 class="login-title mb-1">Faculty Portal</h1>
                <p class="login-subtitle mb-0">Access teaching resources and student information using your full name and the common faculty password.</p>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger mb-3" role="alert">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <form method="post" novalidate>
                <div class="mb-3">
                    <label for="name" class="form-label">Select Faculty Name</label>
                    <input list="facultyNames" type="text" class="form-control" id="name" name="name" placeholder="e.g., Prof. Ananya Roy" required>
                    <datalist id="facultyNames">
                        <?php foreach ($facultyNames as $facultyName): ?>
                            <option value="<?php echo htmlspecialchars($facultyName); ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                    <div class="helper-text mt-1">Start typing your name and select it from the list.</div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group password-input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        <button class="btn password-toggle-btn" type="button" data-target="password" aria-label="Toggle password visibility">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="helper-text mt-1">Default password for all faculty: <strong>faculty123</strong></div>
                </div>
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-login">Sign In</button>
                </div>
            </form>
            <?php if ($facultyNames): ?>
                <div class="mb-2 helper-text">Sample faculty usernames:</div>
                <div class="names-list mb-2">
                    <?php foreach (array_slice($facultyNames, 0, 6) as $facultyName): ?>
                        <div><?php echo htmlspecialchars($facultyName); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <p class="helper-text mb-0 text-center">After successful login you will be redirected to the Faculty Dashboard.</p>
        </div>
    </div>
</div>
<p class="back-link text-center mb-0"><a href="../index.php">&larr; Back to Homepage</a></p>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.password-toggle-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-target');
            var input = document.getElementById(targetId);
            if (!input) return;
            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            var icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            }
        });
    });
});
</script>
</body>
</html>
