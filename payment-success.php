<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Payment Successful</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body>

<div class="container mt-5">

  <?php if (!empty($_SESSION['transaction_msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?php 
      echo $_SESSION['transaction_msg']; 
      unset($_SESSION['transaction_msg']); 
      ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="card bg-success text-white p-4 shadow text-center">
    <h3>🎉 Payment Completed</h3>
    <p>Thank you for shopping with us!</p>
    <a href="../index.php" class="btn btn-light mt-3">Return to Home</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
