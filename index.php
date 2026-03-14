<?php
session_start();

/* If admin already logged in → go dashboard */

if(isset($_SESSION['admin']))
{
header("Location: dashboard.php");
exit;
}

/* Otherwise go to login */

header("Location: login.php");
exit;

?>