<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Scanner - CommUnity</title>
  <link rel="stylesheet" href="scanner.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="report-page-container">
  <div class="top-bar">
    <span class="logo-text">CommUnity</span>
    <div class="icons">
      <i class="fa-solid fa-bell"></i>
      <i class="fa-solid fa-gear"></i>
    </div>
  </div>

  <div class="report-box">
    <h3 style="margin-top:0;">Scanner</h3>
    <p style="color:#fff;">(Scanner placeholder. Replace with camera code or integration.)</p>
    <button class="submit-btn" onclick="location.href='dashboard.php'">Back</button>
  </div>

  <div class="bottom-buttons">
    <button class="btn-secondary" onclick="location.href='dashboard.php'">Report</button>
    <button class="btn-primary" onclick="location.href='history.php'">History</button>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.9.0"></script>

</div>
</body>
</html>
