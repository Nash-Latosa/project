<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include __DIR__ . '/../config.php';
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>History - CommUnity</title>
    <link rel="stylesheet" href="history.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="report-page-container">
    <div class="top-bar">
        <span class="logo-text">CommUnity</span>
        <div class="icons">
            <i class="fa-solid fa-camera" onclick="location.href='scanner.php'"></i>
            <i class="fa-solid fa-bell"></i>
            <i class="fa-solid fa-gear" onclick="location.href='settings.php'"></i>
        </div>
    </div>

    <div class="report-box">
        <h3 style="margin-top:0;">My Reports</h3>
        <p style="color:#fff;">No reports yet. (You will see submitted reports here.)</p>
    </div>

    <div class="bottom-buttons">
        <button class="btn-secondary" onclick="location.href='dashboard.php'">Report</button>
        <button class="btn-primary" onclick="location.href='history.php'">History</button>
    </div>
</div>
</body>
</html>
