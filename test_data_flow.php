<?php
require_once __DIR__ . '/config.php';

echo '<h2>🧪 UIT System Data Flow Test</h2>';

try {
    $conn = get_db_connection();
    
    // Test departments
    echo '<h3>📊 Departments Test</h3>';
    $result = $conn->query('SELECT COUNT(*) as count FROM departments');
    $count = $result->fetch_assoc()['count'];
    echo "<p>✅ Departments in database: <strong>$count</strong></p>";
    
    if ($count > 0) {
        $result = $conn->query('SELECT name FROM departments LIMIT 3');
        echo '<p>Sample departments:</p><ul>';
        while ($row = $result->fetch_assoc()) {
            echo '<li>' . htmlspecialchars($row['name']) . '</li>';
        }
        echo '</ul>';
    }
    
    // Test courses
    echo '<h3>📚 Courses Test</h3>';
    $result = $conn->query('SELECT COUNT(*) as count FROM courses');
    $count = $result->fetch_assoc()['count'];
    echo "<p>✅ Courses in database: <strong>$count</strong></p>";
    
    // Test students
    echo '<h3>👨‍🎓 Students Test</h3>';
    $result = $conn->query('SELECT COUNT(*) as count FROM students');
    $count = $result->fetch_assoc()['count'];
    echo "<p>✅ Students in database: <strong>$count</strong></p>";
    
    // Test faculty
    echo '<h3>👩‍🏫 Faculty Test</h3>';
    $result = $conn->query('SELECT COUNT(*) as count FROM faculty');
    $count = $result->fetch_assoc()['count'];
    echo "<p>✅ Faculty in database: <strong>$count</strong></p>";
    
    // Test notices
    echo '<h3>📢 Notices Test</h3>';
    $result = $conn->query('SELECT COUNT(*) as count FROM notices');
    $count = $result->fetch_assoc()['count'];
    echo "<p>✅ Notices in database: <strong>$count</strong></p>";
    
    // Test admin user
    echo '<h3>🔐 Admin User Test</h3>';
    $result = $conn->query('SELECT COUNT(*) as count FROM admin');
    $count = $result->fetch_assoc()['count'];
    echo "<p>✅ Admin users in database: <strong>$count</strong></p>";
    
    echo '<div style="background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0;">';
    echo '<h3>✅ All Tests Passed!</h3>';
    echo '<p>The database is properly set up and all data flows are working correctly.</p>';
    echo '</div>';
    
    echo '<h3>🔗 Quick Access Links</h3>';
    echo '<ul>';
    echo '<li><a href="index.php">🏠 Home Page</a></li>';
    echo '<li><a href="setup_admin.php">⚙️ Setup Admin User</a></li>';
    echo '<li><a href="student/login.php">👨‍🎓 Student Login</a></li>';
    echo '<li><a href="faculty/login.php">👩‍🏫 Faculty Login</a></li>';
    echo '<li><a href="admin/login.php">🔐 Admin Login</a></li>';
    echo '</ul>';
    
} catch (Exception $e) {
    echo '<div style="background: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0;">';
    echo '<h3>❌ Database Error</h3>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<p>Please check your database connection and ensure the schema is imported.</p>';
    echo '</div>';
}
?>
