<?php
include "../../config/db.php";
include "../../layouts/header.php";
include "../../layouts/navbar.php";
include "../../layouts/sidebar.php";

// Admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}

$message = "";

/* ── ADD CLIENT ── */
if (isset($_POST['add'])) {
    $name    = trim($_POST['name'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $email   = trim($_POST['email'] ?? '');

    if (empty($name)) {
        $message = "<div class='alert alert-danger'>Client name is required.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO clients (client_name, company, email) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $company, $email);
        $stmt->execute();
        $stmt->close();
        $message = "<div class='alert alert-success'>Client added.</div>";
    }
}

/* ── UPDATE CLIENT ── */
if (isset($_POST['update'])) {
    $id      = (int)$_POST['id'];
    $name    = trim($_POST['name'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $email   = trim($_POST['email'] ?? '');

    if (empty($name)) {
        $message = "<div class='alert alert-danger'>Client name is required.</div>";
    } else {
        $stmt = $conn->prepare("UPDATE clients SET client_name = ?, company = ?, email = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $company, $email, $id);
        $stmt->execute();
        $stmt->close();
        $message = "<div class='alert alert-info'>Client updated.</div>";
    }
}

/* ── DELETE CLIENT ── */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM clients WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $message = "<div class='alert alert-warning'>Client deleted.</div>";
}

$result = mysqli_query($conn, "SELECT * FROM clients");
?>

<div class="main">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="fa fa-user"></i> Clients</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClient">
            <i class="fa fa-plus"></i> Add Client
        </button>
    </div>

    <?= $message ?>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle">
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
                    <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <img src="<?= BASE ?>/assets/images/user.png" width="35" class="rounded-circle me-2">
                            <?= htmlspecialchars($row['client_name']) ?>
                        </td>
                        <td><?= htmlspecialchars($row['company'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($row['email'] ?? '—') ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning"
                                onclick="editClient(
                                    '<?= $row['id'] ?>',
                                    '<?= htmlspecialchars($row['client_name'], ENT_QUOTES) ?>',
                                    '<?= htmlspecialchars($row['company'] ?? '', ENT_QUOTES) ?>',
                                    '<?= htmlspecialchars($row['email'] ?? '', ENT_QUOTES) ?>'
                                )"
                                data-bs-toggle="modal" data-bs-target="#editClient">
                                <i class="fa fa-edit"></i>
                            </button>
                            <a href="?delete=<?= $row['id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this client?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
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
                <h5 class="modal-title">Add Client</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input class="form-control mb-2" name="name" placeholder="Client Name" required>
                    <input class="form-control mb-2" name="company" placeholder="Company">
                    <input class="form-control mb-2" name="email" type="email" placeholder="Email">
                    <button class="btn btn-success w-100" name="add">Save Client</button>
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
                <h5 class="modal-title">Edit Client</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input type="hidden" name="id" id="edit_id">
                    <input class="form-control mb-2" name="name" id="edit_name" placeholder="Client Name" required>
                    <input class="form-control mb-2" name="company" id="edit_company" placeholder="Company">
                    <input class="form-control mb-2" name="email" id="edit_email" type="email" placeholder="Email">
                    <button class="btn btn-success w-100" name="update">Update Client</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editClient(id, name, company, email) {
    document.getElementById("edit_id").value      = id;
    document.getElementById("edit_name").value    = name;
    document.getElementById("edit_company").value = company;
    document.getElementById("edit_email").value   = email;
}
</script>

<?php include "../../layouts/footer.php"; ?>