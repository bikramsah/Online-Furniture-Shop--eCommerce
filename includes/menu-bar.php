<div class="header-nav animate-dropdown">
  <div class="container">
    <nav class="navbar navbar-default yamm" role="navigation">
      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#mc-horizontal-menu-collapse" aria-expanded="false">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
      </div>

      <div class="nav-bg-class">
        <div class="navbar-collapse collapse" id="mc-horizontal-menu-collapse">
          <div class="nav-outer">
            <ul class="nav navbar-nav">

              <!-- Home Link -->
              <li class="active">
                <a href="index.php">Home</a>
              </li>

              <!-- Dynamic Category Links -->
              <?php
              $sql = mysqli_query($con, "SELECT id, categoryName FROM category LIMIT 6");
              while ($row = mysqli_fetch_array($sql)) {
              ?>
                <li>
                  <a href="category.php?cid=<?php echo $row['id']; ?>">
                    <?php echo htmlentities($row['categoryName']); ?>
                  </a>
                </li>
              <?php } ?>

            </ul><!-- /.navbar-nav -->

            <div class="clearfix"></div>
          </div><!-- /.nav-outer -->
        </div><!-- /.navbar-collapse -->
      </div><!-- /.nav-bg-class -->
    </nav><!-- /.navbar -->
  </div><!-- /.container -->
</div><!-- /.header-nav -->
<!-- Additional styles for the menu bar -->
<style>
.navbar-nav > li > a {
  font-weight: 500;
  padding: 14px 20px;
  color: #333;
  text-transform: uppercase;
  transition: 0.3s ease;
}

.navbar-nav > li > a:hover,
.navbar-nav > li.active > a {
  color: #fff;
  background-color: #007bff;
  border-radius: 5px;
}

.navbar-default {
  background-color: #f8f8f8;
  border: none;
  box-shadow: 0 1px 5px rgba(0,0,0,0.1);
}
</style>
