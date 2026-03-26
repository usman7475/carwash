<?php
include '../conn.php';
if (isset($_POST['submit'])) {
    $notification_text = $_POST['notification_text'];

    $query = "INSERT INTO notifications (notification_text) VALUES ('$notification_text')";
    if (mysqli_query($conn, $query)) {
        echo '<script>alert("Notification Added Successfully!");</script>';
    } else {
        echo '<script>alert("Error: " . mysqli_error($conn));</script>';
    }
}


$notifications_query = "SELECT * FROM notifications ORDER BY created_at DESC";
$notifications_result = mysqli_query($conn, $notifications_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
   
    <style>
        .col-md-10{
            margin-top: 90px;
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

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2">
            <?php include 'sidebar.php'; ?>
        </div>

        <!-- Add Category Form -->
        <div class="col-md-10">

    <h4 class="text-center">Add New Notification</h4>

    <!-- Notification Form -->
    <form method="POST" action="admin_notification.php">
        <div class="mb-3">
            <label for="notification_text" class="form-label">Notification Text</label>
            <input type="text" class="form-control" id="notification_text" name="notification_text" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Add Notification</button>
    </form>

    <hr>

    <!-- Display Notifications -->
    <h5>All Notifications</h5>
    <div>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
