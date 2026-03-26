<style>
    .btn {
        margin-left: 10px;
    }
</style>

<?php include 'navbar.php'; ?>

<div class="container my-5">
<?php
if (isset($_GET['id8'])) {
    $product_id = $_GET['id8'];
    $query = "SELECT * FROM product WHERE pid='$product_id'";
    $run = mysqli_query($conn, $query);

    if ($run && mysqli_num_rows($run) > 0) {
        $row = mysqli_fetch_array($run);
        $name = $row['name'];
    
        $description = $row['description'];
        $pic = $row['pic01'];
        $price = $row['price'];
      $dprice = $row['dprice'];
?>
    <div class="row shadow p-4 rounded bg-light">
        <!-- Left: Image -->
        <div class="col-md-5 text-center">
            <img src="admin/upload/<?php echo $pic; ?>" class="img-fluid rounded" alt="<?php echo $name; ?>">
        </div>

        <!-- Right: Product Info -->
        <div class="col-md-7">
            <h5 class="mb-3 text-primary"><?php echo $name; ?></h5>
            <span class="original-price">Rs. <?php echo number_format($price, 2); ?></span>

           <span class="discount-price">Rs. <?php echo number_format($dprice, 2); ?></span>
           
            
            <p><strong>Description:</strong> <?php echo $description; ?></p>

            <div class="mt-4 d-flex gap-2">
                <a href='cart2.php?id7=<?php echo $product_id; ?>' class="btn btn-success btn-sm">
                    <i class="fa fa-cart-plus"></i> Book Now
                </a>
                <a href='index.php' class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Back to Shop
                </a>
              
            </div>
        </div>
    </div>

    <!-- Show Review Form if Logged In -->
    <?php if (isset($_SESSION['bid'])) { ?>
        <div class="mt-5">
            <h5>Add a Review</h5>
            <form method="POST" action="">
                <input type="hidden" name="review_product_id" value="<?php echo $product_id; ?>">
                <div class="mb-3">
                    <textarea name="review_text" class="form-control" rows="4" required></textarea>
                </div>
                <button type="submit" name="submit_review" class="btn btn-primary btn-sm">Submit Review</button>
            </form>
        </div>
    <?php } ?>

    <!-- Display Existing Reviews -->
    <div class="mt-5">
        <h5>Customer Reviews</h5>
        <?php
        $review_query = "SELECT * FROM reviews WHERE product_id='$product_id' ORDER BY created_at DESC";
        $review_result = mysqli_query($conn, $review_query);

        if (mysqli_num_rows($review_result) > 0) {
            while ($review = mysqli_fetch_array($review_result)) {
                $uid = $review['user_id'];
                $user_query = mysqli_query($conn, "SELECT name FROM registration WHERE id='$uid'");
                $user_data = mysqli_fetch_array($user_query);
                echo "<div class='p-3 mb-2 bg-white shadow-sm rounded'>";
                echo "<strong>" . $user_data['name'] . ":</strong><br>";
                echo "<p>" . $review['review'] . "</p>";
                echo "<small class='text-muted'>" . $review['created_at'] . "</small>";
                echo "</div>";
            }
        } else {
            echo "<p>No reviews yet. Be the first to review this product!</p>";
        }
        ?>
    </div>
<?php
    } else {
        echo "<h4 class='text-danger text-center'>Product not found!</h4>";
    }
} else {
    echo "<h4 class='text-danger text-center'>No product ID provided.</h4>";
}
?>
</div>







         <!-- Popular Services -->
      <div class="section-header">
        <h2>Our Popular Services</h2>
      </div>
      <div class="container"> 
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
  </div>
<?php include 'footer.php'; ?>




<?php


// Handle review submission
if (isset($_POST['submit_review']) && isset($_SESSION['bid'])) {
    $user_id = $_SESSION['bid'];
    $product_id = $_POST['review_product_id'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);

    $insert_review = "INSERT INTO reviews (user_id, product_id, review) VALUES ('$user_id', '$product_id', '$review_text')";
    mysqli_query($conn, $insert_review);
    echo "<script>alert('Review submitted successfully!'); window.location.href='detail.php?id8=$product_id';</script>";
}
?>