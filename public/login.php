<?php
session_start();
include __DIR__ . '/../config.php'; 

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) === 1) {
        $user = mysqli_fetch_assoc($res);
        if (password_verify($password, $user['password'])) {
            
            $_SESSION['user_id'] = $user['id'];
            
            header("Location: dashboard.php");
            exit();
        }
    }

    echo "<script>alert('Invalid Credentials');</script>";
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login - CommUnity</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
<div class="container">
    <h2 class="title">WELCOME</h2>

    <form method="POST" style="width:100%;">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <p style="margin-top:12px;">Don't have an account? <a href="signup.php">Sign up</a></p>
</div>
</body>
</html>
