<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bill_type = $_POST['bill_type'];
    $amount = $_POST['amount'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO bills (user_id, bill_type, amount) VALUES (?, ?, ?)");
    $stmt->bind_param("isd", $user_id, $bill_type, $amount);

    if ($stmt->execute()) {
        $success = "✅ Bill uploaded successfully!";
    } else {
        $error = "❌ Error uploading bill.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Upload Bill</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-box">
  <h2>Upload Bill</h2>
  <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
  <form method="POST">
    <select name="bill_type" required>
      <option value="">-- Select Bill Type --</option>
      <option value="Water">Water</option>
      <option value="Electricity">Electricity</option>
      <option value="Gas">Gas</option>
      <option value="Internet">Internet</option>
    </select><br>
    <input type="number" step="0.01" name="amount" placeholder="Bill Amount" required><br>
    <button type="submit">Upload</button>
  </form>
  <p><a href="index.php">⬅ Back to Dashboard</a></p>
</div>
</body>
</html>
