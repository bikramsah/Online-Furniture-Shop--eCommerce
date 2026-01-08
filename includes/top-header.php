<?php
// Always start session on top
// session_start();
?>

<style>
  /* Custom styles for top bar */
  .top-bar {
    background: #f8f9fa;
    border-bottom: 1px solid #ddd;
    padding: 8px 0;
    font-size: 14px;
  }
  .top-bar .cnt-account ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    gap: 20px;
    align-items: center;
  }
  .top-bar .cnt-account ul li a {
    color: #333;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 6px;
    font-weight: 500;
    transition: color 0.3s ease;
  }
  .top-bar .cnt-account ul li a:hover {
    color: #28a745; /* Bootstrap green */
  }
  .top-bar .cnt-account ul li a i {
    font-size: 16px;
  }
</style>

<div class="top-bar animate-dropdown">
  <div class="container">
    <div class="header-top-inner d-flex justify-content-between align-items-center">
      <div class="cnt-account">
        <ul>
          <?php if (strlen($_SESSION['login'])) { ?>
            <li>
              <a href="#">
                <i class="fa fa-user"></i>
                Welcome&nbsp;—&nbsp;<?php echo htmlentities($_SESSION['username']); ?>
              </a>
            </li>
          <?php } ?>

          <li><a href="my-account.php"><i class="fa fa-user"></i>My Account</a></li>
          <li><a href="my-cart.php"><i class="fa fa-shopping-cart"></i>My Cart</a></li>
          
          <?php if (strlen($_SESSION['login'])) { ?>
            <li>
              <a href="order-history.php">
                <i class="fa fa-truck"></i>Track Order
              </a>
            </li>
            <li>
              <a href="repair.php">
                <i class="fa fa-wrench"></i>Repair & Maintenance
              </a>
            </li>
            <li>
              <a href="logout.php">
                <i class="fa fa-sign-out"></i>Logout
              </a>
            </li>
          <?php } else { ?>
            <li>
              <a href="login.php">
                <i class="fa fa-sign-in"></i>Login
              </a>
            </li>
          <?php } ?>
        </ul>
      </div>
      <div class="cnt-block"></div>
    </div><!-- /.header-top-inner -->
  </div><!-- /.container -->
</div><!-- /.header-top -->
