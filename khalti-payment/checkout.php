<?php
session_start();

// Set fallback session values if not already set
$_SESSION['name'] = $_SESSION['name'] ?? 'Bikram Sah';
$_SESSION['email'] = $_SESSION['email'] ?? 'info@sahbikram.com.np';
$_SESSION['phone'] = $_SESSION['phone'] ?? '9847203236';

// Set amount (you can use cart logic)
$grandTotal = 1000;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Khalti</title>
</head>
<body>
    <h2>Checkout</h2>

    <!-- ✅ Debug session values -->
    <pre>
Name: <?= $_SESSION['name'] ?>
Email: <?= $_SESSION['email'] ?>
Phone: <?= $_SESSION['phone'] ?>
    </pre>

    <form id="paymentForm" method="POST">
        <label>Amount:</label>
        <input type="number" name="amount" value="<?= $grandTotal ?>" required><br><br>

        <label>Order ID:</label>
        <input type="text" name="order_id" value="<?= uniqid('ORDER_') ?>" required><br><br>

        <label>Order Name:</label>
        <input type="text" name="order_name" value="Furniture Order" required><br><br>

        <input type="hidden" name="name" value="<?= htmlspecialchars($_SESSION['name']) ?>">
        <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['email']) ?>">
        <input type="hidden" name="phone" value="<?= htmlspecialchars($_SESSION['phone']) ?>">

        <label><input type="radio" name="paymethod" value="COD" checked> Cash on Delivery</label><br>
        <label><input type="radio" name="paymethod" value="Khalti"> Khalti</label><br><br>

        <button type="submit">Place Order</button>
    </form>

    <script>
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        const selected = document.querySelector('input[name="paymethod"]:checked').value;

        if (selected === 'Khalti') {
            e.preventDefault();
            const formData = new FormData(this);
            const tempForm = document.createElement('form');
            tempForm.method = 'POST';
            tempForm.action = 'khalti-payment/payment-request.php';

            for (const [key, value] of formData.entries()) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                tempForm.appendChild(input);
            }

            document.body.appendChild(tempForm);
            tempForm.submit();
        }
    });
    </script>
</body>
</html>
