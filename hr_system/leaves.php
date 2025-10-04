<?php
session_start();
if(!isset($_SESSION['user'])){ 
    header('Location: login.php'); 
    exit; 
}
include_once 'config/db.php';

$role = $_SESSION['user']['role'];
$user_id = $_SESSION['user']['id']; 
$msg='';

// Handle leave request
if(isset($_POST['request'])){
    // employees can only request their own leave
    $emp = ($role=='employee') ? $user_id : (int)$_POST['employee_id'];
    $from = $conn->real_escape_string($_POST['from_date']);
    $to = $conn->real_escape_string($_POST['to_date']);

    $stmt = $conn->prepare("INSERT INTO leaves (employee_id, start_date, end_date, status) VALUES (?, ?, ?, 'Pending')");
    $stmt->bind_param("iss", $emp, $from, $to);
    $stmt->execute();
    $stmt->close();

    $msg='Leave requested successfully';
}

// Fetch employees and leaves based on role
if($role == 'employee'){
    $employees = $conn->query("SELECT * FROM employees WHERE id=$user_id");
    $leaves = $conn->query("SELECT l.*, e.name 
                            FROM leaves l 
                            JOIN employees e ON l.employee_id=e.id 
                            WHERE l.employee_id=$user_id 
                            ORDER BY l.id DESC");
} else {
    $employees = $conn->query("SELECT * FROM employees");
    $leaves = $conn->query("SELECT l.*, e.name 
                            FROM leaves l 
                            JOIN employees e ON l.employee_id=e.id 
                            ORDER BY l.id DESC");
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Leaves</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container mt-4">
  <h3>Leaves</h3>
  <?php if($msg) echo '<div class="alert alert-success">'.htmlspecialchars($msg).'</div>'; ?>
  
  <div class="row">
    <div class="col-md-4">
      <form method="post">
        <div class="mb-2">
          <label>Employee</label>
          <select name="employee_id" class="form-select" <?= $role=='employee'?'disabled':''; ?>>
            <?php while($e=$employees->fetch_assoc()){ 
                $selected = ($e['id']==$user_id)?'selected':''; 
                echo '<option value="'.$e['id'].'" '.$selected.'>'.htmlspecialchars($e['name']).'</option>'; 
            } ?>
          </select>
        </div>
        <div class="mb-2"><label>From</label><input type="date" name="from_date" class="form-control" required></div>
        <div class="mb-2"><label>To</label><input type="date" name="to_date" class="form-control" required></div>
        <button class="btn btn-primary" name="request" <?= $role=='employee'?'':'type="submit"'; ?>>Request Leave</button>
      </form>
    </div>

    <div class="col-md-8">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Employee</th>
            <th>From</th>
            <th>To</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php while($l=$leaves->fetch_assoc()): ?>
        <tr>
          <td><?= $l['id'] ?></td>
          <td><?= htmlspecialchars($l['name']) ?></td>
          <td><?= $l['start_date'] ?></td>
          <td><?= $l['end_date'] ?></td>
          <td><?= $l['status'] ?></td>
          <td>
            <?php if($role != 'employee' && $l['status']=='Pending'): ?>
              <a class="btn btn-sm btn-success" href="manage_leave.php?approve=<?= $l['id'] ?>">Approve</a>
              <a class="btn btn-sm btn-danger" href="manage_leave.php?reject=<?= $l['id'] ?>">Reject</a>
            <?php elseif($role == 'employee'): ?>
              <span class="text-muted">No actions</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
