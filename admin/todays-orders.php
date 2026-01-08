<?php
session_start();
include('include/config.php');

if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
    exit;
}

date_default_timezone_set('Asia/Kathmandu');

$from = date('Y-m-d') . " 00:00:00";
$to   = date('Y-m-d') . " 23:59:59";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin | Today’s Orders</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap & Theme CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap-responsive.min.css">
    <link rel="stylesheet" href="css/theme.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600">

    <!-- DataTables -->
    <link rel="stylesheet" href="scripts/datatables/jquery.dataTables.css">
</head>
<body>

<?php include('include/header.php'); ?>

<div class="wrapper">
    <div class="container">
        <div class="row">
            <?php include('include/sidebar.php'); ?>

            <div class="span9">
                <div class="content">

                    <div class="module">
                        <div class="module-head">
                            <h3>Today’s Orders (<?php echo date('Y-m-d'); ?>)</h3>
                        </div>

                        <div class="module-body table" style="overflow-x: auto;">
                            <table class="datatable-1 table table-bordered table-striped display" style="min-width: 10px;">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email / Contact</th>
                                        <th>Shipping Address</th>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Amount (Rs.)</th>
                                        <th>Pay Method</th>
                                        <th>Order ID</th>
                                        <th>PIDX</th>
                                        <th>Order Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
<?php
$q = mysqli_query($con, "
    SELECT
        u.name            AS username,
        u.email           AS useremail,
        u.contactno       AS usercontact,
        u.shippingAddress AS shippingaddress,
        u.shippingCity    AS shippingcity,
        u.shippingState   AS shippingstate,
        u.shippingPincode AS shippingpincode,
        p.productName     AS productname,
        p.productPrice    AS productprice,
        p.shippingCharge  AS shippingcharge,
        o.quantity,
        o.orderDate,
        o.id,
        o.paymentMethod,
        o.paymentStatus,
        kt.status         AS khalti_status,
        kt.pidx           AS khalti_pidx,
        kt.orderId        AS khalti_order_id
    FROM   orders            o
    JOIN   users             u  ON o.userId    = u.id
    JOIN   products          p  ON o.productId = p.id
    LEFT  JOIN khalti_transactions kt ON kt.orderId = o.id
    WHERE  o.orderDate BETWEEN '$from' AND '$to'
    ORDER  BY o.orderDate DESC
");

$cnt = 1;
while ($row = mysqli_fetch_assoc($q)) {
    $amount = $row['quantity'] * $row['productprice'] + $row['shippingcharge'];

    $payMethod = $row['paymentMethod'] ?: '––';
    $payStatus = ($payMethod === 'Khalti')
        ? ($row['khalti_status'] ?: 'Unverified')
        : ($row['paymentStatus'] ?: '––');

    $pidx = $row['khalti_pidx'] ?: '––';
    $orderId = $row['khalti_order_id'] ?: '––';
?>
<tr>
    <td><?php echo $cnt++; ?></td>
    <td><?php echo htmlentities($row['username']); ?></td>
    <td><?php echo htmlentities($row['useremail']) . ' / ' . htmlentities($row['usercontact']); ?></td>
    <td>
        <?php 
            $address = [];
            if (!empty($row['shippingaddress'])) $address[] = $row['shippingaddress'];
            if (!empty($row['shippingcity'])) $address[] = $row['shippingcity'];
            if (!empty($row['shippingstate'])) $address[] = $row['shippingstate'];
            $pincode = !empty($row['shippingpincode']) ? "– " . $row['shippingpincode'] : '';
            echo htmlentities(implode(', ', $address) . ' ' . $pincode);
        ?>
    </td>
    <td><?php echo htmlentities($row['productname']); ?></td>
    <td><?php echo htmlentities($row['quantity']); ?></td>
    <td><?php echo htmlentities($amount); ?></td>
    <td><?php echo htmlentities($payMethod); ?></td>
    <td><?php echo htmlentities($orderId); ?></td>
    <td><?php echo htmlentities($pidx); ?></td>
    <td><?php echo htmlentities($row['orderDate']); ?></td>
    <td>
        <a href="updateorder.php?oid=<?php echo htmlentities($row['id']); ?>" target="_blank" class="btn btn-sm btn-primary">
            <i class="fa fa-pen-to-square"></i>
        </a>
    </td>
</tr>
<?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div><!-- /.module -->

                </div><!-- /.content -->
            </div><!-- /.span9 -->
        </div>
    </div><!-- /.container -->
</div><!-- /.wrapper -->

<?php include('include/footer.php'); ?>

<!-- JS -->
<script src="scripts/jquery-1.9.1.min.js"></script>
<script src="scripts/datatables/jquery.dataTables.js"></script>
<script>
    $(function () {
        $('.datatable-1').dataTable();
    });
</script>
</body>
</html>
