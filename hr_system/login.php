<?php
session_start();
include_once 'config/db.php';

$err = '';
if (isset($_POST['login'])) {
    // clean inputs
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $err = 'Please enter username and password';
    } else {
        // prepared statement for safety
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && $res->num_rows === 1) {
                $user = $res->fetch_assoc();
                // verify hashed password
                if (password_verify($password, $user['password'])) {
                    // remove password before storing into session
                    unset($user['password']);

                    // regenerate session id to prevent fixation
                    session_regenerate_id(true);
                    $_SESSION['user'] = $user;

                    header('Location: dashboard.php');
                    exit;
                } else {
                    $err = 'Incorrect username or password';
                }
            } else {
                $err = 'Incorrect username or password';
            }
            $stmt->close();
        } else {
            // fallback error
            $err = 'Database error';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - HR System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container">
  <div class="row justify-content-center" style="margin-top:80px;">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body">
          <h3 class="card-title mb-3">HR System - Login</h3>
          <?php if($err): ?>
            <div class="alert alert-danger"><?=htmlspecialchars($err)?></div>
          <?php endif; ?>
          <form method="post" autocomplete="off">
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input class="form-control" name="username" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password" required>
            </div>
            <button class="btn btn-primary" name="login">Login</button>
          </form>
        </div>
      </div>
      <p class="mt-2 text-muted">Demo users: admin / 1234  |  hr / hr123</p>
    </div>
  </div>
</div>
</body>
</html>
