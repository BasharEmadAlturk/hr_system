<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include_once 'config/db.php';

$role = $_SESSION['user']['role'];
$user_id = $_SESSION['user']['id'];

$month = $_GET['month'] ?? date('Y-m'); 


$where = ($role=='employee') ? "WHERE employee_id=$user_id" : "";

$report = $conn->query("
    SELECT 
        e.name,
        DATE_FORMAT(a.date, '%Y-%m') as month,
        SUM(a.status='Present') as present_days,
        SUM(a.status='Absent') as absent_days
    FROM attendance a
    JOIN employees e ON a.employee_id=e.id
    $where
    AND DATE_FORMAT(a.date, '%Y-%m')='$month'
    GROUP BY a.employee_id
");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Monthly Attendance Report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container mt-4">
<h3>Monthly Attendance Report (<?= htmlspecialchars($month) ?>)</h3>

<form method="get" class="mb-3">
    <label>Select Month:</label>
    <input type="month" name="month" value="<?= htmlspecialchars($month) ?>" class="form-control" style="width:200px;">
    <button class="btn btn-primary mt-2">View</button>
</form>

<table class="table table-striped">
<thead><tr><th>Employee</th><th>Month</th><th>Present Days</th><th>Absent Days</th></tr></thead>
<tbody>
<?php while($r=$report->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($r['name']) ?></td>
<td><?= htmlspecialchars($r['month']) ?></td>
<td><?= $r['present_days'] ?></td>
<td><?= $r['absent_days'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</body>
</html>
