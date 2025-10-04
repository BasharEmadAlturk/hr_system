<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include_once 'config/db.php';

$role = $_SESSION['user']['role'];
$user_id = $_SESSION['user']['id'];

// منع الموظفين العاديين من الدخول
if($role === 'employee'){
    header('Location: dashboard.php'); exit;
}

$err=''; $msg='';

// handle add
if(isset($_POST['add']) && in_array($role,['admin','hr'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $dept = (int)$_POST['department_id'];
    $salary = (float)$_POST['salary'];
    $conn->query("INSERT INTO employees (name,email,phone,department_id,salary) VALUES ('$name','$email','$phone',$dept,$salary)");
    $msg = 'Employee added';
}

// handle delete
if(isset($_GET['delete']) && in_array($role,['admin','hr'])){
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM employees WHERE id=$id");
    header('Location: employees.php'); exit;
}

$departments = $conn->query("SELECT * FROM departments");
$employees = $conn->query("SELECT e.*, d.name as dept FROM employees e LEFT JOIN departments d ON e.department_id=d.id");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Employees - HR System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container mt-4">
  <h3>Employees</h3>
  <?php if($msg) echo '<div class="alert alert-success">'.htmlspecialchars($msg).'</div>'; ?>
  <div class="row">
    <div class="col-md-5">
      <?php if(in_array($role,['admin','hr'])): ?>
      <form method="post">
        <div class="mb-2"><label>Name</label><input name="name" class="form-control" required></div>
        <div class="mb-2"><label>Email</label><input name="email" class="form-control"></div>
        <div class="mb-2"><label>Phone</label><input name="phone" class="form-control"></div>
        <div class="mb-2"><label>Department</label>
          <select name="department_id" class="form-select">
            <?php while($d=$departments->fetch_assoc()){ echo '<option value="'.$d['id'].'">'.htmlspecialchars($d['name']).'</option>'; } ?>
          </select>
        </div>
        <div class="mb-2"><label>Salary</label><input name="salary" class="form-control" type="number" step="0.01"></div>
        <button class="btn btn-primary" name="add">Add Employee</button>
      </form>
      <?php else: ?>
      <p class="text-muted">You do not have permission to add employees.</p>
      <?php endif; ?>
    </div>
    <div class="col-md-7">
      <table class="table table-striped">
        <thead><tr><th>#</th><th>Name</th><th>Dept</th><th>Salary</th><th>Actions</th></tr></thead>
        <tbody>
<?php while($e = $employees->fetch_assoc()): ?>
<tr>
  <td><?= $e['id'] ?></td>
  <td><?= htmlspecialchars($e['name']) ?></td>
  <td><?= htmlspecialchars($e['dept']) ?></td>
  <td><?= htmlspecialchars($e['salary']) ?></td>
  <td>
    <?php if(in_array($role,['admin','hr'])): ?>
    <a class="btn btn-sm btn-secondary" href="edit_employee.php?id=<?= $e['id'] ?>">Edit</a>
    <a class="btn btn-sm btn-danger" href="employees.php?delete=<?= $e['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
    <?php else: ?>
    <span class="text-muted">No Actions</span>
    <?php endif; ?>
  </td>
</tr>
<?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body></html>
