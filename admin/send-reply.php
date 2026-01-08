<?php
session_start();
include('include/config.php');

if (isset($_POST['send'])) {
    $repairId = intval($_POST['repair_id']);
    $email = $_POST['email'];
    $message = mysqli_real_escape_string($con, $_POST['message']);

    // Get user name for personalization (optional)
    $userQuery = mysqli_query($con, "SELECT name FROM repairs WHERE id = '$repairId'");
    $userRow = mysqli_fetch_assoc($userQuery);
    $userName = $userRow['name'];

    // Email Subject & Headers
    $subject = "Response to Your Furniture Repair Request";
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/plain;charset=UTF-8" . "\r\n";
    $headers .= "From: support@yourdomain.com\r\n"; // Replace with your email
    $headers .= "Reply-To: support@yourdomain.com\r\n";

    // Compose full message
    $fullMessage = "Dear $userName,\n\n";
    $fullMessage .= "Thank you for submitting your repair request. Below is our response:\n\n";
    $fullMessage .= "$message\n\n";
    $fullMessage .= "If you have further questions, feel free to reach out.\n\n";
    $fullMessage .= "Best regards,\nYour Furniture Store Team";

    // Send Email
    if (mail($email, $subject, $fullMessage, $headers)) {
        $_SESSION['msg'] = "Reply has been sent successfully to $email.";
    } else {
        $_SESSION['msg'] = "❌ Failed to send the reply. Please check mail configuration.";
    }

    header("Location: repair-requests.php");
}
?>
