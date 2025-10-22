<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/role.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    if ($name) {
        $stmt = $pdo->prepare("INSERT INTO categories(name) VALUES (?)");
        try { $stmt->execute([$name]); flash('success','Category created.'); }
        catch(Exception $e){ flash('error','Error: ' . $e->getMessage()); }
    }
}

$rows = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
include __DIR__ . '/../components/flash.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-md-5">
      <div class="card">
        <div class="card-body">
          <h5>Create Category</h5>
          <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input class="form-control" name="name" required>
            </div>
            <button class="btn btn-primary">Save</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <div class="card">
        <div class="card-body">
          <h5>Categories</h5>
          <table class="table table-sm">
            <thead><tr><th>#</th><th>Name</th></tr></thead>
            <tbody>
              <?php foreach($rows as $r): ?>
                <tr><td><?= (int)$r['id'] ?></td><td><?= e($r['name']) ?></td></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>
