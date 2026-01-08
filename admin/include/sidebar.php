<?php
/* Auto‑expand the Order Management list when we are visiting any of its pages */
$orderPages = [
    'todays-orders.php',
    'pending-orders.php',
    'delivered-orders.php',
    'view-khalti-transactions.php'
];
$isOrderPage = in_array(basename($_SERVER['PHP_SELF']), $orderPages);
?>
<div class="span3">
    <div class="sidebar">

        <!-- ‑‑‑‑‑‑‑‑‑ Order Management menu ‑‑‑‑‑‑‑‑‑ -->
        <ul class="widget widget-menu unstyled">
            <li>
                <!-- toggle link: JS will change the chevron icon -->
                <a
                    href="javascript:void(0);"
                    data-toggle="collapse"
                    data-target="#togglePages"
                    class="order-toggle"
                >
                    <i class="menu-icon icon-cog"></i>
                    Order Management
                    <i class="pull-right icon-chevron-<?= $isOrderPage ? 'up' : 'down' ?> toggle-icon"></i>
                </a>

                <ul id="togglePages"
                    class="collapse unstyled <?= $isOrderPage ? 'in' : '' ?>"
                >
                    <!-- Today's Orders -->
                    <li>
                        <a href="todays-orders.php">
                            <i class="icon-tasks"></i> Today's Orders
                            <?php
                            $from = date('Y-m-d') . " 00:00:00";
                            $to   = date('Y-m-d') . " 23:59:59";
                            $today = mysqli_query($con,
                                "SELECT id FROM Orders WHERE orderDate BETWEEN '$from' AND '$to'");
                            ?>
                            <b class="label orange pull-right"><?= mysqli_num_rows($today); ?></b>
                        </a>
                    </li>

                    <!-- Pending Orders -->
                    <li>
                        <a href="pending-orders.php">
                            <i class="icon-tasks"></i> Pending Orders
                            <?php
                            $pending = mysqli_query($con,
                                "SELECT id FROM Orders
                                 WHERE orderStatus!='Delivered' OR orderStatus IS NULL");
                            ?>
                            <b class="label orange pull-right"><?= mysqli_num_rows($pending); ?></b>
                        </a>
                    </li>

                    <!-- Delivered Orders -->
                    <li>
                        <a href="delivered-orders.php">
                            <i class="icon-inbox"></i> Delivered Orders
                            <?php
                            $delivered = mysqli_query($con,
                                "SELECT id FROM Orders WHERE orderStatus='Delivered'");
                            ?>
                            <b class="label green pull-right"><?= mysqli_num_rows($delivered); ?></b>
                        </a>
                    </li>

                    <!-- Khalti Transactions -->
                    <li>
                        <a href="view-khalti-transactions.php">
                            <i class="icon-money"></i> Khalti Transactions
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Users -->
            <li>
                <a href="manage-users.php">
                    <i class="menu-icon icon-group"></i> Manage users
                </a>
            </li>
        </ul>

        <!-- Product & Repair menus (unchanged) -->
        <ul class="widget widget-menu unstyled">
            <li><a href="category.php"><i class="menu-icon icon-tasks"></i> Create Category</a></li>
            <li><a href="subcategory.php"><i class="menu-icon icon-tasks"></i> Sub Category</a></li>
            <li><a href="insert-product.php"><i class="menu-icon icon-paste"></i> Insert Product</a></li>
            <li><a href="manage-products.php"><i class="menu-icon icon-table"></i> Manage Products</a></li>
            <li><a href="repair-requests.php"><i class="menu-icon icon-tasks"></i> Repair & Maintenance Requests</a></li>
        </ul>

        <!-- Logs / Logout -->
        <ul class="widget widget-menu unstyled">
            <li><a href="user-logs.php"><i class="menu-icon icon-tasks"></i> User Login Log</a></li>
            <li><a href="logout.php"><i class="menu-icon icon-signout"></i> Logout</a></li>
        </ul>

    </div><!-- /.sidebar -->
</div><!-- /.span3 -->

<!-- ‑‑‑‑‑‑‑‑‑ Toggle‑icon script (Bootstrap 2) ‑‑‑‑‑‑‑‑‑ -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    var toggle = document.querySelector(".order-toggle");
    if (!toggle) return;

    var icon   = toggle.querySelector(".toggle-icon");
    var target = document.getElementById("togglePages");

    toggle.addEventListener("click", function () {
        /* Wait a bit so Bootstrap finishes toggling the 'in' class */
        setTimeout(function () {
            var open = target.classList.contains('in');
            icon.className = 'pull-right toggle-icon icon-chevron-' + (open ? 'up' : 'down');
        }, 200);
    });
});
</script>
