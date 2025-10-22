<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (login($email, $password)) {
        flash('success', 'Welcome back!'); 
        redirect('index.php');
    } else {
        flash('error', 'Invalid credentials.');
    }
}
include __DIR__ . '/components/header.php';
?>
<?php include __DIR__ . '/components/navbar.php'; ?>
<div class="container py-5" style="max-width:420px;">
  <?php include __DIR__ . '/components/flash.php'; ?>
  <div class="card">
    <div class="card-body">
      <h4 class="mb-3">Login</h4>
      <form method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Login</button>
      </form>
      <br>
      <a class="mt-3 mb-3" href="register.php">Create Account</a>
      <!-- <p class="mt-3 mb-0">Seed admin: admin@example.com / Admin@123</p> -->
    </div>
  </div>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
