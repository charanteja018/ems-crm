<nav class="navbar navbar-dark bg-dark px-3 fixed-top">
    <span class="navbar-brand fw-bold">
        <i class="fa fa-briefcase me-2"></i>EMS CRM
    </span>
    <div class="text-white">
        <i class="fa fa-user-circle me-1"></i>
        <?php echo isset($_SESSION['role']) ? ucfirst(htmlspecialchars($_SESSION['role'])) : 'Guest'; ?>
    </div>
</nav>