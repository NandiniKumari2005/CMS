<?php
require_once __DIR__ . '/../config.php';

function require_faculty_login()
{
    if (empty($_SESSION['faculty_id'])) {
        header('Location: login.php');
        exit;
    }
}

function login_faculty($name, $password)
{
    $name = trim($name ?? '');
    if ($name === '' || $password === '') {
        return false;
    }

    // Global faculty password: faculty123 (simple comparison for demo)
    if ($password !== 'faculty123') {
        return false;
    }

    $conn = get_db_connection();
    $stmt = $conn->prepare('SELECT id, name, dept_id, email FROM faculty WHERE name = ? LIMIT 1');
    $stmt->bind_param('s', $name);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $_SESSION['faculty_id'] = $row['id'];
        $_SESSION['faculty_name'] = $row['name'];
        $_SESSION['faculty_dept_id'] = $row['dept_id'];
        $_SESSION['faculty_email'] = $row['email'];
        return true;
    }

    return false;
}

function logout_faculty()
{
    unset($_SESSION['faculty_id'], $_SESSION['faculty_name'], $_SESSION['faculty_dept_id'], $_SESSION['faculty_email']);
}
?>
