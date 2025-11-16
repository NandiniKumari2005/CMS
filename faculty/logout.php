<?php
require_once __DIR__ . '/auth.php';

logout_faculty();

header('Location: login.php');
exit;
?>
