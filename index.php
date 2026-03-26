<?php 
include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
 
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
   
  </style>
</head>
<body>

<!-- Hero Slider Section -->
<div class="hero-section">
  <?php
  $get_slides = "SELECT * from slide";  
  $run_slides = mysqli_query($conn,$get_slides);
  while($row_slides=mysqli_fetch_array($run_slides)){
    $image[] = $row_slides['pic']; 
    $caption[] = 'ggg';
    $subtext[] = 'gggg';
  }
  ?>
  <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
      <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
      <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
      <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
    </ol>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="admin/upload/<?php echo $image[0];?>" class="d-block w-100" alt="Premium Car Wash">
        <div class="carousel-caption d-none d-md-block">
          <h3>Premium Car Wash Services</h3>
          <p> Get your car sparkling clean with our professional services</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="admin/upload/<?php echo $image[1];?>" class="d-block w-100" alt="Interior Detailing">
        <div class="carousel-caption d-none d-md-block">
          <h3>Interior Detailing</h3>
          <p>Revitalize your car interior to like-new condition</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="admin/upload/<?php echo $image[2];?>" class="d-block w-100" alt="Ceramic Coating">
        <div class="carousel-caption d-none d-md-block">
          <h3>Ceramic Coating></h3>
          <p>Long-lasting protection for your vehicle</p>
        </div>
      </div>
    </div>
    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>

<!-- Main Content -->
<div class="container-fluid mt-4">  
  <div class="row">
    <!-- Services Sidebar -->
    <div class="col-md-3">
      <div class="services-sidebar">
        <h3>Our Services</h3>
        <div class="nav flex-column">
          <?php
          $fslt = "SELECT * from category";
          $fcnm = mysqli_query($conn,$fslt);
          while ($row = mysqli_fetch_array($fcnm)) {
            $id = $row['id'];  
            $cname = $row['cname'];
            echo '<a class="nav-link" href="catergory.php?catergory='.$id.'">'.$cname.'</a>';
          }
          ?>
        </div>
      </div>
      
     
    </div>
    
    <!-- Services Content -->
    <div class="col-md-9">
      <!-- Features Section -->
      <div class="features-section">
        <div class="container">
          <div class="row">
            <div class="col-md-4 feature-box">
              <div class="feature-icon">
                <i class="fas fa-clock"></i>
              </div>
              <h4 class="feature-title">Quick Service</h4>
              <p>We value your time with our efficient and quick car wash services.</p>
            </div>
            <div class="col-md-4 feature-box">
              <div class="feature-icon">
                <i class="fas fa-leaf"></i>
              </div>
              <h4 class="feature-title">Eco-Friendly</h4>
              <p>Using biodegradable products that are safe for your car and environment.</p>
            </div>
            <div class="col-md-4 feature-box">
              <div class="feature-icon">
                <i class="fas fa-award"></i>
              </div>
              <h4 class="feature-title">Quality Guarantee</h4>
              <p>We stand behind our work with a 100% satisfaction guarantee.</p>
            </div>
          </div>
        </div>
      </div>
      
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
      
      <!-- Testimonials Section -->
      <div class="section-header mt-5">
        <h2>What Our Customers Say</h2>
      </div>
      
      <div class="row">
        <div class="col-md-4">
          <div class="testimonial-card">
            <p class="testimonial-text">"The best car wash service I've ever used! My car looks brand new every time."</p>
            <p class="testimonial-author">- Ahmed R.</p>
            <div class="rating">
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star text-warning"></i>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial-card">
            <p class="testimonial-text">"Fast, efficient, and thorough. I won't take my car anywhere else now and quick car wash services."</p>
            <p class="testimonial-author">- Sara K.</p>
            <div class="rating">
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star text-warning"></i>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial-card">
            <p class="testimonial-text">"The interior detailing service is amazing. My car smells and looks fantastic!"</p>
            <p class="testimonial-author">- Usman T.</p>
            <div class="rating">
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star text-warning"></i>
              <i class="fas fa-star-half-alt text-warning"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

<script>
  // Initialize carousel
  $(document).ready(function(){
    $('.carousel').carousel({
      interval: 5000
    });
  });
</script>
</body>
</html>