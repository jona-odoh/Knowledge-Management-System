<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/role.php';
require_role('admin');

$users = $pdo->query("SELECT COUNT(*) c FROM users")->fetch()['c'] ?? 0;
$articles = $pdo->query("SELECT COUNT(*) c FROM articles")->fetch()['c'] ?? 0;
$docs = $pdo->query("SELECT COUNT(*) c FROM documents")->fetch()['c'] ?? 0;
$less = $pdo->query("SELECT COUNT(*) c FROM lessons")->fetch()['c'] ?? 0;

include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
?>
<div class="container py-4">
  <h4>Analytics</h4>
  <div class="row g-3">
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Users</h6><div class="display-6"><?= (int)$users ?></div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Articles</h6><div class="display-6"><?= (int)$articles ?></div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Documents</h6><div class="display-6"><?= (int)$docs ?></div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Lessons</h6><div class="display-6"><?= (int)$less ?></div></div></div></div>
  </div>
  <p class="text-muted mt-3">For deeper analytics, integrate charts or export data.</p>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>
