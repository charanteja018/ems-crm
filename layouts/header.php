<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Dynamic base path — works on localhost, ngrok, and shared hosting
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

// Walk up until we reach the project root (where login.php lives)
// We detect root by checking for login.php relative to DOCUMENT_ROOT
$docRoot = $_SERVER['DOCUMENT_ROOT'];
$scriptDir = dirname($_SERVER['SCRIPT_FILENAME']);

// Find project root folder name relative to doc root
$projectPath = '';
$checkDir = $scriptDir;
for ($i = 0; $i < 5; $i++) {
    if (file_exists($checkDir . '/login.php')) {
        $projectPath = str_replace($docRoot, '', $checkDir);
        $projectPath = str_replace('\\', '/', $projectPath);
        break;
    }
    $checkDir = dirname($checkDir);
}

define('BASE', rtrim($projectPath, '/'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMS CRM</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Dashboard CSS -->
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/dashboard.css">
</head>
<body>