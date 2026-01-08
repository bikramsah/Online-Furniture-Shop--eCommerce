<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once('../includes/config.php'); // your DB connection ($con)

if (empty($_GET['pidx'])) {
    die('Missing PIDX parameter');
}

$pidx = $_GET['pidx'];

// Try to get order info from session first
$order = $_SESSION['khalti_txn'] ?? null;

// Or get from GET parameters if session missing
if (!$order && isset($_GET['amount'], $_GET['purchase_order_id'])) {
    $order = [
        'user_id' => $_SESSION['user_id'] ?? 0,
        'order_id' => (int)$_GET['purchase_order_id'],
        'amount' => (int)$_GET['amount']
    ];
}

if (!$order) {
    die('Order information missing');
}

// Unset session transaction data to avoid re-use
unset($_SESSION['khalti_txn']);

// Verify payment with Khalti API
$verifyPayload = json_encode(['pidx' => $pidx]);

$ch = curl_init('https://a.khalti.com/api/v2/epayment/lookup/');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: key live_secret_key_68791341fdd94846a146f0457ff7b455',  // Your secret key here
        'Content-Type: application/json',
    ],
    CURLOPT_POSTFIELDS => $verifyPayload,
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    die('Curl error: ' . curl_error($ch));
}
curl_close($ch);

if (!$response) {
    die('No response from Khalti verify API');
}

$khaltiData = json_decode($response, true);
$status = $khaltiData['status'] ?? 'Unknown';

$fullJson = json_encode($khaltiData);

if ($status === 'Completed') {
    // Insert or update khalti_transactions
    $stmt = $con->prepare("INSERT INTO khalti_transactions 
        (orderId, pidx, status, amount, mobile, email, response_json, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE
        status=VALUES(status), amount=VALUES(amount), mobile=VALUES(mobile), email=VALUES(email), response_json=VALUES(response_json), created_at=NOW()");

    if (!$stmt) {
        die("Prepare failed (khalti_transactions): " . $con->error);
    }

    $orderId = $order['order_id'];
    $amount = (int)($khaltiData['total_amount'] ?? $order['amount']);
    $mobile = $khaltiData['mobile'] ?? '';
    $email = $khaltiData['email'] ?? '';

    $stmt->bind_param('sssssss', $orderId, $pidx, $status, $amount, $mobile, $email, $fullJson);

    if (!$stmt->execute()) {
        die("Execute failed (khalti_transactions): " . $stmt->error);
    }
    $stmt->close();

    // Verify that order exists in orders table
    $stmtCheck = $con->prepare("SELECT id FROM orders WHERE id = ? AND userId = ?");
    if (!$stmtCheck) {
        die("Prepare failed (order check): " . $con->error);
    }
    $userId = $order['user_id'];
    $stmtCheck->bind_param("ii", $orderId, $userId);
    $stmtCheck->execute();
    $stmtCheck->store_result();

    if ($stmtCheck->num_rows === 0) {
    // Instead of dying, log a warning and continue
    file_put_contents('debug.log', "Warning: Order not found or does not belong to user. orderId=$orderId, userId=$userId\n", FILE_APPEND);
    // continue without dying
}

    $stmtCheck->close();

    // Update orders table payment info
  // Update orders table payment info
$orderId = $order['order_id'];
$userId = $order['user_id'];

// DEBUG: Log values
file_put_contents('debug.log', "Updating orderId=$orderId for userId=$userId\n", FILE_APPEND);

// Confirm both IDs are valid
if (!$orderId || !$userId) {
    file_put_contents('debug.log', "Missing orderId or userId\n", FILE_APPEND);
    die("Invalid order or user ID");
}

$paymentMethod = 'Khalti';
$txnId = $pidx;
$paymentStatus = 'Paid';
$orderStatus = 'Confirmed';

// ✅ Correct 6-parameter update
$stmt2 = $con->prepare("UPDATE orders SET paymentMethod = ?, txnId = ?, paymentStatus = ?, orderStatus = ? WHERE id = ? AND userId = ?");
if (!$stmt2) {
    file_put_contents('debug.log', "Prepare failed (orders update): " . $con->error . "\n", FILE_APPEND);
    die("Prepare failed: " . $con->error);
}

$stmt2->bind_param('ssssii', $paymentMethod, $txnId, $paymentStatus, $orderStatus, $orderId, $userId);

if (!$stmt2->execute()) {
    file_put_contents('debug.log', "Execute failed (orders update): " . $stmt2->error . "\n", FILE_APPEND);
    die("Execute failed: " . $stmt2->error);
} elseif ($stmt2->affected_rows === 0) {
    file_put_contents('debug.log', "No rows updated. Check if orderId=$orderId and userId=$userId exist.\n", FILE_APPEND);
    // DO NOT die here, just continue
} else {
    file_put_contents('debug.log', "✅ Order updated successfully: orderId=$orderId, userId=$userId\n", FILE_APPEND);
}

    // Insert into orders table if not already done

    // Insert order items
  // Check if order exists before inserting items
$stmtOrderExists = $con->prepare("SELECT id FROM orders WHERE id = ?");
$stmtOrderExists->bind_param("i", $orderId);
$stmtOrderExists->execute();
$stmtOrderExists->store_result();

if ($stmtOrderExists->num_rows === 0) {
    // Order doesn't exist, skip inserting order items or handle error
    file_put_contents('debug.log', "Cannot insert order items. Order ID $orderId not found.\n", FILE_APPEND);
} else {
    // Order exists, proceed with inserting order items
    if (!empty($_SESSION['cart'])) {
        $stmt3 = $con->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        if (!$stmt3) {
            die("Prepare failed (order_items insert): " . $con->error);
        }
        foreach ($_SESSION['cart'] as $productId => $item) {
            $qty = $item['quantity'];
            $price = $item['price'];

            $stmt3->bind_param("iiid", $orderId, $productId, $qty, $price);

            if (!$stmt3->execute()) {
                die("Execute failed (order_items insert): " . $stmt3->error);
            }
        }
        $stmt3->close();
    }
}

$stmtOrderExists->close();


    // Clear cart session
    unset($_SESSION['cart']);

    $_SESSION['transaction_msg'] = '<script>Swal.fire("Payment Successful", "Thank you for your order!", "success")</script>';

    // Redirect success page
    header('Location: ./payment-success.php');
    exit();

} else {
    // Payment failed or incomplete
    $_SESSION['transaction_msg'] = '<script>Swal.fire("Payment Failed", "Payment not completed.", "error")</script>';

    // Redirect back to checkout
    header('Location: ../index.php');
    exit();
}
?>

