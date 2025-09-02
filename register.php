<?php
require 'config.php';
if (current_user()) {
  header('Location:index.php');
  exit;
}
$err = '';
$ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $name     = trim($_POST['name'] ?? '');
  $mobile   = trim($_POST['mobile'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm  = $_POST['confirm'] ?? '';
  if (strlen($username) < 3)        $err = 'Username must be at least 3 chars.';
  elseif (!preg_match('/^\d{10}$/', $mobile)) $err = 'Mobile must be 10 digits.';
  elseif (strlen($password) < 6)    $err = 'Password must be at least 6 chars.';
  elseif ($password !== $confirm) $err = 'Passwords do not match.';
  else {
    try {
      $q = $conn->prepare("SELECT 1 FROM users WHERE username=? OR mobile=? LIMIT 1");
      $q->bind_param("ss", $username, $mobile);
      $q->execute();
      if ($q->get_result()->fetch_row()) {
        throw new RuntimeException('Username or mobile already registered.');
      }
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("INSERT INTO users(Lower(username),name,mobile,password,role) VALUES(?,?,?,?, 'user')");
      $stmt->bind_param("ssss", $username, $name, $mobile, $hash);
      $stmt->execute();
      $ok = 'Registration successful. Please login.';
    } catch (mysqli_sql_exception $e) {
      $err = 'Registration failed.';
    } catch (Throwable $e) {
      $err = $e->getMessage();
    }
  }
}
include 'header.php';
?>
<div class="row justify-content-center">
  <div class="col-lg-6 col-xl-5">
    <div class="card p-4">
      <h3 class="mb-3">Create your account</h3>
      <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
      <?php if ($ok):  ?><div class="alert alert-success"><?= e($ok)  ?></div><?php endif; ?>
      <form method="post" novalidate>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Username</label>
            <input name="username" class="form-control" required minlength="3" value="<?= e($_POST['username'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input name="name" class="form-control" value="<?= e($_POST['name'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Mobile (10 digits)</label>
            <input name="mobile" class="form-control" pattern="\d{10}" value="<?= e($_POST['mobile'] ?? '') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required minlength="6">
          </div>
          <div class="col-md-6">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm" class="form-control" required minlength="6">
          </div>
        </div>
        <div class="d-flex gap-2 mt-3">
          <button class="btn btn-success btn-rounded">Register</button>
          <a href="login.php" class="btn btn-outline-secondary btn-rounded">Login</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>