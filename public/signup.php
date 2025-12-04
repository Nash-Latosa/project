<?php

session_start();
include __DIR__ . '/../config.php'; 

if (isset($_POST['signup'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' LIMIT 1");
    if ($check && mysqli_num_rows($check) > 0) {
        echo "<script>alert('Email already registered');</script>";
    } else {
        $ins = mysqli_query($conn, "INSERT INTO users (email, username, password) VALUES ('$email', '$username', '$password')");
        if ($ins) {
          
            $user_id = mysqli_insert_id($conn);
            $_SESSION['user_id'] = $user_id;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Signup failed');</script>";
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sign up - CommUnity</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2 class="title">SIGN UP</h2>

    <form method="POST" style="width:100%;">
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="signup">Sign up</button>
    </form>

    <p style="margin-top:12px;">Already have an account? <a href="login.php">Sign in</a></p>
</div>
</body>
</html>
