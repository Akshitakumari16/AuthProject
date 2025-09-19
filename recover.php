<?php
session_start();
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $token = bin2hex(random_bytes(16));
    $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

    $stmt = $conn->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE email=?");
    $stmt->bind_param("sss", $token, $expires, $email);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        // Normally you'd send email. For demo, just show link
        $reset_link = "http://localhost/AuthProject/reset_password.php?token=$token";
        $success = "✅ Password reset link: <a href='$reset_link'>$reset_link</a>";
    } else {
        $error = "❌ Email not found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Recover Password</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-box">
  <h2>Password Recovery</h2>
  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
  <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
  <form method="POST">
    <input type="email" name="email" placeholder="Enter your email" required><br>
    <button type="submit">Send Reset Link</button>
  </form>
</div>
</body>
</html>
