<?php
include "../../config/db.php";
include "../../layouts/header.php";
include "../../layouts/navbar.php";
include "../../layouts/sidebar.php";

if(!isset($_GET['id'])){
die("Project not found");
}

$project_id = $_GET['id'];

$project=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT projects.*, clients.client_name
FROM projects
LEFT JOIN clients ON projects.client_id=clients.id
WHERE projects.id=$project_id
"));
?>

<div class="main">

<h3><?php echo $project['project_name']; ?></h3>

<p><b>Client:</b> <?php echo $project['client_name']; ?></p>

<p><b>Status:</b> <?php echo $project['status']; ?></p>

<p><b>Start:</b> <?php echo $project['start_date']; ?></p>

<p><b>End:</b> <?php echo $project['end_date']; ?></p>

</div>

<?php include "../../layouts/footer.php"; ?>