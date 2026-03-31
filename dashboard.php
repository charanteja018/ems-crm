<?php
session_start();
include "config/db.php";

// Protect page — admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "layouts/header.php";
include "layouts/navbar.php";
include "layouts/sidebar.php";

// Stats
$employees = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM employees"));
$clients   = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM clients"));
$projects  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM projects"));
?>

<div class="main">
    <h2 class="mb-4">Dashboard</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="card stat-card blue">
                <h5><i class="fa fa-users me-2"></i>Total Employees</h5>
                <h2><?= (int)$employees ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card green">
                <h5><i class="fa fa-user me-2"></i>Total Clients</h5>
                <h2><?= (int)$clients ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card orange">
                <h5><i class="fa fa-folder me-2"></i>Total Projects</h5>
                <h2><?= (int)$projects ?></h2>
            </div>
        </div>
    </div>

    <div class="card shadow mt-4 p-3">
        <canvas id="chart"></canvas>
    </div>
</div>

<?php
// Pass real stats to JS via inline script
echo "<script>
var crmStats = {
    employees: " . (int)$employees . ",
    clients: "   . (int)$clients   . ",
    projects: "  . (int)$projects  . "
};
</script>";

include "layouts/footer.php";
?>