<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Settings - CommUnity</title>
    <link rel="stylesheet" href="settings.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="report-page-container">

    <div class="top-bar">
        <span class="logo-text">CommUnity</span>
        <div class="icons">
            <i class="fa-solid fa-camera" onclick="location.href='scanner.php'"></i>
            <i class="fa-solid fa-bell" onclick="location.href='notification.php'"></i>
            <i class="fa-solid fa-gear"></i>
        </div>
    </div>

    <div class="settings-box">
        <p class="settings-title">
            <i class="fa-solid fa-gear"></i> &nbsp; Settings
        </p>

        <div class="settings-options">
            <button>FAQ</button>
            <button>REPORT A PROBLEM</button>
            <button>SUPPORT US</button>
            <button>RATE US</button>
            <button onclick="location.href='logout.php'">LOG OUT</button>
        </div>
    </div>

    <div class="settings-logo">
        <img src="../assets/logo.png" width="200" alt="PH Logo">
        <h1>CommUnity</h1>
    </div>

    <div class="bottom-buttons">
        <button class="btn-secondary" onclick="location.href='dashboard.php'">Report</button>
        <button class="btn-primary" onclick="location.href='history.php'">History</button>
    </div>

</div>

</body>
</html>
