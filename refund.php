<?php
session_start();
include "connection.php";

$orderId = $_GET['order_id'] ?? ($_SESSION['order_id'] ?? '');

if (empty($orderId)) {
    echo "❌ Invalid request. Order ID missing.";
    exit;
}

// orders table से refund details निकालें
$res = mysqli_query($conn, "SELECT payment_status, refund_status, refund_id, total_amount, updated_at 
                            FROM orders WHERE order_id='".mysqli_real_escape_string($conn, $orderId)."' LIMIT 1");

$order = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Refund Processed</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9f9f9;
    }
    .refund-box {
      max-width: 600px;
      margin: 60px auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 12px rgba(0,0,0,0.1);
      text-align: center;
    }
    .refund-icon {
      font-size: 60px;
      color: #dc3545;
      margin-bottom: 20px;
    }
    .refund-details {
      text-align: left;
      margin-top: 20px;
    }
  </style>
</head>
<body>

<div class="refund-box">
  <div class="refund-icon">💳</div>
  <h2 class="text-danger">Refund Initiated</h2>
  <p>We’re sorry! Your card could not be approved.<br>
     Don’t worry, your payment has been refunded.</p>

  <div class="refund-details">
    <p><strong>Payment Status:</strong> 
      <?php echo htmlspecialchars($order['payment_status'] ?? 'N/A'); ?>
    </p>
    <p><strong>Refund Status:</strong> 
      <?php echo htmlspecialchars($order['refund_status'] ?? 'N/A'); ?>
    </p>
    <p><strong>Refund ID:</strong> 
      <?php echo htmlspecialchars($order['refund_id'] ?? 'N/A'); ?>
    </p>
    <p><strong>Amount Refunded:</strong> 
      <?php echo htmlspecialchars($order['order_amount'] ?? '0'); ?>
    </p>
    <p><strong>Updated At:</strong> 
      <?php echo htmlspecialchars($order['updated_at'] ?? ''); ?>
    </p>
    <p><strong>Note:</strong> Amount will reflect in your bank account within 5–7 working days.</p>
  </div>

  <a href="index.php" class="btn btn-primary mt-3">Back to Home</a>
</div>

</body>
</html>

