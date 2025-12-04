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

  <!-- TensorFlow.js -->
  <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.9.0/dist/tf.min.js"></script>
  <!-- coco-ssd model (object detection) -->
  <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/coco-ssd"></script>

  <!-- Font Awesome -->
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

  <div class="scanner-container">

      <div class="scan-header">
          <i class="fa-solid fa-arrow-left" onclick="history.back()"></i>
          <i class="fa-solid fa-rotate-right" onclick="restartScanner()"></i>
      </div>

      <video id="camera" autoplay playsinline muted></video>

      <canvas id="overlay" width="640" height="480"></canvas>

      <div class="scanner-frame"></div>
      <div class="scan-line"></div>
      <p class="scan-text">scanning area...</p>

  </div>

  <div class="scan-info" id="scanInfoBox">
      <p><b>[SCANNER ACTIVE...]</b><br>
      Point the camera at a flooded area for AI analysis.</p>
  </div>

  <div class="bottom-buttons">
      <button class="btn-secondary" onclick="location.href='dashboard.php'">Report</button>
      <button class="btn-primary" onclick="location.href='history.php'">History</button>
  </div>

</div>

<!-- Your custom logic (replaces old scanner.js) -->
<script src="scanner.ai.js"></script>
</body>
</html>
