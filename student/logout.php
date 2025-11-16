<?php
require_once __DIR__ . '/auth.php';

logout_student();

header('Location: login.php');
exit;
?>
