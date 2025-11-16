<?php
require_once __DIR__ . '/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        if (login_admin($email, $password)) {
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please enter email and password.';
    }
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - UIT Information System</title>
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
            color: #1f1f1f;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(135deg, rgba(10, 61, 10, 0.8), rgba(234, 179, 8, 0.6), rgba(0, 0, 0, 0.85)),
                url('https://images.unsplash.com/photo-1497366216548-37526070297c?w=1920&q=80');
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
            position: relative;
            border-radius: 20px;
            background-color: #ffffff;
            box-shadow: 0 20px 60px rgba(22, 163, 74, 0.15);
            border: 3px solid transparent;
            background-clip: padding-box;
        }

        .login-card::before {
            content: "";
            position: absolute;
            inset: -3px;
            border-radius: inherit;
            background-image: linear-gradient(135deg, #16a34a, #eab308);
            z-index: -1;
        }

        html[data-bs-theme="dark"] .login-card {
            background-color: #1a1a1a;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.8);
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
            background-image: linear-gradient(135deg, #dcfce7, #fef3c7);
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.5);
            margin-bottom: 1.5rem;
        }

        .brand-mark i {
            color: #16a34a;
            font-size: 2rem;
        }

        .login-title {
            font-weight: 700;
            font-size: 2rem;
            letter-spacing: -0.02em;
        }

        .login-title-gradient {
            background-image: linear-gradient(135deg, #16a34a, #eab308);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        html[data-bs-theme="dark"] .login-title-gradient {
            -webkit-text-fill-color: transparent;
        }

        .login-subtitle {
            color: #525252;
            font-size: 0.95rem;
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
            border: 2px solid #dcfce7;
            padding-block: 0.9rem;
            font-size: 1rem;
            background-color: #f0fdf4;
            color: #1a1a1a;
        }

        .form-control::placeholder {
            color: #737373;
        }

        .form-control:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 1px rgba(22, 163, 74, 0.45), 0 0 0 2px rgba(234, 179, 8, 0.35);
            background-color: #ffffff;
        }

        html[data-bs-theme="dark"] .form-control {
            background-color: #262626;
            border-color: #334155;
            color: #e5e5e5;
        }

        html[data-bs-theme="dark"] .form-control::placeholder {
            color: #9ca3af;
        }

        html[data-bs-theme="dark"] .form-control:focus {
            background-color: #020617;
        }

        .btn-login {
            background-image: linear-gradient(135deg, #16a34a, #eab308);
            border: none;
            border-radius: 10px;
            min-height: 56px;
            font-weight: 600;
            font-size: 1.0625rem;
            color: #ffffff;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.5);
            transform: translateY(0);
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        }

        .btn-login:hover {
            filter: brightness(1.05);
            transform: translateY(-1px) scale(1.02);
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.65);
        }

        .btn-login:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.6);
        }

        .alert {
            border-radius: 10px;
            font-size: 0.9rem;
        }

        .footer-note {
            color: #737373;
            font-size: 0.875rem;
        }

        html[data-bs-theme="dark"] .footer-note {
            color: #a3a3a3;
        }

        .admin-back-link {
            color: #16a34a;
            text-decoration: none;
        }

        .admin-back-link:hover {
            text-decoration: underline;
        }

        html[data-bs-theme="dark"] .admin-back-link {
            color: #22c55e;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="login-wrapper mx-auto">
            <div class="card login-card">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="brand-mark">
                            <i class="fas fa-key"></i>
                        </div>
                        <h1 class="login-title login-title-gradient mb-1">Administration Portal</h1>
                        <p class="mb-0 login-subtitle">Secure access for administrators.</p>
                    </div>
                    <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="d-grid gap-2 mt-1">
                            <button type="submit" class="btn btn-login">Sign In</button>
                        </div>
                    </form>
                    <p class="mt-3 mb-1 text-center small footer-note">Login: <strong>admin@uitkol.in</strong> | Password: <strong>admin123</strong></p>
                    <p class="mb-0 text-center small footer-note"><a href="../index.php" class="admin-back-link">&larr; Back to Homepage</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
