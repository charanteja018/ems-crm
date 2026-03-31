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

/* ── ADD EMPLOYEE ── */
if (isset($_POST['add'])) {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $salary   = (int)($_POST['salary'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($username) || empty($password)) {
        $message = "<div class='alert alert-danger'>All fields are required.</div>";
    } else {
        // Check duplicate username
        $check = $conn->prepare("SELECT id FROM employees WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "<div class='alert alert-danger'>Username already exists!</div>";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO employees (name, email, salary, username, password, role) VALUES (?, ?, ?, ?, ?, 'employee')");
            $stmt->bind_param("ssiss", $name, $email, $salary, $username, $hashed);
            $stmt->execute();
            $stmt->close();
            $message = "<div class='alert alert-success'>Employee added successfully.</div>";
        }
        $check->close();
    }
}

/* ── UPDATE EMPLOYEE ── */
if (isset($_POST['update'])) {
    $id     = (int)$_POST['id'];
    $name   = trim($_POST['name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $salary = (int)($_POST['salary'] ?? 0);

    if (empty($name) || empty($email)) {
        $message = "<div class='alert alert-danger'>Name and email are required.</div>";
    } else {
        $stmt = $conn->prepare("UPDATE employees SET name = ?, email = ?, salary = ? WHERE id = ?");
        $stmt->bind_param("ssii", $name, $email, $salary, $id);
        $stmt->execute();
        $stmt->close();
        $message = "<div class='alert alert-info'>Employee updated.</div>";
    }
}

/* ── DELETE EMPLOYEE ── */
if (isset($_POST['delete'])) {
    $id = (int)$_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $message = "<div class='alert alert-warning'>Employee deleted.</div>";
}

$result = mysqli_query($conn, "SELECT * FROM employees");
?>

<div class="main">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="fa fa-users"></i> Employees</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployee">
            <i class="fa fa-plus"></i> Add Employee
        </button>
    </div>

    <?= $message ?>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle">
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
                    <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <img src="<?= BASE ?>/assets/images/user.png" width="35" class="rounded-circle me-2">
                            <?= htmlspecialchars($row['name']) ?>
                        </td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td>$<?= number_format($row['salary']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning"
                                onclick="editEmployee(
                                    '<?= $row['id'] ?>',
                                    '<?= htmlspecialchars($row['name'], ENT_QUOTES) ?>',
                                    '<?= htmlspecialchars($row['email'], ENT_QUOTES) ?>',
                                    '<?= (int)$row['salary'] ?>'
                                )"
                                data-bs-toggle="modal" data-bs-target="#editEmployee">
                                <i class="fa fa-edit"></i>
                            </button>
                            <form method="POST" style="display:inline;"
                                  onsubmit="return confirm('Delete this employee?')">
                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                <button class="btn btn-sm btn-danger" name="delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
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
                <h5 class="modal-title">Add Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input class="form-control mb-2" name="name" placeholder="Employee Name" required>
                    <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
                    <input class="form-control mb-2" name="salary" type="number" min="0" placeholder="Salary" required>
                    <input class="form-control mb-2" name="username" placeholder="Username (Login ID)" required>
                    <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
                    <button class="btn btn-success w-100" name="add">Save Employee</button>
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
                <h5 class="modal-title">Edit Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input type="hidden" name="id" id="edit_id">
                    <input class="form-control mb-2" name="name" id="edit_name" placeholder="Name" required>
                    <input class="form-control mb-2" name="email" id="edit_email" type="email" placeholder="Email" required>
                    <input class="form-control mb-2" name="salary" id="edit_salary" type="number" min="0" placeholder="Salary" required>
                    <button class="btn btn-success w-100" name="update">Update Employee</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editEmployee(id, name, email, salary) {
    document.getElementById("edit_id").value    = id;
    document.getElementById("edit_name").value  = name;
    document.getElementById("edit_email").value = email;
    document.getElementById("edit_salary").value = salary;
}
</script>

<?php include "../../layouts/footer.php"; ?>