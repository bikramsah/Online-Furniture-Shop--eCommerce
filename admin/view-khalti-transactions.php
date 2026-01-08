<?php
/*--------------------------------------------------------------------
|  view-khalti-transactions.php
|  Shows every Khalti payment recorded in `khalti_transactions`
*-------------------------------------------------------------------*/
session_start();
include('include/config.php');          // DB connection ($con)
if (strlen($_SESSION['alogin']) == 0) { // security: only admins
    header('location:index.php');
    exit;
}

date_default_timezone_set('Asia/Kathmandu');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin | Khalti Transactions</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS  (same stack you already use) -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap-responsive.min.css">
    <link rel="stylesheet" href="css/theme.css">
    <link rel="stylesheet" href="images/icons/css/font-awesome.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600">

    <!-- DataTables (makes the table searchable & pageable) -->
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
                            <h3>Khalti Payment Transactions</h3>
                        </div>

                        <div class="module-body table">
                            <table class="datatable-1 table table-bordered table-striped table-responsive">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Order&nbsp;ID</th>
                                        <th>PIDX</th>
                                        <th>Status</th>
                                        <th>Amount&nbsp;(Rs.)</th>
                                        <th>Email / Contact</th>

                                        <th>Date&nbsp;&amp;&nbsp;Time</th>
                                        <th>Raw&nbsp;JSON</th>
                                    </tr>
                                </thead>
                                <tbody>
<?php
/*---------------------------------------------------------------
|  Pull every row, latest first
|  Amount is stored in paisa (if you used the standard example)
|  so we divide by 100.  Remove “/100” if you already store rupees.
----------------------------------------------------------------*/
$q = mysqli_query($con,
        "SELECT * FROM khalti_transactions ORDER BY created_at DESC");

$cnt = 1;
while ($row = mysqli_fetch_assoc($q)) {
    $amountRs = $row['amount'] / 100;      // comment out if not needed
    ?>
    <tr>
        <td><?= $cnt++; ?></td>
        <td><?= htmlentities($row['orderId']); ?></td>
        <td><?= htmlentities($row['pidx']); ?></td>
        <td><?= htmlentities($row['status'] ?: '—'); ?></td>
        <td><?= htmlentities(number_format($amountRs, 2)); ?></td>
       <td><?= htmlentities($row['email'] . ' / ' . $row['mobile']); ?></td>

        <td><?= htmlentities($row['created_at']); ?></td>
        <td>
            <?php if ($row['response_json']) { ?>
                <a href="#"
                   onclick="alert(<?= json_encode($row['response_json']); ?>); return false;">
                   View
                </a>
            <?php } else { echo '—'; } ?>
        </td>
    </tr>
<?php } ?>
                                </tbody>
                            </table>
                        </div><!-- /.module-body -->
                    </div><!-- /.module -->

                </div><!-- /.content -->
            </div><!-- /.span9 -->
        </div>
    </div><!-- /.container -->
</div><!-- /.wrapper -->

<?php include('include/footer.php'); ?>

<!-- JS  -->
<script src="scripts/jquery-1.9.1.min.js"></script>
<script src="scripts/datatables/jquery.dataTables.js"></script>
<script>
    $(function () {
        $('.datatable-1').dataTable({
            "pageLength": 25,
            "order": [[ 0, "asc" ]]
        });
    });
</script>
</body>
</html>
