<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
// ... rest of your code

if (!strlen($_SESSION['login'])) {
    header('Location: login.php');
    exit();
}

include('includes/config.php');
$orderedProducts = [];
if (isset($_SESSION['id'])) {
    $uid = $_SESSION['id'];
    $prodQuery = mysqli_query($con, "SELECT DISTINCT p.id, p.productName FROM orders o JOIN products p ON o.productId = p.id WHERE o.userId = '$uid' AND o.paymentMethod IS NOT NULL");

    while ($row = mysqli_fetch_assoc($prodQuery)) {
        $orderedProducts[] = $row;
    }
}


// Fetch user details from the users table
$userData = [];

if (isset($_SESSION['id'])) {
    $uid = $_SESSION['id'];
    $result = mysqli_query($con, "SELECT name, email, contactno, address FROM users WHERE id = '$uid'");

    if ($row = mysqli_fetch_assoc($result)) {
        $userData = $row;
    }
}


// Initialize variables for form submission
if (isset($_POST['submit'])) {
    // Use user data for these fields regardless of form input to prevent spoofing
    $name = $userData['name'] ?? '';
    $email = $userData['email'] ?? '';
    $phone = $userData['contactno'] ?? '';
    $address = $userData['address'] ?? '';

    // Use POST for product and issue
    $product = mysqli_real_escape_string($con, $_POST['product']);
    $issue = mysqli_real_escape_string($con, $_POST['issue']);

    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($product) || empty($issue)) {
        $error = "All fields are required.";
    } else {
        $query = "INSERT INTO repairs (name, email, phone, address, product, issue_description, created_at) 
                  VALUES ('$name', '$email', '$phone', '$address', '$product', '$issue', NOW())";
        if (mysqli_query($con, $query)) {
            $success = "Your repair request has been submitted successfully.";
            $_POST = array(); // Clear form values for product and issue
        } else {
            $error = "Something went wrong. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Repair & Maintenance Request</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <style>
        body { padding-top: 50px; }
        .container { max-width: 600px; }
        ul.repair-history { list-style-type: none; padding-left: 0; }
        ul.repair-history li { border: 1px solid #ddd; padding: 10px; margin-bottom: 8px; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Repair & Maintenance Request</h2>

    <?php if (isset($error)) { ?>
        <div class="alert alert-danger" id="errorMsg"><?php echo $error; ?></div>
    <?php } ?>

    <?php if (isset($success)) { ?>
        <div class="alert alert-success" id="successMsg"><?php echo $success; ?></div>
    <?php } ?>

    <form method="post" action="repair.php">
        <div class="form-group">
            <label for="name">Name <span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="name" name="name" required readonly
                   value="<?php echo htmlentities($userData['name'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="email">Email <span style="color:red;">*</span></label>
            <input type="email" class="form-control" id="email" name="email" required readonly
                   value="<?php echo htmlentities($userData['email'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="phone">Phone <span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="phone" name="phone" required readonly
                   value="<?php echo htmlentities($userData['contactno'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="address">Address <span style="color:red;">*</span></label>
            <textarea class="form-control" id="address" name="address" rows="2" required readonly><?php
                echo htmlentities($userData['address'] ?? '');
            ?></textarea>
        </div>

       <div class="form-group">
    <label for="product">Select a Furniture Product from your orders <span style="color:red;">*</span></label>
    <select class="form-control" id="product" name="product" required>
        <option value="">-- Select a product --</option>
        <?php foreach ($orderedProducts as $prod): ?>
            <option value="<?php echo htmlentities($prod['productName']); ?>"
                <?php if (isset($_POST['product']) && $_POST['product'] == $prod['productName']) echo 'selected'; ?>>
                <?php echo htmlentities($prod['productName']); ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>


        <div class="form-group">
            <label for="issue">Describe the Issue <span style="color:red;">*</span></label>
            <textarea class="form-control" id="issue" name="issue" rows="5" required><?php
                echo isset($_POST['issue']) ? htmlentities($_POST['issue']) : '';
            ?></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Send Request</button>
    </form>

    <hr>

    <h3>Your Previous Repair Requests</h3>
    <?php
    if (!empty($userData['email'])) {
        $email = $userData['email'];
        $repairResult = mysqli_query($con, "SELECT * FROM repairs WHERE email = '$email' ORDER BY created_at DESC");

        if (mysqli_num_rows($repairResult) > 0) {
            echo '<ul class="repair-history">';
            while ($repair = mysqli_fetch_assoc($repairResult)) {
                echo '<li>';
                echo '<strong>Product:</strong> ' . htmlentities($repair['product']) . '<br>';
                echo '<strong>Issue:</strong> ' . htmlentities($repair['issue_description']) . '<br>';
                echo '<strong>Date:</strong> ' . htmlentities($repair['created_at']);
                echo '</li>';
            }
            echo '</ul>';
        } else {
            echo '<p>No previous repair requests found.</p>';
        }
    }
    ?>
</div>

<script src="assets/js/jquery-1.11.1.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script>
    // Auto-clear success and error messages after 10 seconds
    setTimeout(function () {
        const successMsg = document.getElementById('successMsg');
        if (successMsg) successMsg.style.display = 'none';

        const errorMsg = document.getElementById('errorMsg');
        if (errorMsg) errorMsg.style.display = 'none';
    }, 10000);
</script>
</body>
</html>
