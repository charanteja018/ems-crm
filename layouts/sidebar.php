<div class="sidebar">
    <h4 class="logo text-white">EMS CRM</h4>
    <ul>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
            <li><a href="<?= BASE ?>/dashboard.php"><i class="fa fa-home me-2"></i> Dashboard</a></li>
            <li><a href="<?= BASE ?>/modules/employees/employees.php"><i class="fa fa-users me-2"></i> Employees</a></li>
            <li><a href="<?= BASE ?>/modules/clients/clients.php"><i class="fa fa-user me-2"></i> Clients</a></li>
            <li><a href="<?= BASE ?>/modules/projects/projects.php"><i class="fa fa-folder me-2"></i> Projects</a></li>

            <li><a href="<?= BASE ?>/modules/attendence/index.php"><i class="fa fa-clock me-2"></i> Attendance</a></li>
        <?php } ?>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'employee') { ?>
            <li><a href="<?= BASE ?>/modules/attendence/mark.php"><i class="fa fa-check-circle me-2"></i> Mark Attendance</a></li>
            <li><a href="<?= BASE ?>/modules/attendence/index.php"><i class="fa fa-clock me-2"></i> My Attendance</a></li>
        <?php } ?>

        <li><a href="<?= BASE ?>/logout.php"><i class="fa fa-sign-out-alt me-2"></i> Logout</a></li>
    </ul>
</div>