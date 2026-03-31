<?php
include "../../config/db.php";
include "../../layouts/header.php";
include "../../layouts/navbar.php";
include "../../layouts/sidebar.php";

// Both admin and employee can access — just must be logged in
if (!isset($_SESSION['role'])) {
    header("Location: ../../login.php");
    exit();
}

$isAdmin = $_SESSION['role'] === 'admin';
$message = "";

if (isset($_POST['mark'])) {

    // Admin can mark for any employee; employee can only mark for themselves
    $employee_id = $isAdmin ? (int)$_POST['employee_id'] : (int)$_SESSION['user_id'];
    $check_in    = $_POST['check_in'] ?? '';
    $check_out   = $_POST['check_out'] ?? '';
    $date        = date("Y-m-d");

    if (empty($check_in) || empty($check_out)) {
        $message = "<div class='alert alert-danger'>Check-in and check-out times are required.</div>";
    } elseif ($check_out <= $check_in) {
        $message = "<div class='alert alert-danger'>Check-out time must be after check-in time.</div>";
    } else {
        $hours  = (strtotime($check_out) - strtotime($check_in)) / 3600;
        $status = ($hours >= 8) ? "Present" : "Half Day";

        // Check if already marked today
        $check = $conn->prepare("SELECT id FROM attendance WHERE employee_id = ? AND date = ?");
        $check->bind_param("is", $employee_id, $date);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "<div class='alert alert-warning'>Attendance already marked for today.</div>";
        } else {
            $stmt = $conn->prepare("INSERT INTO attendance (employee_id, date, check_in, check_out, status, working_hours) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssd", $employee_id, $date, $check_in, $check_out, $status, $hours);
            $stmt->execute();
            $stmt->close();
            $message = "<div class='alert alert-success'>Attendance marked as <strong>" . htmlspecialchars($status) . "</strong> (" . round($hours, 2) . " hrs).</div>";
        }
        $check->close();
    }
}

// For admin: fetch all employees for the dropdown
if ($isAdmin) {
    $employees = mysqli_query($conn, "SELECT id, name FROM employees ORDER BY name");
}

// For employee: fetch their own name to display
if (!$isAdmin) {
    $empId = (int)$_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT name FROM employees WHERE id = ?");
    $stmt->bind_param("i", $empId);
    $stmt->execute();
    $empName = $stmt->get_result()->fetch_assoc()['name'] ?? 'Unknown';
    $stmt->close();
}
?>

<div class="main">
    <h2 class="mb-4">Mark Attendance</h2>

    <?= $message ?>

    <div class="card shadow p-4" style="max-width:500px;">
        <form method="POST">

            <?php if ($isAdmin): ?>
                <!-- Admin sees employee dropdown -->
                <div class="mb-3">
                    <label class="form-label">Employee</label>
                    <select name="employee_id" class="form-control" required>
                        <option value="">Select Employee</option>
                        <?php while ($e = mysqli_fetch_assoc($employees)): ?>
                        <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            <?php else: ?>
                <!-- Employee sees their own name (read-only) -->
                <div class="mb-3">
                    <label class="form-label">Employee</label>
                    <input type="text" class="form-control"
                           value="<?= htmlspecialchars($empName) ?>" disabled>
                </div>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Check In</label>
                <input type="time" name="check_in" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Check Out</label>
                <input type="time" name="check_out" class="form-control" required>
            </div>

            <button class="btn btn-success w-100" name="mark">Mark Attendance</button>
        </form>
    </div>

    <?php if (!$isAdmin): ?>
    <p class="text-muted mt-3" style="max-width:500px;">
        <i class="fa fa-info-circle"></i>
        Today's date <strong><?= date("d M Y") ?></strong> will be recorded automatically.
        You can only mark attendance once per day.
    </p>
    <?php endif; ?>
</div>

<?php include "../../layouts/footer.php"; ?>