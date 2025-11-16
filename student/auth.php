<?php
require_once __DIR__ . '/../config.php';

function require_student_login()
{
    if (empty($_SESSION['student_id'])) {
        header('Location: login.php');
        exit;
    }
}

function login_student($name, $password)
{
    $name = trim($name ?? '');
    if ($name === '' || $password === '') {
        return false;
    }

    // Global student password: student123 (simple comparison for demo)
    if ($password !== 'student123') {
        return false;
    }

    $conn = get_db_connection();
    $stmt = $conn->prepare('SELECT id, name, roll_no, course_id FROM students WHERE name = ? LIMIT 1');
    $stmt->bind_param('s', $name);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $_SESSION['student_id'] = $row['id'];
        $_SESSION['student_name'] = $row['name'];
        $_SESSION['student_roll_no'] = $row['roll_no'];
        $_SESSION['student_course_id'] = $row['course_id'];
        return true;
    }

    return false;
}

function logout_student()
{
    unset($_SESSION['student_id'], $_SESSION['student_name'], $_SESSION['student_roll_no'], $_SESSION['student_course_id']);
}
?>
