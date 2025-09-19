<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM bills WHERE user_id=$user_id ORDER BY uploaded_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-box">
  <h2>Welcome, <?php echo $_SESSION['username']; ?> 🎉</h2>
  <p>Your uploaded bills:</p>
  <table border="1" width="100%" style="margin-top:10px;">
    <tr>
      <th>ID</th>
      <th>Bill Type</th>
      <th>Amount</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['bill_type']; ?></td>
        <td>₹<?php echo $row['amount']; ?></td>
        <td><?php echo ucfirst($row['status']); ?></td>
        <td>
          <?php if ($row['status'] == 'unpaid'): ?>
            <a href="pay_bill.php?id=<?php echo $row['id']; ?>">Pay Now</a>
          <?php else: ?>
            Paid ✅
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
  <br>
  <a href="upload_bill.php">➕ Upload New Bill</a> | 
  <a href="logout.php">🚪 Logout</a>
</div>
</body>
</html>
