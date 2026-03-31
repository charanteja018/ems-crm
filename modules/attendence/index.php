<?php
include "../../config/db.php";
include "../../layouts/header.php";
include "../../layouts/navbar.php";
include "../../layouts/sidebar.php";

// Must be logged in
if (!isset($_SESSION['role'])) {
    header("Location: ../../login.php");
    exit();
}

$isAdmin = $_SESSION['role'] === 'admin';
$userId  = (int)$_SESSION['user_id'];

// Build filter conditions using prepared statement params
$params      = [];
$paramTypes  = "";
$conditions  = "WHERE 1=1";

// Employees only see their own records
if (!$isAdmin) {
    $conditions .= " AND a.employee_id = ?";
    $paramTypes  .= "i";
    $params[]    = $userId;
}

$month = isset($_GET['month']) ? (int)$_GET['month'] : 0;
$year  = isset($_GET['year'])  ? (int)$_GET['year']  : 0;

if ($month > 0) {
    $conditions .= " AND MONTH(a.date) = ?";
    $paramTypes  .= "i";
    $params[]    = $month;
}
if ($year > 0) {
    $conditions .= " AND YEAR(a.date) = ?";
    $paramTypes  .= "i";
    $params[]    = $year;
}

// Main attendance query
$sql  = "SELECT a.*, e.name FROM attendance a JOIN employees e ON a.employee_id = e.id $conditions ORDER BY a.date DESC";
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($paramTypes, ...$params);
}
$stmt->execute();
$query = $stmt->get_result();

// Summary query
$sumSql  = "SELECT COUNT(*) as total_days, SUM(status='Present') as present_days, SUM(status='Half Day') as half_days FROM attendance a $conditions";
$sumStmt = $conn->prepare($sumSql);
if (!empty($params)) {
    $sumStmt->bind_param($paramTypes, ...$params);
}
$sumStmt->execute();
$data = $sumStmt->get_result()->fetch_assoc();
?>

<div class="main">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Attendance</h2>
        <?php if ($isAdmin): ?>
            <a href="mark.php" class="btn btn-primary">Mark Attendance</a>
        <?php endif; ?>
    </div>

    <!-- Filter -->
    <form method="GET" class="mb-3 d-flex gap-2 flex-wrap">
        <select name="month" class="form-control" style="width:150px;">
            <option value="">All Months</option>
            <?php for ($m = 1; $m <= 12; $m++): ?>
            <option value="<?= $m ?>" <?= $month == $m ? 'selected' : '' ?>>
                <?= date("F", mktime(0,0,0,$m,1)) ?>
            </option>
            <?php endfor; ?>
        </select>

        <select name="year" class="form-control" style="width:110px;">
            <option value="">All Years</option>
            <?php for ($y = 2023; $y <= date("Y"); $y++): ?>
            <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>

        <button class="btn btn-primary">Filter</button>
        <a href="index.php" class="btn btn-secondary">Reset</a>
    </form>

    <!-- Summary -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card p-3 bg-success text-white">Present: <?= (int)$data['present_days'] ?></div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 bg-warning text-dark">Half Days: <?= (int)$data['half_days'] ?></div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 bg-primary text-white">Total: <?= (int)$data['total_days'] ?></div>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                        <th>Hours</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $query->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['date']) ?></td>
                        <td><?= htmlspecialchars($row['check_in']) ?></td>
                        <td><?= htmlspecialchars($row['check_out']) ?></td>
                        <td>
                            <?php
                            $badge = match($row['status']) {
                                'Present'  => 'success',
                                'Half Day' => 'warning',
                                default    => 'secondary'
                            };
                            ?>
                            <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($row['status']) ?></span>
                        </td>
                        <td><?= number_format((float)$row['working_hours'], 2) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "../../layouts/footer.php"; ?>