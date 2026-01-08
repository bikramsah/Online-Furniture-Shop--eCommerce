<?php
// Fix: use $_GET instead of $_Get
if (isset($_GET['action'])) {
    if (!empty($_SESSION['cart'])) {
        foreach ($_POST['quantity'] as $key => $val) {
            if ($val == 0) {
                unset($_SESSION['cart'][$key]);
            } else {
                $_SESSION['cart'][$key]['quantity'] = $val;
            }
        }
    }
}
?>

<div class="main-header">
  <div class="container">
    <div class="row align-items-center">

      <!-- LOGO -->
      <div class="col-md-4 logo-holder">
        <div class="logo">
          <a href="index.php">
            <h2 style="margin:0; font-weight:bold;">Online Furniture Shop</h2>
          </a>
        </div>
      </div>

      <!-- SEARCH BAR -->
      <div class="col-md-4 top-search-holder">
  <div class="search-area">
    <form name="search" method="post" action="search-result.php">
      <div class="input-group">
        <input type="text" class="form-control" name="product" placeholder="Search here..." required>
        <span class="input-group-btn">
          <button class="btn btn-primary" type="submit" name="search">
            <i class="glyphicon glyphicon-search"></i>
          </button>
        </span>
      </div>
    </form>
  </div>


      </div><!-- /.top-search-holder -->

      <!-- SHOPPING CART -->
      <div class="col-md-4 animate-dropdown top-cart-row">
        <?php if (!empty($_SESSION['cart'])) { ?>
          <div class="dropdown dropdown-cart">
            <a href="#" class="dropdown-toggle lnk-cart" data-toggle="dropdown">
              <div class="items-cart-inner">
                <div class="total-price-basket">
                  <span class="lbl">Cart -</span>
                  <span class="total-price">
                    <span class="sign">Rs.</span>
                    <span class="value"><?php echo $_SESSION['tp']; ?></span>
                  </span>
                </div>
                <div class="basket"><i class="glyphicon glyphicon-shopping-cart"></i></div>
                <div class="basket-item-count"><span class="count"><?php echo $_SESSION['qnty']; ?></span></div>
              </div>
            </a>
            <ul class="dropdown-menu">
              <?php
              $sql = "SELECT * FROM products WHERE id IN(";
              foreach ($_SESSION['cart'] as $id => $value) {
                $sql .= $id . ",";
              }
              $sql = substr($sql, 0, -1) . ") ORDER BY id ASC";
              $query = mysqli_query($con, $sql);
              $totalprice = 0;
              $totalqunty = 0;
              if (!empty($query)) {
                while ($row = mysqli_fetch_array($query)) {
                  $quantity = $_SESSION['cart'][$row['id']]['quantity'];
                  $subtotal = $quantity * $row['productPrice'] + $row['shippingCharge'];
                  $totalprice += $subtotal;
                  $_SESSION['qnty'] = $totalqunty += $quantity;
              ?>
                  <li>
                    <div class="cart-item product-summary">
                      <div class="row">
                        <div class="col-xs-4">
                          <div class="image">
                            <a href="product-details.php?pid=<?php echo $row['id']; ?>">
                              <img src="admin/productimages/<?php echo $row['id']; ?>/<?php echo $row['productImage1']; ?>" width="50" height="50" alt="">
                            </a>
                          </div>
                        </div>
                        <div class="col-xs-8">
                          <h3 class="name">
                            <a href="product-details.php?pid=<?php echo $row['id']; ?>"><?php echo $row['productName']; ?></a>
                          </h3>
                          <div class="price">Rs. <?php echo ($row['productPrice'] + $row['shippingCharge']) . " x " . $quantity; ?></div>
                        </div>
                      </div>
                    </div>
                  </li>
              <?php }
              } ?>
              <hr>
              <div class="cart-total text-right p-2">
                <strong>Total:</strong> Rs. <?php echo $_SESSION['tp'] = number_format($totalprice, 2); ?>
              </div>
              <a href="my-cart.php" class="btn btn-primary btn-block btn-sm">View Cart</a>
            </ul>
          </div>
        <?php } else { ?>
          <div class="dropdown dropdown-cart">
            <a href="#" class="dropdown-toggle lnk-cart" data-toggle="dropdown">
              <div class="items-cart-inner">
                <div class="total-price-basket">
                  <span class="lbl">Cart -</span>
                  <span class="total-price"><span class="sign">Rs.</span><span class="value">00.00</span></span>
                </div>
                <div class="basket"><i class="glyphicon glyphicon-shopping-cart"></i></div>
                <div class="basket-item-count"><span class="count">0</span></div>
              </div>
            </a>
            <ul class="dropdown-menu">
              <li class="text-center p-2">Your Shopping Cart is Empty</li>
              <a href="index.php" class="btn btn-secondary btn-block btn-sm">Continue Shopping</a>
            </ul>
          </div>
        <?php } ?>
      </div><!-- /.top-cart-row -->

    </div><!-- /.row -->
  </div><!-- /.container -->
</div><!-- /.main-header -->

