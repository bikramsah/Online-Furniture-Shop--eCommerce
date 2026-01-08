<?php
session_start();
include_once 'include/config.php';

if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
    exit;
}

$oid = intval($_GET['oid']);

// Handle form submission
if (isset($_POST['submit2'])) {
    $status = $_POST['status'];
    $remark = $_POST['remark'];

    // Insert into history table
    mysqli_query($con, "INSERT INTO ordertrackhistory(orderId, status, remark) VALUES('$oid', '$status', '$remark')");

    // Update main order table
    mysqli_query($con, "UPDATE orders SET orderStatus='$status' WHERE id='$oid'");

    echo "<script>alert('Order updated successfully!');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Order</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="anuj.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { margin-left: 30px; max-width: 800px; }
        .title { font-size: 20px; font-weight: bold; color: #333; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px; vertical-align: top; }
        .label { font-weight: bold; width: 180px; }
        hr { margin: 20px 0; }
        select, textarea, input[type="submit"] {
            padding: 6px;
            font-size: 14px;
        }
        textarea { width: 100%; }
        .btn { margin-right: 10px; }
    </style>
    <script type="text/javascript">
        function f2() { window.close(); }
        function f3() { window.print(); }
    </script>
</head>
<body>
<div class="container">
    <form method="post">
        <div class="title">Update Order</div>

        <table>
            <tr>
                <td class="label">Order ID:</td>
                <td><?php echo $oid; ?></td>
            </tr>

            <?php
            $ret = mysqli_query($con, "SELECT * FROM ordertrackhistory WHERE orderId='$oid'");
            while ($row = mysqli_fetch_array($ret)) {
                echo '
                <tr>
                    <td class="label">At Date:</td>
                    <td>' . htmlentities($row['postingDate']) . '</td>
                </tr>
                <tr>
                    <td class="label">Status:</td>
                    <td>' . htmlentities($row['status']) . '</td>
                </tr>
                <tr>
                    <td class="label">Remark:</td>
                    <td>' . htmlentities($row['remark']) . '</td>
                </tr>
                <tr><td colspan="2"><hr /></td></tr>';
            }

            // Check current order status
            $statusDelivered = 'Delivered';
            $res = mysqli_query($con, "SELECT orderStatus FROM orders WHERE id='$oid'");
            $currentStatus = mysqli_fetch_assoc($res)['orderStatus'] ?? '';

            if ($currentStatus === $statusDelivered) {
                echo '<tr><td colspan="2"><b>Product already delivered.</b></td></tr>';
            } else {
            ?>

            <tr>
                <td class="label">Status:</td>
                <td>
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="In Process">In Process</option>
                        <option value="Delivered">Delivered</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td class="label">Remark:</td>
                <td><textarea name="remark" rows="5" required></textarea></td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <input class="btn" type="submit" name="submit2" value="Update" />
                    <input class="btn" type="button" value="Close this Window" onclick="return f2();" />
                </td>
            </tr>
            <?php } ?>
        </table>
    </form>
</div>
</body>
</html>
