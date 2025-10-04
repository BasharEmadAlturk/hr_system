<?php
// simple nav bar with role-based access
$role = $_SESSION['user']['role']; 
?>
<?php if(in_array($role, ['admin','hr','employee'])): ?>
<li class="nav-item"><a class="nav-link" href="attendance_report.php">Attendance Report</a></li>
<?php endif; ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">HR System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <!-- Employees -->
        <?php if($role == 'admin' || $role == 'hr'): ?>
        <li class="nav-item"><a class="nav-link" href="employees.php">Employees</a></li>
        <?php endif; ?>

        <!-- Departments -->
        <?php if($role == 'admin' || $role == 'hr'): ?>
        <li class="nav-item"><a class="nav-link" href="departments.php">Departments</a></li>
        <?php endif; ?>

        <!-- Attendance -->
        <?php if(in_array($role, ['admin','hr','employee'])): ?>
        <li class="nav-item"><a class="nav-link" href="attendance.php">Attendance</a></li>
        <?php endif; ?>

        <!-- Leaves -->
        <?php if(in_array($role, ['admin','hr','employee'])): ?>
        <li class="nav-item"><a class="nav-link" href="leaves.php">Leaves</a></li>
        <?php endif; ?>

        <!-- Payroll -->
        <?php if($role == 'admin' || $role == 'hr'): ?>
        <li class="nav-item"><a class="nav-link" href="payroll.php">Payroll</a></li>
        <?php endif; ?>

      </ul>
      <span class="navbar-text text-white me-3">Signed in as: <?=htmlspecialchars($_SESSION['user']['username']);?></span>
      <a class="btn btn-outline-light" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
