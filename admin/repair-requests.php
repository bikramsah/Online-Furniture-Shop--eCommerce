<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0) { 
    header('location:index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta charset="UTF-8">
    <title>Admin | Repair Requests</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap-responsive.min.css">
    <link rel="stylesheet" href="css/theme.css">
    <link rel="stylesheet" href="images/icons/css/font-awesome.css">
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
                            <h3>Repair & Maintenance Requests</h3>
                        </div>
                        <div class="module-body" style="overflow-x: auto;">
    <table class="table table-bordered table-striped table-responsive">
        <thead class="thead-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email / Contact</th>
                <th>Address</th>
                <th>Product</th>
                <th>Issue</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $query = mysqli_query($con, "SELECT * FROM repairs ORDER BY created_at DESC");
            $cnt = 1;
            while($row = mysqli_fetch_array($query)): ?>
                <tr>
                    <td><?= htmlentities($cnt); ?></td>
                    <td><?= htmlentities($row['name']); ?></td>
                    <td><?= htmlentities($row['email']) . '<br>' . htmlentities($row['phone']); ?></td>
                    <td><?= htmlentities($row['address']); ?></td>
                    <td><?= htmlentities($row['product']); ?></td>
                    <td><?= htmlentities($row['issue_description']); ?></td>
                    <td><?= htmlentities($row['created_at']); ?></td>
                    <td>
                        <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#replyModal<?= $row['id']; ?>">Reply</button>
                    </td>
                </tr>

                <!-- Modal -->
                <div id="replyModal<?= $row['id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="replyModalLabel<?= $row['id']; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <form method="post" action="send-reply.php">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="replyModalLabel<?= $row['id']; ?>">Reply to <?= htmlentities($row['name']); ?></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="repair_id" value="<?= htmlentities($row['id']); ?>">
                                    <input type="hidden" name="email" value="<?= htmlentities($row['email']); ?>">
                                    <textarea name="message" class="form-control" rows="5" placeholder="Type your reply here..." required></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-primary" type="submit" name="send">Send Reply</button>
                                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php 
            $cnt++; 
            endwhile; ?>
        </tbody>
    </table>
</div>

                    </div>
                </div><!--/.content-->
            </div><!--/.span9-->
        </div>
    </div><!--/.container-->
</div><!--/.wrapper-->

<?php include('include/footer.php'); ?>

<!-- JS -->
<script src="scripts/jquery-1.9.1.min.js"></script>
<script src="scripts/jquery-ui-1.10.1.custom.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>

<!-- Auto-hide success message after 10 seconds -->
<script>
    setTimeout(function() {
        let alert = document.getElementById('successMsg');
        if(alert){
            alert.style.display = 'none';
        }
    }, 10000);
</script>

</body>
</html>
