<?php
session_start();
include "db_connect.php";

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $new_password = password_hash($_POST['password'], PASSWORD_BCRYPT);

        $stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL WHERE reset_token=? AND reset_expires > NOW()");
        $stmt->bind_param("ss", $new_password, $token);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $_SESSION['message'] = "✅ Password reset successful. Please login.";
            header("Location: login.php");
            exit;
        } else {
            $error = "❌ Invalid or expired token.";
        }
    }
} else {
    die("No token provided.");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Reset Password</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-box">
  <h2>Reset Password</h2>
  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
  <form method="POST">
    <input type="password" name="password" placeholder="New Password" required><br>
    <button type="submit">Reset Password</button>
  </form>
</div>
</body>
</html>
