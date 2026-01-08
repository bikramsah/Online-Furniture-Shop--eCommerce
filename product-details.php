<?php 
session_start();
error_reporting(0);
include('includes/config.php');

// Add product to cart
if (isset($_GET['action']) && $_GET['action'] === "add") {
    $id = intval($_GET['id']);

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity']++;
    } else {
        $stmt = $con->prepare("SELECT id, productPrice FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows != 0) {
            $row_p = $result->fetch_assoc();
            $_SESSION['cart'][$row_p['id']] = array("quantity" => 1, "price" => $row_p['productPrice']);
            echo "<script>alert('Product has been added to the cart');</script>";
            echo "<script>window.location.href = 'my-cart.php';</script>";
            exit;
        } else {
            $message = "Product ID is invalid";
        }
        $stmt->close();
    }
}

// Add product to wishlist
if (isset($_GET['pid'], $_GET['action']) && $_GET['action'] === "wishlist") {
    if (strlen($_SESSION['login']) == 0) {
        header('location:login.php');
        exit;
    } else {
        $pid = intval($_GET['pid']);
        $stmt = $con->prepare("INSERT INTO wishlist(userId, productId) VALUES (?, ?)");
        $stmt->bind_param("ii", $_SESSION['id'], $pid);
        $stmt->execute();
        $stmt->close();
        echo "<script>alert('Product added to wishlist');</script>";
        header('location:my-wishlist.php');
        exit;
    }
}

// Submit product review
if (isset($_POST['submit'])) {
    $pid = intval($_GET['pid']);
    $qty = $_POST['quality'] ?? '';
    $price = $_POST['price'] ?? '';
    $value = $_POST['value'] ?? '';
    $name = $_POST['name'] ?? '';
    $summary = $_POST['summary'] ?? '';
    $review = $_POST['review'] ?? '';

    $stmt = $con->prepare("INSERT INTO productreviews(productId, quality, price, value, name, summary, review) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiissss", $pid, $qty, $price, $value, $name, $summary, $review);
    $stmt->execute();
    $stmt->close();
}

$pid = intval($_GET['pid']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no" />
    <title>Product Details</title>
    <!-- Stylesheets -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/main.css" />
    <link rel="stylesheet" href="assets/css/green.css" />
    <link rel="stylesheet" href="assets/css/owl.carousel.css" />
    <link rel="stylesheet" href="assets/css/owl.transitions.css" />
    <link href="assets/css/lightbox.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/css/animate.min.css" />
    <link rel="stylesheet" href="assets/css/rateit.css" />
    <link rel="stylesheet" href="assets/css/bootstrap-select.min.css" />
    <link rel="stylesheet" href="assets/css/config.css" />
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" />
    <link href="http://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet" type="text/css" />
    <link rel="shortcut icon" href="assets/images/npl.png" />
</head>
<body class="cnt-home">

<header class="header-style-1">
    <?php include('includes/top-header.php'); ?>
    <?php include('includes/main-header.php'); ?>
    <?php include('includes/menu-bar.php'); ?>
</header>

<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <?php
            $stmt = $con->prepare("SELECT category.categoryName AS catname, subCategory.subcategory AS subcatname, products.productName AS pname FROM products JOIN category ON category.id=products.category JOIN subcategory ON subcategory.id=products.subCategory WHERE products.id = ?");
            $stmt->bind_param("i", $pid);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($rw = $result->fetch_assoc()) {
            ?>
                <ul class="list-inline list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><?php echo htmlentities($rw['catname']); ?></li>
                    <li><?php echo htmlentities($rw['subcatname']); ?></li>
                    <li class='active'><?php echo htmlentities($rw['pname']); ?></li>
                </ul>
            <?php
            }
            $stmt->close();
            ?>
        </div>
    </div>
</div>

<div class="body-content outer-top-xs">
    <div class="container">
        <div class="row single-product outer-bottom-sm">
            <div class="col-md-3 sidebar">
                <div class="sidebar-module-container">
                    <!-- Category Sidebar -->
                    <div class="sidebar-widget outer-bottom-xs wow fadeInUp">
                        <h3 class="section-title">Category</h3>
                        <div class="sidebar-widget-body m-t-10">
                            <div class="accordion">
                                <?php
                                $sql = "SELECT id, categoryName FROM category";
                                $result = $con->query($sql);
                                while ($row = $result->fetch_assoc()) {
                                ?>
                                    <div class="accordion-group">
                                        <div class="accordion-heading">
                                            <a href="category.php?cid=<?php echo $row['id']; ?>" class="accordion-toggle collapsed">
                                                <?php echo htmlentities($row['categoryName']); ?>
                                            </a>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <!-- End Category Sidebar -->
                </div>
            </div>

            <?php
            $stmt = $con->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("i", $pid);
            $stmt->execute();
            $productResult = $stmt->get_result();
            if ($row = $productResult->fetch_assoc()) {
                // You can use these variables if needed
                $categoryId = $row['category'];
                $subCategoryId = $row['subCategory'];
            ?>
                <div class="col-md-9">
                    <div class="row wow fadeInUp">
                        <!-- Product Images Gallery -->
                        <div class="col-xs-12 col-sm-6 col-md-5 gallery-holder">
                            <div class="product-item-holder size-big single-product-gallery small-gallery">
                                <div id="owl-single-product">
                                    <?php for ($i = 1; $i <= 3; $i++) {
                                        $image = $row["productImage{$i}"];
                                        if (!empty($image)) {
                                    ?>
                                        <div class="single-product-gallery-item" id="slide<?php echo $i; ?>">
                                            <a data-lightbox="image-1" data-title="<?php echo htmlentities($row['productName']); ?>" href="admin/productimages/<?php echo $row['id'] . '/' . $image; ?>">
                                                <img class="img-responsive" alt="" src="assets/images/blank.gif" data-echo="admin/productimages/<?php echo $row['id'] . '/' . $image; ?>" width="370" height="350" />
                                            </a>
                                        </div>
                                    <?php }
                                    } ?>
                                </div>
                                <div class="single-product-gallery-thumbs gallery-thumbs">
                                    <div id="owl-single-product-thumbnails">
                                        <?php for ($i = 1; $i <= 3; $i++) {
                                            $image = $row["productImage{$i}"];
                                            if (!empty($image)) {
                                        ?>
                                            <div class="item">
                                                <a class="horizontal-thumb <?php echo ($i === 1) ? 'active' : ''; ?>" data-target="#owl-single-product" data-slide="<?php echo $i; ?>" href="#slide<?php echo $i; ?>">
                                                    <img class="img-responsive" alt="" src="assets/images/blank.gif" data-echo="admin/productimages/<?php echo $row['id'] . '/' . $image; ?>" />
                                                </a>
                                            </div>
                                        <?php }
                                        } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="col-sm-6 col-md-7 product-info-block">
                            <div class="product-info">
                                <h1 class="name"><?php echo htmlentities($row['productName']); ?></h1>

                                <div class="stock-container info-container m-t-10">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="stock-box"><span class="label">Availability :</span></div>
                                        </div>
                                        <div class="col-sm-9">
                                            <div class="stock-box"><span class="value"><?php echo htmlentities($row['productAvailability']); ?></span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="stock-container info-container m-t-10">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="stock-box"><span class="label">Product Brand :</span></div>
                                        </div>
                                        <div class="col-sm-9">
                                            <div class="stock-box"><span class="value"><?php echo htmlentities($row['productCompany']); ?></span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="stock-container info-container m-t-10">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="stock-box"><span class="label">Shipping Charge :</span></div>
                                        </div>
                                        <div class="col-sm-9">
                                            <div class="stock-box">
                                                <span class="value">
                                                    <?php echo ($row['shippingCharge'] == 0) ? "Free" : htmlentities($row['shippingCharge']); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="price-container info-container m-t-20">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="price-box">
                                                <span class="price">Rs. <?php echo htmlentities($row['productPrice']); ?></span>
                                                <?php if ($row['productPriceBeforeDiscount'] > $row['productPrice']) { ?>
                                                    <span class="price-strike">Rs. <?php echo htmlentities($row['productPriceBeforeDiscount']); ?></span>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="quantity-container info-container">
                                    <div class="row">
                                        <div class="col-sm-2">
                                            <span class="label">Qty :</span>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="cart-quantity">
                                                <form method="GET" action="product-details.php">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>" />
                                                    <input type="hidden" name="action" value="add" />
                                                    <input type="number" name="quantity" min="1" value="1" class="form-control" style="width:70px;" />
                                            </div>
                                        </div>

                                        <div class="col-sm-7">
                                            <?php if ($row['productAvailability'] === 'In Stock') { ?>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fa fa-shopping-cart inner-right-vs"></i> ADD TO CART
                                                </button>
                                            <?php } else { ?>
                                                <div class="action" style="color:red">Out of Stock</div>
                                            <?php } ?>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </div><!-- /.product-info -->
                        </div><!-- /.col-sm-7 -->
                    </div><!-- /.row -->

                    <div class="product-tabs inner-bottom-xs wow fadeInUp">
                        <div class="row">
                            <div class="col-sm-3">
                                <ul id="product-tabs" class="nav nav-tabs nav-tab-cell">
                                    <li class="active"><a data-toggle="tab" href="#description">DESCRIPTION</a></li>
                                </ul>
                            </div>
                            <div class="col-sm-9">
                                <div class="tab-content">
                                    <div id="description" class="tab-pane in active">
                                        <div class="product-tab">
                                            <p class="text"><?php echo nl2br(htmlentities($row['productDescription'])); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div><!-- /.col-md-9 -->

            <?php
            }
            $stmt->close();
            ?>

        </div><!-- /.row -->

        <?php include('includes/brands-slider.php'); ?>

    </div><!-- /.container -->
</div><!-- /.body-content -->

<?php include('includes/footer.php'); ?>

<!-- JS scripts -->
<script src="assets/js/jquery-1.11.1.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/bootstrap-hover-dropdown.min.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/echo.min.js"></script>
<script src="assets/js/jquery.easing-1.3.min.js"></script>
<script src="assets/js/bootstrap-slider.min.js"></script>
<script src="assets/js/jquery.rateit.min.js"></script>
<script src="assets/js/lightbox.min.js"></script>
<script src="assets/js/bootstrap-select.min.js"></script>
<script src="assets/js/wow.min.js"></script>
<script src="assets/js/scripts.js"></script>

<script src="switchstylesheet/switchstylesheet.js"></script>
<script>
    $(document).ready(function() {
        $(".changecolor").switchstylesheet({ seperator: "color" });
        $('.show-theme-options').click(function() {
            $(this).parent().toggleClass('open');
            return false;
        });
    });

    $(window).bind("load", function() {
        $('.show-theme-options').delay(2000).trigger('click');
    });
</script>

</body>
</html>
