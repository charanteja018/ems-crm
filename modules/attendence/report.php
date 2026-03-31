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

$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date("m");
$year  = isset($_GET['year'])  ? (int)$_GET['year']  : (int)date("Y");

$stmt = $conn->prepare("
    SELECT e.name,
           COUNT(a.id)           AS days_present,
           SUM(a.working_hours)  AS total_hours
    FROM employees e
    LEFT JOIN attendance a
        ON e.id = a.employee_id
        AND MONTH(a.date) = ?
        AND YEAR(a.date)  = ?
    GROUP BY e.id
    ORDER BY e.name
");
$stmt->bind_param("ii", $month, $year);
$stmt->execute();
$query = $stmt->get_result();
?>

<div class="main">
    <h2 class="mb-3">Monthly Report</h2>

    <form method="GET" class="d-flex gap-2 mb-4 flex-wrap">
        <select name="month" class="form-control" style="width:150px;">
            <?php for ($m = 1; $m <= 12; $m++): ?>
            <option value="<?= $m ?>" <?= $month == $m ? 'selected' : '' ?>>
                <?= date("F", mktime(0,0,0,$m,1)) ?>
            </option>
            <?php endfor; ?>
        </select>
        <select name="year" class="form-control" style="width:110px;">
            <?php for ($y = 2023; $y <= date("Y"); $y++): ?>
            <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>
        <button class="btn btn-primary">View Report</button>
    </form>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Employee</th>
                        <th>Days Present</th>
                        <th>Total Hours</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $query->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= (int)$row['days_present'] ?></td>
                        <td><?= round((float)$row['total_hours'], 2) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "../../layouts/footer.php"; ?>