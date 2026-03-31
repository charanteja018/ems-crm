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

/* ── ADD PROJECT ── */
if (isset($_POST['add_project'])) {
    $name    = trim($_POST['project_name'] ?? '');
    $emp     = (int)($_POST['employee_id'] ?? 0);
    $status  = trim($_POST['status'] ?? '');
    $start   = $_POST['start_date'] ?? '';
    $end     = $_POST['end_date'] ?? '';
    $flyers  = (int)($_POST['flyers_per_day'] ?? 0);
    $type    = in_array($_POST['work_type'] ?? '', ['daily','monthly']) ? $_POST['work_type'] : 'daily';

    if (empty($name)) {
        $message = "<div class='alert alert-danger'>Project name is required.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO projects (project_name, employee_id, status, start_date, end_date, flyers_per_day, work_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssds", $name, $emp, $status, $start, $end, $flyers, $type);
        $stmt->execute();
        $stmt->close();
        $message = "<div class='alert alert-success'>Project added.</div>";
    }
}

/* ── UPDATE PROJECT ── */
if (isset($_POST['update_project'])) {
    $id     = (int)$_POST['id'];
    $name   = trim($_POST['project_name'] ?? '');
    $emp    = (int)($_POST['employee_id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    $start  = $_POST['start_date'] ?? '';
    $end    = $_POST['end_date'] ?? '';
    $flyers = (int)($_POST['flyers_per_day'] ?? 0);
    $type   = in_array($_POST['work_type'] ?? '', ['daily','monthly']) ? $_POST['work_type'] : 'daily';

    if (empty($name)) {
        $message = "<div class='alert alert-danger'>Project name is required.</div>";
    } else {
        $stmt = $conn->prepare("UPDATE projects SET project_name=?, employee_id=?, status=?, start_date=?, end_date=?, flyers_per_day=?, work_type=? WHERE id=?");
        $stmt->bind_param("sisssdsi", $name, $emp, $status, $start, $end, $flyers, $type, $id);
        $stmt->execute();
        $stmt->close();
        $message = "<div class='alert alert-info'>Project updated.</div>";
    }
}

/* ── DELETE PROJECT ── */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $message = "<div class='alert alert-warning'>Project deleted.</div>";
}

$result = mysqli_query($conn, "
    SELECT p.*, e.name AS employee_name
    FROM projects p
    LEFT JOIN employees e ON p.employee_id = e.id
");
?>

<div class="main">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>📁 Projects</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProject">
            ➕ Add Project
        </button>
    </div>

    <?= $message ?>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Project</th>
                        <th>Employee</th>
                        <th>Status</th>
                        <th>Flyers/Day</th>
                        <th>Monthly</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; while ($row = mysqli_fetch_assoc($result)):
                        $monthly = (int)$row['flyers_per_day'] * 30;
                    ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['project_name']) ?></td>
                        <td><?= htmlspecialchars($row['employee_name'] ?? 'Not Assigned') ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td><?= (int)$row['flyers_per_day'] ?></td>
                        <td><?= $monthly ?></td>
                        <td><?= ucfirst(htmlspecialchars($row['work_type'])) ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm"
                                onclick="editProject(
                                    '<?= $row['id'] ?>',
                                    '<?= htmlspecialchars($row['project_name'], ENT_QUOTES) ?>',
                                    '<?= (int)$row['employee_id'] ?>',
                                    '<?= htmlspecialchars($row['status'], ENT_QUOTES) ?>',
                                    '<?= $row['start_date'] ?>',
                                    '<?= $row['end_date'] ?>',
                                    '<?= (int)$row['flyers_per_day'] ?>',
                                    '<?= htmlspecialchars($row['work_type'], ENT_QUOTES) ?>'
                                )"
                                data-bs-toggle="modal" data-bs-target="#editProject">
                                Edit
                            </button>
                            <a href="?delete=<?= $row['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this project?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ADD PROJECT MODAL -->
<div class="modal fade" id="addProject">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input class="form-control mb-2" name="project_name" placeholder="Project Name" required>
                    <select class="form-control mb-2" name="employee_id">
                        <option value="">Select Employee</option>
                        <?php
                        $emps = mysqli_query($conn, "SELECT id, name FROM employees");
                        while ($e = mysqli_fetch_assoc($emps)):
                        ?>
                        <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input class="form-control mb-2" name="status" placeholder="Status">
                    <label class="form-label">Start Date</label>
                    <input type="date" class="form-control mb-2" name="start_date">
                    <label class="form-label">End Date</label>
                    <input type="date" class="form-control mb-2" name="end_date">
                    <input class="form-control mb-2" name="flyers_per_day" type="number" min="0" placeholder="Flyers per day">
                    <select class="form-control mb-2" name="work_type">
                        <option value="daily">Daily</option>
                        <option value="monthly">Monthly</option>
                    </select>
                    <button class="btn btn-success w-100" name="add_project">Save Project</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- EDIT PROJECT MODAL -->
<div class="modal fade" id="editProject">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input type="hidden" name="id" id="edit_id">
                    <input class="form-control mb-2" name="project_name" id="edit_name" required>
                    <select class="form-control mb-2" name="employee_id" id="edit_employee">
                        <?php
                        $emps = mysqli_query($conn, "SELECT id, name FROM employees");
                        while ($e = mysqli_fetch_assoc($emps)):
                        ?>
                        <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input class="form-control mb-2" name="status" id="edit_status">
                    <input type="date" class="form-control mb-2" name="start_date" id="edit_start">
                    <input type="date" class="form-control mb-2" name="end_date" id="edit_end">
                    <input class="form-control mb-2" name="flyers_per_day" id="edit_flyers" type="number" min="0">
                    <select class="form-control mb-2" name="work_type" id="edit_type">
                        <option value="daily">Daily</option>
                        <option value="monthly">Monthly</option>
                    </select>
                    <button class="btn btn-success w-100" name="update_project">Update Project</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editProject(id, name, emp, status, start, end, flyers, type) {
    document.getElementById("edit_id").value       = id;
    document.getElementById("edit_name").value     = name;
    document.getElementById("edit_employee").value = emp;
    document.getElementById("edit_status").value   = status;
    document.getElementById("edit_start").value    = start;
    document.getElementById("edit_end").value      = end;
    document.getElementById("edit_flyers").value   = flyers;
    document.getElementById("edit_type").value     = type;
}
</script>

<?php include "../../layouts/footer.php"; ?>