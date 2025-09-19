<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("No bill selected.");
}

$bill_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch bill details
$stmt = $conn->prepare("SELECT * FROM bills WHERE id=? AND user_id=? AND status='unpaid'");
$stmt->bind_param("ii", $bill_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$bill = $result->fetch_assoc();

if (!$bill) {
    die("❌ Invalid bill or already paid.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $method = $_POST['payment_method'];
    $details = "";

    if ($method === "UPI") {
        $details = "UPI ID: " . $_POST['upi_id'];
    } elseif ($method === "Card") {
        $details = "Card Ending: " . substr($_POST['card_number'], -4);
    } elseif ($method === "NetBanking") {
        $details = "Bank: " . $_POST['bank_name'];
    }

    // Simulate payment success
    $stmt = $conn->prepare("UPDATE bills SET status='paid' WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $bill_id, $user_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "✅ Payment successful via $method ($details)";
        header("Location: index.php");
        exit;
    } else {
        $error = "❌ Payment failed.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Pay Bill</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .payment-box {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
      width: 500px;
      margin: 50px auto;
    }
    .payment-box h2 {
      color: #007bff;
      margin-bottom: 20px;
    }
    .form-group {
      margin: 12px 0;
      text-align: left;
    }
    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
    }
    input, select {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ddd;
    }
    button {
      margin-top: 20px;
      width: 100%;
      padding: 12px;
      font-size: 16px;
      border-radius: 8px;
    }
    .hidden { display: none; }
  </style>
</head>
<body>
<div class="payment-box">
  <h2>Pay Bill</h2>
  <p><b>Bill Type:</b> <?php echo $bill['bill_type']; ?></p>
  <p><b>Amount:</b> ₹<?php echo $bill['amount']; ?></p>
  
  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

  <form method="POST" id="paymentForm">
    <div class="form-group">
      <label for="payment_method">Select Payment Method</label>
      <select name="payment_method" id="payment_method" required>
        <option value="">-- Choose --</option>
        <option value="Card">Credit/Debit Card</option>
        <option value="UPI">UPI</option>
        <option value="NetBanking">Net Banking</option>
      </select>
    </div>

    <!-- Card Fields -->
    <div id="cardFields" class="hidden">
      <div class="form-group">
        <label>Card Number</label>
        <input type="text" name="card_number" maxlength="16" placeholder="1234 5678 9012 3456">
      </div>
      <div class="form-group">
        <label>Expiry (MM/YY)</label>
        <input type="text" name="expiry" placeholder="MM/YY">
      </div>
      <div class="form-group">
        <label>CVV</label>
        <input type="password" name="cvv" maxlength="3" placeholder="123">
      </div>
    </div>

    <!-- UPI Fields -->
    <div id="upiFields" class="hidden">
      <div class="form-group">
        <label>UPI ID</label>
        <input type="text" name="upi_id" placeholder="example@upi">
      </div>
    </div>

    <!-- Net Banking Fields -->
    <div id="netbankingFields" class="hidden">
      <div class="form-group">
        <label>Bank Name</label>
        <input type="text" name="bank_name" placeholder="HDFC, ICICI, SBI...">
      </div>
    </div>

    <button type="submit">Pay ₹<?php echo $bill['amount']; ?></button>
  </form>
  <p style="margin-top:15px;"><a href="index.php">⬅ Back to Dashboard</a></p>
</div>

<script>
  const paymentSelect = document.getElementById("payment_method");
  const cardFields = document.getElementById("cardFields");
  const upiFields = document.getElementById("upiFields");
  const netbankingFields = document.getElementById("netbankingFields");

  paymentSelect.addEventListener("change", function() {
    cardFields.classList.add("hidden");
    upiFields.classList.add("hidden");
    netbankingFields.classList.add("hidden");

    if (this.value === "Card") cardFields.classList.remove("hidden");
    else if (this.value === "UPI") upiFields.classList.remove("hidden");
    else if (this.value === "NetBanking") netbankingFields.classList.remove("hidden");
  });
</script>
</body>
</html>
