<?php
session_start();

// You can pull this from the session/cart/db
$grandTotal = 1500;
$order_id   = uniqid('ORDER_');

// Assuming user is logged in and info is saved
$_SESSION['name']  = 'Bikram Sah';
$_SESSION['email'] = 'info@sahbikram.com.np';
$_SESSION['phone'] = '9847203236';

$name  = $_SESSION['name'];
$email = $_SESSION['email'];
$phone = $_SESSION['phone'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Choose Payment Method</title>
</head>
<body>
    <h2>Choose Your Payment Method</h2>
    <form method="post" action="khalti-payment/payment-request.php">
        <label>
            <input type="radio" name="paymethod" value="COD" checked>
            Cash on Delivery
        </label><br><br>

        <label>
            <input type="radio" name="paymethod" value="Khalti">
            Pay with Khalti Wallet
        </label><br><br>

        <!-- Hidden fields -->
        <input type="hidden" name="amount" value="<?= $grandTotal ?>">
        <input type="hidden" name="order_name" value="Furniture Order">
        <input type="hidden" name="order_id" value="<?= $order_id ?>">
        <input type="hidden" name="name" value="<?= htmlentities($name) ?>">
        <input type="hidden" name="email" value="<?= htmlentities($email) ?>">
        <input type="hidden" name="phone" value="<?= htmlentities($phone) ?>">

        <input type="submit" name="submit" value="Place Order">
    </form>
</body>
</html>
