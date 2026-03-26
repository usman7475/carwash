<?php include '../conn.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Review</title>
  
  <style>
    body {
      background-color: #f8f9fa;
    }
    .table-container {
      margin-top: 80px;
     
      background: white;
      border-radius: 15px;
      box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
    }
    .table thead {
      background-color: #343a40;
      color: white;
    }
    .action-buttons input {
      margin-bottom: 5px;
      width: 100%;
    }
   
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    
    <div class="col-md-2 ">
     <?php include 'sidebar.php'; ?>
    </div>

    <div class="col-md-10">
      <div class="table-container">
        <h4 class="mb-4">All Review</h4>
        <div class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>#</th>
               
                <th>User ID</th>
              
               
                <th>Product Name</th>
                <th>Review</th>
               <th>Date&Time</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              $slt = "SELECT * FROM reviews";
              $cnm = mysqli_query($conn, $slt);
              while ($fetch = mysqli_fetch_array($cnm)) {
                $i++;
                $o_id = $fetch['id'];
                $u_id = $fetch['user_id'];
                $pid = $fetch['product_id'];
                $review = $fetch['review'];
              $date_time=$fetch['created_at'];
                // Get product name
                $product_query = "SELECT name FROM product WHERE pid='$pid'";
                $product_result = mysqli_query($conn, $product_query);
                $product = mysqli_fetch_array($product_result);
                $proname = $product['name'];
              ?>
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo  $u_id; ?></td>
                <td><?php echo  $proname; ?></td>
                <td><?php echo $review; ?></td>
                <td><?php echo  $date_time; ?></td>
               
               
               
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
