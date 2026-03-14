<?php
include "../../config/db.php";
include "../../layouts/header.php";
include "../../layouts/navbar.php";
include "../../layouts/sidebar.php";

/* ADD CLIENT */
if(isset($_POST['add'])){
$name=$_POST['name'];
$company=$_POST['company'];
$email=$_POST['email'];

mysqli_query($conn,"INSERT INTO clients(client_name,company,email)
VALUES('$name','$company','$email')");
}

/* UPDATE CLIENT */
if(isset($_POST['update'])){
$id=$_POST['id'];
$name=$_POST['name'];
$company=$_POST['company'];
$email=$_POST['email'];

mysqli_query($conn,"UPDATE clients SET
client_name='$name',
company='$company',
email='$email'
WHERE id=$id");
}

/* DELETE CLIENT */
if(isset($_GET['delete'])){
$id=$_GET['delete'];
mysqli_query($conn,"DELETE FROM clients WHERE id=$id");
}

$result=mysqli_query($conn,"SELECT * FROM clients");
?>

<div class="main">

<div class="d-flex justify-content-between align-items-center mb-3">

<h3><i class="fa fa-user"></i> Clients</h3>

<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClient">
<i class="fa fa-plus"></i> Add Client
</button>

</div>

<div class="card shadow">

<div class="card-body">

<table id="clientTable" class="table table-striped table-hover">

<thead class="table-dark">

<tr>
<th>#</th>
<th>Client Name</th>
<th>Company</th>
<th>Email</th>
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
<?php echo $row['client_name']; ?>
</td>

<td><?php echo $row['company']; ?></td>

<td><?php echo $row['email']; ?></td>

<td>

<button class="btn btn-sm btn-warning"
onclick="editClient('<?php echo $row['id']; ?>',
'<?php echo $row['client_name']; ?>',
'<?php echo $row['company']; ?>',
'<?php echo $row['email']; ?>')"
data-bs-toggle="modal"
data-bs-target="#editClient">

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


<!-- ADD CLIENT MODAL -->

<div class="modal fade" id="addClient">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header">
<h5>Add Client</h5>
</div>

<div class="modal-body">

<form method="POST">

<input class="form-control mb-2" name="name" placeholder="Client Name">

<input class="form-control mb-2" name="company" placeholder="Company">

<input class="form-control mb-2" name="email" placeholder="Email">

<button class="btn btn-success" name="add">Save Client</button>

</form>

</div>

</div>

</div>

</div>


<!-- EDIT CLIENT MODAL -->

<div class="modal fade" id="editClient">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header">
<h5>Edit Client</h5>
</div>

<div class="modal-body">

<form method="POST">

<input type="hidden" name="id" id="edit_id">

<input class="form-control mb-2" name="name" id="edit_name">

<input class="form-control mb-2" name="company" id="edit_company">

<input class="form-control mb-2" name="email" id="edit_email">

<button class="btn btn-success" name="update">Update Client</button>

</form>

</div>

</div>

</div>

</div>


<script>

function editClient(id,name,company,email){

document.getElementById("edit_id").value=id;
document.getElementById("edit_name").value=name;
document.getElementById("edit_company").value=company;
document.getElementById("edit_email").value=email;

}

</script>

<?php include "../../layouts/footer.php"; ?>