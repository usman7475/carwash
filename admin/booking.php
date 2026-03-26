<?php include '../conn.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Management</title>
  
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
    .action-buttons input, .action-buttons button {
      margin-bottom: 5px;
      width: 100%;
    }

    /* Printable Area initially hidden */
    #printableArea {
      visibility: hidden;
      position: absolute;
      top: 0;
      left: 0;
    }

    @media print {
      body * {
        visibility: hidden;
      }
      #printableArea, #printableArea * {
        visibility: visible;
      }
      #printableArea {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 20px;
      }
    }
  </style>

</head>
<body>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-2">
      <?php include 'sidebar.php'; ?>
    </div>

    <div class="col-md-10">
      <div class="table-container">
        <h4 class="mb-4">All Booking</h4>
        <div class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>Invoice</th>
                <th>User ID</th>
                <th>Date Time</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Service</th>
                <th>Total (Rs)</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              $slt = "SELECT * FROM orders";
              $cnm = mysqli_query($conn, $slt);
              while ($fetch = mysqli_fetch_array($cnm)) {
                $i++;
                $o_id = $fetch['o_id'];
                $u_id = $fetch['u_id'];
                $invoice = $fetch['invoice'];
                $p2_id = $fetch['p_id'];
                $name = $fetch['name'];
                $phone = $fetch['phone'];
                $total = $fetch['total'];
                $date_time = $fetch['date_time'];
                $status = $fetch['status'];

                // Get product name
                $product_query = "SELECT name FROM product WHERE pid='$p2_id'";
                $product_result = mysqli_query($conn, $product_query);
                $product = mysqli_fetch_array($product_result);
                $proname = $product['name'];
              ?>
              <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $invoice; ?></td>
                <td><?php echo $u_id; ?></td>
                <td><?php echo $date_time; ?></td>
                <td><?php echo $name; ?></td>
                <td><?php echo $phone; ?></td>
                <td><?php echo $proname; ?></td>
                <td><?php echo $total; ?></td>
                <td>
                  <span class="badge bg-<?php 
                    if($status == 'Pending') echo 'primary';
                    elseif($status == 'Dispatched') echo 'success';
                    elseif($status == 'Cancelled') echo 'danger';
                    else echo 'info';
                  ?>"><?php echo $status; ?></span>
                </td>
                <td class="action-buttons">
                  <a href="approveorderbtn.php?id5=<?php echo $o_id; ?>">
                    <input type="button" value="Confirm" class="btn btn-success btn-sm">
                  </a>
                  <a href="cancelorderbtn.php?id5=<?php echo $o_id; ?>">
                    <input type="button" value="Cancel" class="btn btn-danger btn-sm">
                  </a>
                  <button onclick="printInvoice('<?php echo $invoice; ?>', '<?php echo $name; ?>', '<?php echo $phone; ?>', '<?php echo $proname; ?>', '<?php echo $total; ?>', '<?php echo $date_time; ?>')" class="btn btn-primary btn-sm">Invoice</button>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Printable Area -->
<div id="printableArea">
  <h2 style="text-align:center;">Order Invoice</h2>
  <hr>
  <p><strong>Invoice No:</strong> <span id="p_invoice"></span></p>
  <p><strong>Customer Name:</strong> <span id="p_name"></span></p>
  <p><strong>Phone:</strong> <span id="p_phone"></span></p>
  <p><strong>Service:</strong> <span id="p_service"></span></p>
  <p><strong>Total Amount:</strong> <span id="p_total"></span> Rs</p>
  <p><strong>Date & Time:</strong> <span id="p_datetime"></span></p>
  <hr>
  <p style="text-align:center;">Thank you for your order!</p>
</div>

<script>
function printInvoice(invoice, name, phone, service, total, datetime) {
  document.getElementById('p_invoice').innerText = invoice;
  document.getElementById('p_name').innerText = name;
  document.getElementById('p_phone').innerText = phone;
  document.getElementById('p_service').innerText = service;
  document.getElementById('p_total').innerText = total;
  document.getElementById('p_datetime').innerText = datetime;

  window.print();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
