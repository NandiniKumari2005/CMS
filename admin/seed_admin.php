<?php
require_once __DIR__ . '/auth.php';

$conn = get_db_connection();

$email = 'admin@uitkol.in';
$name  = 'System Administrator';
$passwordPlain = 'admin123';

$stmt = $conn->prepare('SELECT id FROM admin WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    $passwordHash = password_hash($passwordPlain, PASSWORD_BCRYPT);
    $insert = $conn->prepare('INSERT INTO admin (name, email, password_hash) VALUES (?, ?, ?)');
    $insert->bind_param('sss', $name, $email, $passwordHash);
    $insert->execute();
    $insert->close();
    echo 'Admin user created successfully.<br>Email: ' . htmlspecialchars($email) . '<br>Password: ' . htmlspecialchars($passwordPlain);
} else {
    $stmt->close();
    $passwordHash = password_hash($passwordPlain, PASSWORD_BCRYPT);
    $update = $conn->prepare('UPDATE admin SET name = ?, password_hash = ? WHERE email = ?');
    $update->bind_param('sss', $name, $passwordHash, $email);
    $update->execute();
    $update->close();
    echo 'Admin user already existed. Password has been reset.<br>Email: ' . htmlspecialchars($email) . '<br>New Password: ' . htmlspecialchars($passwordPlain);
}
