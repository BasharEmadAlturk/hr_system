<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include_once 'config/db.php';

$role = $_SESSION['user']['role'];
$user_id = $_SESSION['user']['id']; 

$msg='';
if(isset($_POST['set']) && in_array($role, ['admin','hr'])){
    $emp = (int)$_POST['employee_id'];
    $salary = (float)$_POST['basic_salary'];
    $month = $conn->real_escape_string($_POST['month']);
    $conn->query("INSERT INTO payroll (employee_id,basic_salary,month) VALUES ($emp,$salary,'$month')");
    $msg='Payroll record created';
}


if($role == 'employee'){
    $employees = $conn->query("SELECT * FROM employees WHERE id=$user_id");
    $records = $conn->query("SELECT p.*, e.name FROM payroll p JOIN employees e ON p.employee_id=e.id WHERE p.employee_id=$user_id ORDER BY p.created_at DESC");
} else {
    $employees = $conn->query("SELECT * FROM employees");
    $records = $conn->query("SELECT p.*, e.name FROM payroll p JOIN employees e ON p.employee_id=e.id ORDER BY p.created_at DESC");
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Payroll</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container mt-4">
  <h3>Payroll</h3>
  <?php if($msg) echo '<div class="alert alert-success">'.htmlspecialchars($msg).'</div>'; ?>
  <div class="row">
    <div class="col-md-4">
      <?php if(in_array($role, ['admin','hr'])): ?>
      <form method="post">
        <div class="mb-2">
          <label>Employee</label>
          <select name="employee_id" class="form-select">
            <?php while($e=$employees->fetch_assoc()){ echo '<option value="'.$e['id'].'">'.htmlspecialchars($e['name']).'</option>'; } ?>
          </select>
        </div>
        <div class="mb-2"><label>Basic Salary</label><input name="basic_salary" type="number" step="0.01" class="form-control" required></div>
        <div class="mb-2"><label>Month (e.g. 2025-09)</label><input name="month" class="form-control" required></div>
        <button class="btn btn-primary" name="set">Set Payroll</button>
      </form>
      <?php else: ?>
      <p class="text-muted">You cannot modify payroll records.</p>
      <?php endif; ?>
    </div>
    <div class="col-md-8">
      <table class="table table-striped">
        <thead><tr><th>ID</th><th>Employee</th><th>Salary</th><th>Month</th></tr></thead>
        <tbody>
        <?php while($r=$records->fetch_assoc()): ?>
          <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= $r['basic_salary'] ?></td>
            <td><?= $r['month'] ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
