<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$name || !$email || !$password) {
        flash('error', 'All fields are required.');
    } else {
        try {
            create_user($name, $email, $password, 'staff');
            flash('success','Registration successful. Please login.');
            redirect('login.php');
        } catch (Exception $e) {
            flash('error','Registration failed: ' . $e->getMessage());
        }
    }
}
include __DIR__ . '/components/header.php';
?>
<?php include __DIR__ . '/components/navbar.php'; ?>
<div class="container py-5" style="max-width:520px;">
  <?php include __DIR__ . '/components/flash.php'; ?>
  <div class="card">
    <div class="card-body">
      <h4 class="mb-3">Register</h4>
      <form method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Create Account</button>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
