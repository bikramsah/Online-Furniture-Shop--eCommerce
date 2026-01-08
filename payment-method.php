<?php 
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login'])==0) {   
    header('location:login.php');
} else {

    if (isset($_POST['submit'])) {
        // Update orders if COD selected
        if ($_POST['paymethod'] === 'COD') {
            mysqli_query($con, "UPDATE orders SET paymentMethod='COD' WHERE userId='".$_SESSION['id']."' AND paymentMethod IS NULL");
            unset($_SESSION['cart']);
            header('location:order-history.php');
            exit();
        }
        // For Khalti, handled via JS
    }

    // Calculate grand total from cart
    $grandTotal = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $grandTotal += $item['price'] * $item['quantity'];
        }
    }
    if ($grandTotal == 0) $grandTotal = 1000;

   $shippingCharge = 0; // Shipping is free
// Do not add shipping to grandTotal


    // Get user details from DB
    $userId = $_SESSION['id'];
    $query = mysqli_query($con, "SELECT name, email, contactno FROM users WHERE id = '$userId' LIMIT 1");
    $userData = mysqli_fetch_assoc($query);

    $_SESSION['name'] = $userData['name'] ?? 'Babita Oli';
    $_SESSION['email'] = $userData['email'] ?? 'babitaoli900@gmail.com';
    $_SESSION['phone'] = $userData['contactno'] ?? '9800000000';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Online Furniture Shop | Payment Method</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/green.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.css">
    <link rel="stylesheet" href="assets/css/owl.transitions.css">
    <link rel="stylesheet" href="assets/css/lightbox.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/rateit.css">
    <link rel="stylesheet" href="assets/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="assets/css/config.css">
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,700' rel='stylesheet' type='text/css'>
    <link rel="shortcut icon" href="assets/images/npl.png">

    <style>
    .payment-option {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        border: 2px solid #ccc;
        border-radius: 8px;
        margin-bottom: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .payment-option:hover {
        border-color: #007bff;
        background-color: #f9f9f9;
    }
    .payment-option img {
        height: 40px;
        margin-right: 20px;
    }
    .payment-option input[type="radio"] {
        margin-right: 20px;
        transform: scale(1.4);
        cursor: pointer;
    }
    .btn-block {
        width: 100%;
        padding: 12px 0;
        font-size: 1.2rem;
    }
    </style>
</head>

<body class="cnt-home">
<header class="header-style-1">
    <?php include('includes/top-header.php'); ?>
    <?php include('includes/main-header.php'); ?>
    <?php include('includes/menu-bar.php'); ?>
</header>

<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="home.html">Home</a></li>
                <li class='active'>Payment Method</li>
            </ul>
        </div>
    </div>
</div>

<div class="body-content outer-top-bd">
    <div class="container">
        <div class="checkout-box faq-page inner-bottom-sm">
            <div class="row">
                <div class="col-md-12">
                    <h2>Choose Payment Method</h2>
                    <div class="panel-group checkout-steps" id="accordion">
                        <div class="panel panel-default checkout-step-01">
                            <div class="panel-heading">
                                <h4 class="unicase-checkout-title">
                                    <a data-toggle="collapse" class="" data-parent="#accordion" href="#collapseOne">
                                        Select your Payment Method
                                    </a>
                                </h4>
                            </div>

                            <div id="collapseOne" class="panel-collapse collapse in">
                                <div class="panel-body">

                                 

                                    <form id="paymentForm" method="post" action="">
                                        <!-- COD Option -->
                                        <label class="payment-option" for="codOption">
                                            <input type="radio" id="codOption" name="paymethod" value="COD" checked>
                                            <img src="assets/images/cod.png" alt="Cash on Delivery">
                                            <span>Cash on Delivery (COD)</span>
                                        </label>

                                        <!-- Khalti Option -->
                                        <!-- Khalti Option -->
<label class="payment-option" for="khaltiOption">
    <input type="radio" id="khaltiOption" name="paymethod" value="Khalti">
    <img src="assets/images/khalti.png" alt="Khalti Wallet">
    <span>Khalti Digital Wallet</span><br>
    <small style="color: green; margin-left: 60px;">Shipping Charge: Free on Khalti payment</small>
</label>


                                        <!-- Hidden Fields -->
                                        <input type="hidden" name="amount" value="<?= $grandTotal ?>">
                                        <input type="hidden" name="order_name" value="Furniture Order">
                                        <input type="hidden" name="order_id" value="<?= uniqid('ORDER_') ?>">
                                        <input type="hidden" name="name" value="<?= htmlentities($_SESSION['name']) ?>">
                                        <input type="hidden" name="email" value="<?= htmlentities($_SESSION['email']) ?>">
                                        <input type="hidden" name="phone" value="<?= htmlentities($_SESSION['phone'] ?? '') ?>">

                                        <input type="submit" name="submit" value="Place Order" class="btn btn-primary btn-block">
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div><!-- checkout-steps -->
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<!-- Scripts -->
<script src="assets/js/jquery-1.11.1.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/scripts.js"></script>

<script>
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    const selected = document.querySelector('input[name="paymethod"]:checked').value;

    if (selected === 'Khalti') {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);

        const tempForm = document.createElement("form");
        tempForm.method = "POST";
        tempForm.action = "khalti-payment/payment-request.php";

        for (const pair of formData.entries()) {
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = pair[0];
            input.value = pair[1];
            tempForm.appendChild(input);
        }

        document.body.appendChild(tempForm);
        tempForm.submit();
    }
});
</script>

</body>
</html>

<?php } ?>
