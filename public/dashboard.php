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
    <title>Report - CommUnity</title>
    <link rel="stylesheet" href="design.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="report-page-container">

    <div class="top-bar">
        <span class="logo-text">CommUnity</span>
        <div class="icons">
            <i class="fa-solid fa-camera" title="Scanner" onclick="location.href='scanner.php'"></i>
            <i class="fa-solid fa-bell" title="Notifications"></i>
            <i class="fa-solid fa-gear" title="Settings" onclick="location.href='settings.php'"></i>
            </a>
        </div>
    </div>

    <div class="report-box" role="region" aria-label="Submit report">
        <p class="report-title">
            <i class="fa-solid fa-camera"></i>
            &nbsp; Report Infrastructure Issue
        </p>

        <label class="upload-label">Upload Photo*</label>
        
        <div class="upload-area" onclick="document.getElementById('photo').click();">
            <i class="fa-solid fa-upload" style="font-size:30px;color:#777;"></i><br>
            Click to upload photo<br>PNG, JPG up to 10MB
        </div>
        <input type="file" id="photo" name="photo" style="display:none" accept="image/*">

        <label">Location*</label>
        <div class="location-input" style="margin-top:6px;">
            <input type="text" placeholder="Enter the location or coordinates...">
            <i class="fa-solid fa-location-dot"></i>
        </div>

        <label>Description*</label>
        <textarea placeholder="Describe the infrastructure issue..."></textarea>

        <button class="submit-btn" onclick="location.href='submit.php'">Submit Report</button>
    </div>

    <div class="bottom-buttons">
        <button class="btn-secondary" onclick="location.href='dashboard.php'">Report</button>
        <button class="btn-primary" onclick="location.href='history.php'">History</button>
    </div>

    <script>settings.js</script>

</div>

</body>
</html>
