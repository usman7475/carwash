<?php 
include 'conn.php'; 
include 'navbar.php';

// Check if the user is logged in
if (!isset($_SESSION['bemail'])) {
    echo '<script>
        alert("Please log in to Book!");
        window.location.href="login.php";
    </script>';
    exit();
}

// Get product ID from URL
if (!isset($_GET['id7'])) {
    echo '<script>
        alert("Product ID not specified!");
        window.location.href="index.php";
    </script>';
    exit();
}

$product_id = $conn->real_escape_string($_GET['id7']);
$user_id = $_SESSION['bid'];

// Fetch product details
$product_query = "SELECT pid, name, pic01, dprice FROM product WHERE pid = '$product_id'";
$product_result = $conn->query($product_query);

if ($product_result->num_rows === 0) {
    echo '<script>
        alert("Product not found!");
        window.location.href="index.php";
    </script>';
    exit();
}

$product = $product_result->fetch_assoc();

$total_price = $product['dprice'];

// Process order when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $invoice_no = mt_rand();
    $name = $conn->real_escape_string($_POST['name']);
    $date = $conn->real_escape_string($_POST['date']);
    $time = $conn->real_escape_string($_POST['time']);
    $phone = $conn->real_escape_string($_POST['number']);
    $payment_method = $conn->real_escape_string($_POST['payment_method']);

    // Combine Date and Time into address field for simplicity
    $date_time = "Date: $date, Time: $time";

    $insert_query = "INSERT INTO `orders` 
    (`u_id`, `invoice`, `name`, `date_time`, `phone`, `p_id`,  `total`, `status`, `payment_method`) 
    VALUES 
    ('$user_id', '$invoice_no', '$name', '$date_time', '$phone', '{$product['pid']}', '$total_price', 'Pending', '$payment_method')";

    if ($conn->query($insert_query)) {
        echo "<script>
        alert('Booking Successfully Confirm! Invoice #$invoice_no');
        window.location.href = 'index.php';
        </script>";
        exit();
    } else {
        $error = "Error placing order: " . $conn->error;
    }
}
?>

<div class="container-fluid">
<div class="row">
<div class="col-md-1"></div>
<div class="col-md-10">
<div class="row">

<!-- Order Summary -->
<div class="col-md-6">
<br><br>
<div class="card">
<div class="card-header bg-primary text-white">
<h4 class="mb-0">Order Summary</h4>
</div>
<div class="card-body">
<table class="table table-hover">
<thead class="thead-light">
<tr>
<th>Service</th>
<th class="text-center">Price</th>
<th class="text-right">Subtotal</th>
</tr>
</thead>
<tbody>
<tr>
<td>
<div class="d-flex align-items-center">
<img src="admin/upload/<?php echo $product['pic01']; ?>" 
alt="<?php echo $product['name']; ?>" 
class="img-thumbnail" style="width: 60px; height: 60px;">
<div class="ml-3">
<h6 class="mb-0"><?php echo $product['name']; ?></h6>
</div>
</div>
</td>
<td class="text-center">Rs. <?php echo number_format($product['dprice'], 2); ?></td>
<td class="text-right">Rs. <?php echo number_format($product['dprice'], 2); ?></td>
</tr>
</tbody>
<tfoot>
<tr>
<th colspan="2" class="text-right">Subtotal:</th>
<th class="text-right">Rs. <?php echo number_format($product['dprice'], 2); ?></th>
</tr>
<tr>


</tr>
<tr class="table-active">
<th colspan="2" class="text-right">Grand Total:</th>
<th class="text-right">Rs. <?php echo number_format($total_price, 2); ?></th>
</tr>
</tfoot>
</table>
</div>
</div>
</div>

<!-- Checkout Form -->
<div class="col-md-6">
<br><br>
<div class="card">
<div class="card-header bg-primary text-white">
<h4 class="mb-0">Payment Information</h4>
</div>
<div class="card-body">
<?php if (isset($error)): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" action="">

<div class="form-group">
<label for="name">Full Name</label>
<input type="text" class="form-control" id="name" name="name" required>
</div>

<div class="form-group">
<label for="date">Select Date</label>
<input type="date" class="form-control" id="date" name="date" required>
</div>

<div class="form-group">
<label for="time">Select Time</label>
<input type="time" class="form-control" id="time" name="time" required>
</div>

<div class="form-group">
<label for="number">Phone Number</label>
<input type="number" class="form-control" id="number" name="number" required>
</div>

<div class="form-group">
<label>Payment Method</label>
<div class="border p-3">
<div class="custom-control custom-radio">
<input type="radio" id="cod" name="payment_method" value="Credit Card" class="custom-control-input" checked>
<label class="custom-control-label" for="Credit Card">Credit Card</label>
</div>


</div>
</div>

<!-- Credit Card Details (shown always in UI) -->
<div id="card_details" class="mt-3">
<div class="form-group">
<label for="card_number">Card Number</label>
<input type="number" class="form-control" id="card_number" name="card_number" placeholder="Enter Card Number" >
</div>

<div class="form-row">
<div class="form-group col-md-6">
<label for="expiry">Expiry Date</label>
<input type="text" class="form-control" id="expiry" name="expiry" placeholder="MM/YY">
</div>

<div class="form-group col-md-6">
<label for="cvv">CVV</label>
<input type="password" class="form-control" id="cvv" name="cvv"  placeholder="CVV">
</div>
</div>
</div>

<div class="d-flex justify-content-between mt-4">
<a href="index.php" class="btn btn-outline-secondary">Continue Shopping</a>
<button type="submit" name="submit" class="btn btn-primary">Place Order</button>
</div>

</form>
</div>
</div>
</div>

</div>
</div>
<div class="col-md-1"></div>
</div>
</div>

<?php include 'footer.php'; ?>
