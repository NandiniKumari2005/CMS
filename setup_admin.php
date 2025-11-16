<?php
require_once __DIR__ . '/config.php';

try {
    $conn = get_db_connection();
    
    $email = 'admin@uitkol.in';
    $name  = 'System Administrator';
    $passwordPlain = 'admin123';
    
    // Check if admin exists
    $stmt = $conn->prepare('SELECT id FROM admin WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        // Create admin user
        $passwordHash = password_hash($passwordPlain, PASSWORD_BCRYPT);
        $insert = $conn->prepare('INSERT INTO admin (name, email, password_hash) VALUES (?, ?, ?)');
        $insert->bind_param('sss', $name, $email, $passwordHash);
        $insert->execute();
        echo '<div style="padding: 20px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px; color: #155724;">';
        echo '<h3>✅ Admin user created successfully!</h3>';
        echo '<p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>';
        echo '<p><strong>Password:</strong> ' . htmlspecialchars($passwordPlain) . '</p>';
        echo '<p><a href="admin/login.php">Go to Admin Login</a></p>';
        echo '</div>';
    } else {
        // Update existing admin password
        $passwordHash = password_hash($passwordPlain, PASSWORD_BCRYPT);
        $update = $conn->prepare('UPDATE admin SET name = ?, password_hash = ? WHERE email = ?');
        $update->bind_param('sss', $name, $passwordHash, $email);
        $update->execute();
        echo '<div style="padding: 20px; background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 5px; margin: 20px; color: #856404;">';
        echo '<h3>⚠️ Admin user already exists - Password reset!</h3>';
        echo '<p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>';
        echo '<p><strong>New Password:</strong> ' . htmlspecialchars($passwordPlain) . '</p>';
        echo '<p><a href="admin/login.php">Go to Admin Login</a></p>';
        echo '</div>';
    }
    
    echo '<div style="padding: 20px; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; margin: 20px;">';
    echo '<h4>🔗 Quick Links:</h4>';
    echo '<ul>';
    echo '<li><a href="index.php">Home Page</a></li>';
    echo '<li><a href="student/login.php">Student Login</a> (Use any student name from database + password: student123)</li>';
    echo '<li><a href="faculty/login.php">Faculty Login</a> (Use any faculty name from database + password: faculty123)</li>';
    echo '<li><a href="admin/login.php">Admin Login</a> (Email: admin@uitkol.in + Password: admin123)</li>';
    echo '</ul>';
    echo '</div>';
    
} catch (Exception $e) {
    echo '<div style="padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px; color: #721c24;">';
    echo '<h3>❌ Error:</h3>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<p>Please check your database connection and ensure the database exists.</p>';
    echo '</div>';
}
?>
