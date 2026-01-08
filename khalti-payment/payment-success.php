<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Capture and clear the session message
$transactionMsg = $_SESSION['transaction_msg'] ?? '';
unset($_SESSION['transaction_msg']);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Payment Successful</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="container text-center mt-5">
  <div class="card bg-success text-white p-4 shadow">
    <h3>🎉 Payment Completed</h3>
    <p>Thank you for shopping with us!</p>
    <a href="../index.php" class="btn btn-light mt-3">Return to Home</a>
  </div>
</div>

<?php if ($transactionMsg): ?>
<script>
  // Wait for DOM to be ready
  document.addEventListener('DOMContentLoaded', function() {
    Swal.fire("Payment Successful", "Thank you for your order!", "success");
  });
</script>
<?php endif; ?>

</body>
</html>
