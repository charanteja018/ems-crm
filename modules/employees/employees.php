<?php
include "../../config/db.php";
include "../../layouts/header.php";
include "../../layouts/navbar.php";
include "../../layouts/sidebar.php";

/* ADD EMPLOYEE */
if(isset($_POST['add']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$salary=$_POST['salary'];

mysqli_query($conn,"INSERT INTO employees(name,email,salary)
VALUES('$name','$email','$salary')");
}

/* UPDATE EMPLOYEE */
if(isset($_POST['update']))
{
$id=$_POST['id'];
$name=$_POST['name'];
$email=$_POST['email'];
$salary=$_POST['salary'];

mysqli_query($conn,"UPDATE employees
SET name='$name',email='$email',salary='$salary'
WHERE id=$id");
}

/* DELETE EMPLOYEE */
if(isset($_GET['delete']))
{
$id=$_GET['delete'];
mysqli_query($conn,"DELETE FROM employees WHERE id=$id");
}

$result=mysqli_query($conn,"SELECT * FROM employees");
?>

<div class="main">

<div class="d-flex justify-content-between align-items-center mb-3">

<h3><i class="fa fa-users"></i> Employees</h3>

<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployee">
<i class="fa fa-plus"></i> Add Employee
</button>

</div>

<div class="card shadow">

<div class="card-body">

<table id="employeeTable" class="table table-striped table-hover">

<thead class="table-dark">

<tr>
<th>#</th>
<th>Employee</th>
<th>Email</th>
<th>Salary</th>
<th>Actions</th>
</tr>

</thead>

<tbody>

<?php
$i=1;
while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $i++; ?></td>

<td>
<img src="../../assets/images/user.png" width="35" class="rounded-circle me-2">
<?php echo $row['name']; ?>
</td>

<td><?php echo $row['email']; ?></td>

<td>$<?php echo $row['salary']; ?></td>

<td>

<button class="btn btn-sm btn-warning"
onclick="editEmployee('<?php echo $row['id']; ?>','<?php echo $row['name']; ?>','<?php echo $row['email']; ?>','<?php echo $row['salary']; ?>')"
data-bs-toggle="modal"
data-bs-target="#editEmployee">

<i class="fa fa-edit"></i>

</button>

<a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger">
<i class="fa fa-trash"></i>
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>


<!-- ADD EMPLOYEE MODAL -->

<div class="modal fade" id="addEmployee">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header">
<h5>Add Employee</h5>
</div>

<div class="modal-body">

<form method="POST">

<input class="form-control mb-2" name="name" placeholder="Employee Name">

<input class="form-control mb-2" name="email" placeholder="Email">

<input class="form-control mb-2" name="salary" placeholder="Salary">

<button class="btn btn-success" name="add">Save Employee</button>

</form>

</div>

</div>

</div>

</div>


<!-- EDIT EMPLOYEE MODAL -->

<div class="modal fade" id="editEmployee">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header">
<h5>Edit Employee</h5>
</div>

<div class="modal-body">

<form method="POST">

<input type="hidden" name="id" id="edit_id">

<input class="form-control mb-2" name="name" id="edit_name">

<input class="form-control mb-2" name="email" id="edit_email">

<input class="form-control mb-2" name="salary" id="edit_salary">

<button class="btn btn-success" name="update">Update Employee</button>

</form>

</div>

</div>

</div>

</div>


<script>

function editEmployee(id,name,email,salary)
{
document.getElementById("edit_id").value=id;
document.getElementById("edit_name").value=name;
document.getElementById("edit_email").value=email;
document.getElementById("edit_salary").value=salary;
}

</script>

<?php include "../../layouts/footer.php"; ?>