<?php
session_start();
include('include/config.php');

// Redirect if not logged in as admin
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
    exit;
}

date_default_timezone_set('Asia/Kathmandu'); // Set according to your local time
$currentTime = date('d-m-Y h:i:s A', time());

// Delete product if requested
if (isset($_GET['del']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($con, "DELETE FROM users WHERE id = '$id'");

    $_SESSION['delmsg'] = "User deleted successfully!";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Manage Users</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
    <link href="images/icons/css/font-awesome.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600" rel="stylesheet">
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
                            <h3>Manage Users</h3>
                        </div>
                        <div class="module-body table">

                            <?php if (isset($_SESSION['delmsg']) && $_SESSION['delmsg'] != "") { ?>
                                <div class="alert alert-error">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>Notice:</strong> <?php echo htmlentities($_SESSION['delmsg']); ?>
                                </div>
                                <?php $_SESSION['delmsg'] = ""; ?>
                            <?php } ?>

                            <br />

                            <table class="datatable-1 table table-bordered table-striped display" width="100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact No</th>
                                        <th>Address</th>
                                        <th>Shipping Address</th>
                                        <th>Billing Address</th>
                                        <th>Registered On</th>
                                        <th>Action</th> <!-- Add this -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = mysqli_query($con, "SELECT * FROM users");
                                    $cnt = 1;
                                    while ($row = mysqli_fetch_array($query)) {
                                        ?>
                                        <tr>
                                            <td><?php echo $cnt; ?></td>
                                            <td><?php echo htmlentities($row['name']); ?></td>
                                            <td><?php echo htmlentities($row['email']); ?></td>
                                            <td><?php echo htmlentities($row['contactno']); ?></td>
                                            <td><?php echo htmlentities($row['address']); ?></td>

                                            <td><?php echo htmlentities($row['shippingAddress'] . ', ' . $row['shippingCity'] . ', ' . $row['shippingState'] . '-' . $row['shippingPincode']); ?></td>
                                            <td><?php echo htmlentities($row['billingAddress'] . ', ' . $row['billingCity'] . ', ' . $row['billingState'] . '-' . $row['billingPincode']); ?></td>
                                            <td><?php echo htmlentities($row['regDate']); ?></td>
                                       <td>
    <a href="manage-users.php?id=<?php echo htmlentities($row['id']); ?>&del=delete"
       onClick="return confirm('Are you sure you want to delete this user?')"
       class="btn btn-sm btn-primary" title="Delete User">
        <i class="fa fa-trash"></i>
    </a>
</td>






                                        </tr>
                                        <?php $cnt++;
                                    } ?>
                                </tbody>
                            </table>

                        </div>
                    </div>

                </div><!-- /.content -->
            </div><!-- /.span9 -->

        </div>
    </div><!-- /.container -->
</div><!-- /.wrapper -->

<?php include('include/footer.php'); ?>

<!-- JavaScript -->
<script src="scripts/jquery-1.9.1.min.js"></script>
<script src="scripts/jquery-ui-1.10.1.custom.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="scripts/flot/jquery.flot.js"></script>
<script src="scripts/datatables/jquery.dataTables.js"></script>
<script>
    $(document).ready(function () {
        $('.datatable-1').dataTable();
        $('.dataTables_paginate').addClass("btn-group datatable-pagination");
        $('.dataTables_paginate > a').wrapInner('<span />');
        $('.dataTables_paginate > a:first-child').append('<i class="icon-chevron-left shaded"></i>');
        $('.dataTables_paginate > a:last-child').append('<i class="icon-chevron-right shaded"></i>');
    });
</script>

</body>
</html>
