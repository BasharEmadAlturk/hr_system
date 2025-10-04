<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
include_once 'config/db.php';

$role = $_SESSION['user']['role'];
$msg='';

if(isset($_POST['add']) && in_array($role, ['admin','hr'])){
    $name = $conn->real_escape_string($_POST['name']);
    $conn->query("INSERT INTO departments (name) VALUES ('$name')");
    $msg='Department added';
}

$deps = $conn->query("SELECT * FROM departments");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Departments</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container mt-4">
  <h3>Departments</h3>
  <?php if($msg) echo '<div class="alert alert-success">'.htmlspecialchars($msg).'</div>'; ?>
  <div class="row">
    <?php if(in_array($role, ['admin','hr'])): ?>
    <div class="col-md-4">
      <form method="post">
        <div class="mb-2"><label>Name</label><input name="name" class="form-control" required></div>
        <button class="btn btn-primary" name="add">Add Department</button>
      </form>
    </div>
    <?php endif; ?>
    <div class="<?= in_array($role, ['admin','hr']) ? 'col-md-8' : 'col-md-12' ?>">
      <ul class="list-group">
        <?php while($d=$deps->fetch_assoc()){ echo '<li class="list-group-item">'.htmlspecialchars($d['name']).'</li>'; } ?>
      </ul>
    </div>
  </div>
</div>
</body>
</html>
