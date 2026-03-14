<?php
session_start();

include "config/db.php";

include "layouts/header.php";
include "layouts/navbar.php";
include "layouts/sidebar.php";

$employees=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM employees"));
$clients=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM clients"));
$projects=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM projects"));
?>

<div class="main">

<h2>Dashboard</h2>

<div class="row">

<div class="col-md-4">

<div class="card stat-card blue">

<h5>Total Employees</h5>

<h2><?php echo $employees; ?></h2>

</div>

</div>


<div class="col-md-4">

<div class="card stat-card green">

<h5>Total Clients</h5>

<h2><?php echo $clients; ?></h2>

</div>

</div>


<div class="col-md-4">

<div class="card stat-card orange">

<h5>Total Projects</h5>

<h2><?php echo $projects; ?></h2>

</div>

</div>

</div>


<div class="mt-5">

<canvas id="projectChart"></canvas>

</div>

</div>

<?php include "layouts/footer.php"; ?>