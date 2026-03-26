
<?php
include '../conn.php';

// Insert New User
if (isset($_POST['add_user'])) {
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$role = mysqli_real_escape_string($conn, $_POST['role']);

$insert = "INSERT INTO registration (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
mysqli_query($conn, $insert);
header('Location: ' . $_SERVER['PHP_SELF']);
exit();
}

// Update User
if (isset($_POST['update_user'])) {
$id = $_POST['edit_id'];
$name = mysqli_real_escape_string($conn, $_POST['edit_name']);
$email = mysqli_real_escape_string($conn, $_POST['edit_email']);
$password = mysqli_real_escape_string($conn, $_POST['edit_password']);
$role = mysqli_real_escape_string($conn, $_POST['edit_role']);

$update = "UPDATE registration SET name='$name', email='$email', password='$password', role='$role' WHERE id='$id'";
mysqli_query($conn, $update);
header('Location: ' . $_SERVER['PHP_SELF']);
exit();
}

// Delete User
if (isset($_GET['delete'])) {
$id = $_GET['delete'];
mysqli_query($conn, "DELETE FROM registration WHERE id='$id'");
header('Location: ' . $_SERVER['PHP_SELF']);
exit();
}
?>

<div class="container-fluid">
<div class="row">
<div class="col-md-2">
<?php include 'sidebar.php'; ?>
</div>

<div class="col-md-10" style="margin-top: 120px;">
<h4 style="text-align: center; font-size: 20px;">Users Detail</h4><br>

<!-- Form to Add New User -->
<form method="POST" class="row g-3 mb-4">
<div class="col-md-3">
<input type="text" class="form-control" name="name" placeholder="Enter Name" required>
</div>
<div class="col-md-3">
<input type="email" class="form-control" name="email" placeholder="Enter Email" required>
</div>
<div class="col-md-3">
<input type="password" class="form-control" name="password" placeholder="Enter Password" required>
</div>
<div class="col-md-2">
<select class="form-control" name="role" required>
<option value="">Select Role</option>
<option value="Admin">Admin</option>
<option value="User">User</option>
</select>
</div>
<div class="col-md-1">
<button type="submit" name="add_user" class="btn btn-primary">Add</button>
</div>
</form>

<!-- Users Table -->
<div class="table-responsive">
<table class="table table-striped table-bordered">
<thead class="table-dark">
<tr>
<th>#</th>
<th>User ID</th>
<th>Name</th>
<th>Email</th>

<th>Role</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
$i = 0;
$fslt = "SELECT * FROM registration";
$fcnm = mysqli_query($conn, $fslt);
while ($row = mysqli_fetch_array($fcnm)) {
$i++;
?>
<tr>
<td><?php echo $i; ?></td>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>
<td><?php echo $row['role']; ?></td>
<td>
<button class="btn btn-sm btn-success editbtn" data-id="<?php echo $row['id']; ?>" data-name="<?php echo $row['name']; ?>" data-email="<?php echo $row['email']; ?>" data-password="<?php echo $row['password']; ?>" data-role="<?php echo $row['role']; ?>">Edit</button>
<a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?')">Delete</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</div>
</div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
<div class="modal-dialog">
<form method="POST" class="modal-content">
<div class="modal-header">
<h5 class="modal-title">Edit User</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<input type="hidden" name="edit_id" id="edit_id">

<div class="mb-3">
<label>Name</label>
<input type="text" class="form-control" name="edit_name" id="edit_name" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" class="form-control" name="edit_email" id="edit_email" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" class="form-control" name="edit_password" id="edit_password" required>
</div>

<div class="mb-3">
<label>Role</label>
<select class="form-control" name="edit_role" id="edit_role" required>
<option value="Admin">Admin</option>
<option value="User">User</option>
</select>
</div>
</div>
<div class="modal-footer">
<button type="submit" name="update_user" class="btn btn-primary">Update</button>
</div>
</form>
</div>
</div>

<!-- JS for Edit Modal -->
<script>
document.querySelectorAll('.editbtn').forEach(button => {
button.addEventListener('click', function () {
const id = this.dataset.id;
const name = this.dataset.name;
const email = this.dataset.email;
const password = this.dataset.password;
const role = this.dataset.role;

document.getElementById('edit_id').value = id;
document.getElementById('edit_name').value = name;
document.getElementById('edit_email').value = email;
document.getElementById('edit_password').value = password;
document.getElementById('edit_role').value = role;

var myModal = new bootstrap.Modal(document.getElementById('editModal'));
myModal.show();
});
});
</script>


