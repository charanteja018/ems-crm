<?php
session_start();

$base = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: {$base}/dashboard.php");
    } else {
        header("Location: {$base}/modules/attendence/index.php");
    }
    exit();
}

// Not logged in
header("Location: {$base}/login.php");
exit();