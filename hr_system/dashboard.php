<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include_once 'config/db.php';

$role = $_SESSION['user']['role'];
$user_id = $_SESSION['user']['id'];


if($role == 'employee'){
    $totalEmployees = 1; 
    $totalDepartments = $conn->query("SELECT COUNT(*) as c FROM departments")->fetch_assoc()['c'];
    $pendingLeaves = $conn->query("SELECT COUNT(*) as c FROM leaves WHERE status='Pending' AND employee_id=$user_id")->fetch_assoc()['c'];

    $res = $conn->query("SELECT e.name as en, d.name as dn, e.salary FROM employees e LEFT JOIN departments d ON e.department_id=d.id WHERE e.id=$user_id");
} else { 
    $totalEmployees = $conn->query("SELECT COUNT(*) as c FROM employees")->fetch_assoc()['c'];
    $totalDepartments = $conn->query("SELECT COUNT(*) as c FROM departments")->fetch_assoc()['c'];
    $pendingLeaves = $conn->query("SELECT COUNT(*) as c FROM leaves WHERE status='Pending'")->fetch_assoc()['c'];

    $res = $conn->query("SELECT e.name as en, d.name as dn, e.salary FROM employees e LEFT JOIN departments d ON e.department_id=d.id");
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - HR System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-4">
      <div class="card text-white bg-primary mb-3">
        <div class="card-body">
          <h5 class="card-title">Total Employees</h5>
          <p class="card-text fs-3"><?= $totalEmployees ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-success mb-3">
        <div class="card-body">
          <h5 class="card-title">Total Departments</h5>
          <p class="card-text fs-3"><?= $totalDepartments ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-warning mb-3">
        <div class="card-body">
          <h5 class="card-title">Pending Leaves</h5>
          <p class="card-text fs-3"><?= $pendingLeaves ?></p>
        </div>
      </div>
    </div>
  </div>

  <h4>Employees by Department</h4>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>Employee</th><th>Department</th><th>Salary</th></tr></thead>
      <tbody>
<?php
while($r = $res->fetch_assoc()){
    echo '<tr><td>'.htmlspecialchars($r['en']).'</td><td>'.htmlspecialchars($r['dn']).'</td><td>'.htmlspecialchars($r['salary']).'</td></tr>';
}
?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
