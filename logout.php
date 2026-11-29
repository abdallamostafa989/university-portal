<?php
require_once __DIR__ . '/auth.php';

unset($_SESSION['student_id']);
header('Location: index.php');
exit;
