<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include_once 'config/db.php';

$role = $_SESSION['user']['role'];
$id = (int)$_GET['id'];

// منع الموظف العادي من الوصول
if($role === 'employee'){
    header('Location: dashboard.php'); exit;
}

$err=''; $msg='';
if(isset($_POST['save']) && in_array($role, ['admin','hr'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $dept = (int)$_POST['department_id'];
    $salary = (float)$_POST['salary'];
    $conn->query("UPDATE employees SET name='$name', email='$email', phone='$phone', department_id=$dept, salary=$salary WHERE id=$id");
    header('Location: employees.php'); exit;
}

$emp = $conn->query("SELECT * FROM employees WHERE id=$id")->fetch_assoc();
$departments = $conn->query("SELECT * FROM departments");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Employee</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container mt-4">
  <h3>Edit Employee</h3>
  <form method="post">
    <div class="mb-2"><label>Name</label><input name="name" class="form-control" value="<?= htmlspecialchars($emp['name']) ?>" required></div>
    <div class="mb-2"><label>Email</label><input name="email" class="form-control" value="<?= htmlspecialchars($emp['email']) ?>"></div>
    <div class="mb-2"><label>Phone</label><input name="phone" class="form-control" value="<?= htmlspecialchars($emp['phone']) ?>"></div>
    <div class="mb-2"><label>Department</label>
      <select name="department_id" class="form-select">
        <?php while($d=$departments->fetch_assoc()){
            $sel = ($d['id']==$emp['department_id'])? 'selected':'';
            echo '<option value="'.$d['id'].'" '.$sel.'>'.htmlspecialchars($d['name']).'</option>';
        } ?>
      </select>
    </div>
    <div class="mb-2"><label>Salary</label><input name="salary" class="form-control" type="number" step="0.01" value="<?= htmlspecialchars($emp['salary']) ?>"></div>
    <button class="btn btn-primary" name="save">Save</button>
  </form>
</div>
</body>
</html>
