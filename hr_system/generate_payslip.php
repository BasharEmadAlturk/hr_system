<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include_once 'config/db.php';

$role = $_SESSION['user']['role'];
$user_id = $_SESSION['user']['id'];

$id = (int)$_GET['id'];


if($role === 'employee'){
    $stmt = $conn->prepare("SELECT p.*, e.name FROM payroll p JOIN employees e ON p.employee_id=e.id WHERE p.id=? AND p.employee_id=?");
    $stmt->bind_param("ii",$id,$user_id);
} else {
    $stmt = $conn->prepare("SELECT p.*, e.name FROM payroll p JOIN employees e ON p.employee_id=e.id WHERE p.id=?");
    $stmt->bind_param("i",$id);
}

$stmt->execute();
$res = $stmt->get_result();
$r = $res->fetch_assoc();

if(!$r){ echo 'Not found or access denied'; exit; }
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Payslip</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Payslip</h3>
  <p><strong>Employee:</strong> <?= htmlspecialchars($r['name']) ?></p>
  <p><strong>Month:</strong> <?= htmlspecialchars($r['month']) ?></p>
  <p><strong>Basic Salary:</strong> <?= htmlspecialchars($r['basic_salary']) ?></p>
</div>
</body>
</html>
