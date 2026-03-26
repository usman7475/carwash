<?php include 'navbar.php';  ?>
<div class="container">
	<div class="row">
		<div class="col-md-12">

 <!-- Popular Services -->
      <div class="section-header">
        <h2>Our Popular Services</h2>
      </div>
      
      <div class="row">
        <?php
        $fslt = "SELECT * from product";
        $fcnm = mysqli_query($conn,$fslt);
        while ($fetch = mysqli_fetch_array($fcnm)) {
          $pid = $fetch['pid'];
          $pname = $fetch['name'];
          $ccategory = $fetch['category'];
          $pic01 = $fetch['pic01'];
          $price = $fetch['price'];
          $dprice = $fetch['dprice'];
          
          $slt1 = "SELECT * from category where id='$ccategory'";
          $cnm1 = mysqli_query($conn,$slt1);
          $cfetch = mysqli_fetch_array($cnm1);
          $pcategory = $cfetch['cname'];
        ?>
        <div class="col-lg-4 col-md-6">
          <div class="service-card">
            <img src="admin/upload/<?php echo $pic01; ?>" alt="<?php echo $pname; ?>">
            <div class="service-card-body">
              <h5 class="service-title"><?php echo $pname; ?></h5>
              <p class="service-category"><?php echo $pcategory; ?></p>
              
              <div class="price-section">
                <?php if($price != $dprice): ?>
                <span class="original-price">Rs. <?php echo number_format($price, 2); ?></span>
                <?php endif; ?>
                <span class="discount-price">Rs. <?php echo number_format($dprice, 2); ?></span>
              </div>
              
              <a href='detail.php?id8=<?php echo $pid; ?>' class="btn btn-outline-primary btn-sm">View Details</a>
              <a href='cart2.php?id7=<?php echo $pid; ?>' class="book-btn btn btn-primary mt-2">Book Now</a>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
      
<?php include 'footer.php';   ?>