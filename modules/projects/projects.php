<?php
include "../../config/db.php";
include "../../layouts/header.php";
include "../../layouts/navbar.php";
include "../../layouts/sidebar.php";
include "project_actions.php";

$projects = getProjects($conn);
?>

<div class="main">

<h3>Projects</h3>

<table class="table table-striped">

<tr>
<th>#</th>
<th>Project</th>
<th>Client</th>
<th>Status</th>
<th>Start</th>
<th>End</th>
<th>Actions</th>
</tr>

<?php
$i=1;

foreach($projects as $p){
?>

<tr>

<td><?php echo $i++; ?></td>

<td><?php echo $p['project_name']; ?></td>

<td><?php echo $p['client_name']; ?></td>

<td><?php echo $p['status']; ?></td>

<td><?php echo $p['start_date']; ?></td>

<td><?php echo $p['end_date']; ?></td>

<td>

<a href="project_view.php?id=<?php echo $p['id']; ?>"
class="btn btn-primary btn-sm">

View

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php include "../../layouts/footer.php"; ?>