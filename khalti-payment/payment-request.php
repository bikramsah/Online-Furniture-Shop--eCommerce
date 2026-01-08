<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method');
}

// Validate required fields
$required = ['amount','order_name','order_id','name','email','phone'];
foreach ($required as $field){
    if(empty($_POST[$field])) {
        die("Missing field: $field");
    }
}

// Assign variables
$amount = (float) $_POST['amount'];
$order_id = $_POST['order_id'];
$order_name = $_POST['order_name'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

// Store for payment-response
$_SESSION['khalti_txn'] = [
    'order_id'   => $order_id,
    'user_id'    => $_SESSION['id'] ?? 0,
    'amount_rs'  => $amount,
    'phone'      => $phone,
    'email'      => $email,
];

// Prepare payload
$payload = [
    "return_url" => "http://localhost/Online-Furniture-Shop/khalti-payment/payment-response.php",
    "website_url" => "http://localhost/Online-Furniture-Shop/",
    "amount" => $amount * 100,
    "purchase_order_id" => $order_id,
    "purchase_order_name" => $order_name,
    "customer_info" => [
        "name" => $name,
        "email" => $email,
        "phone" => $phone
    ]
];

// Send to Khalti
$ch = curl_init('https://a.khalti.com/api/v2/epayment/initiate/');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: key live_secret_key_68791341fdd94846a146f0457ff7b455',
            'Content-Type: application/json',
        
    ],
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if(isset($data['payment_url'])){
    header('Location: '.$data['payment_url']);
    exit;
}

echo "<pre>Khalti error:\n";
print_r($data);
echo "</pre>";
