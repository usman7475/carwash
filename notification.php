
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
   
    <style>
        .col-md-12{
            margin-top: 50px;
        }
        .notification {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; 

$notifications_query = "SELECT * FROM notifications ORDER BY created_at DESC";
$notifications_result = mysqli_query($conn, $notifications_query);
?>

<div class="container">
    <div class="row">
       
<div class="col-md-12">
        

    <h4 class="text-center"> New Notification</h4>

   

    <hr>

    <!-- Display Notifications -->
    
   
        <?php
        while ($row = mysqli_fetch_array($notifications_result)) {
            echo '<div class="notification">';
            echo '<strong>Notification:</strong> ' . $row['notification_text'];
            echo '<br><small><i>Added on: ' . $row['created_at'] . '</i></small>';
            echo '</div>';
        }
        ?>
  
</div>
  </div>
</div>



</body>
</html>
<?php include 'footer.php'; ?>