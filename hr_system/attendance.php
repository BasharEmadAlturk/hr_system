<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include_once 'config/db.php';

$role = $_SESSION['user']['role'];
$user_id = $_SESSION['user']['id'];

$msg='';
if(isset($_POST['mark']) && in_array($role, ['admin','hr'])){
    $emp = (int)$_POST['employee_id'];
    $status = $conn->real_escape_string($_POST['status']);
    $date = $_POST['date'] ?: date('Y-m-d');

    $exists = $conn->query("SELECT * FROM attendance WHERE employee_id=$emp AND date='$date'")->num_rows;
    if(!$exists){
        $conn->query("INSERT INTO attendance (employee_id,date,status) VALUES ($emp,'$date','$status')");
        $msg='Attendance marked';
    } else {
        $msg='Attendance already marked for this employee on this date';
    }
}


if($role == 'employee'){
    $employees = $conn->query("SELECT * FROM employees WHERE id=$user_id");
    $records = $conn->query("SELECT a.*, e.name FROM attendance a JOIN employees e ON a.employee_id=e.id WHERE a.employee_id=$user_id ORDER BY a.date DESC LIMIT 50");
} else {
    $employees = $conn->query("SELECT * FROM employees");
    $records = $conn->query("SELECT a.*, e.name FROM attendance a JOIN employees e ON a.employee_id=e.id ORDER BY a.date DESC LIMIT 50");
}

$month = $_GET['month'] ?? date('Y-m');
$monthly_records = $conn->query("
  SELECT a.*, e.name 
  FROM attendance a 
  JOIN employees e ON a.employee_id=e.id 
  WHERE DATE_FORMAT(a.date,'%Y-%m')='$month' 
  ORDER BY a.date
");

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Attendance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container mt-4">
  <h3>Attendance</h3>
  <?php if($msg) echo '<div class="alert alert-info">'.htmlspecialchars($msg).'</div>'; ?>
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
        <div class="mb-2"><label>Date</label><input type="date" name="date" class="form-control"></div>
        <div class="mb-2">
          <label>Status</label>
          <select name="status" class="form-select"><option>Present</option><option>Absent</option></select>
        </div>
        <button class="btn btn-primary" name="mark">Mark Attendance</button>
      </form>
      <?php else: ?>
      <form method="post">
        <div class="mb-2">
          <label>Date</label>
          <input type="date" name="date" class="form-control">
        </div>
        <div class="mb-2">
          <label>Status</label>
          <select name="status" class="form-select"><option>Present</option><option>Absent</option></select>
        </div>
        <button class="btn btn-primary" name="mark" disabled>Mark Attendance</button>
        <p class="text-muted mt-2">You cannot mark other employees' attendance.</p>
      </form>
      <?php endif; ?>
    </div>
    <div class="col-md-8">
      <table class="table table-striped">
        <thead><tr><th>Date</th><th>Employee</th><th>Status</th></tr></thead>
        <tbody>
        <?php while($r=$records->fetch_assoc()): ?>
          <tr>
            <td><?= $r['date'] ?></td>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= $r['status'] ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
