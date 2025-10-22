<?php
require_once __DIR__ . '/includes/middleware.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

// Counts for quick analytics
$counts = [
  'articles' => $pdo->query("SELECT COUNT(*) c FROM articles")->fetch()['c'] ?? 0,
  'documents' => $pdo->query("SELECT COUNT(*) c FROM documents")->fetch()['c'] ?? 0,
  'lessons' => $pdo->query("SELECT COUNT(*) c FROM lessons")->fetch()['c'] ?? 0,
  'discussions' => $pdo->query("SELECT COUNT(*) c FROM discussions")->fetch()['c'] ?? 0,
];

// Recent activity
$activity = $pdo->query("
  SELECT a.*, u.name user_name 
  FROM activity_log a 
  JOIN users u ON u.id=a.user_id 
  ORDER BY a.id DESC LIMIT 10
")->fetchAll();

include __DIR__ . '/components/header.php';
include __DIR__ . '/components/navbar.php';
include __DIR__ . '/components/flash.php';
?>
<div class="container py-4">
  <div class="row g-3">
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Articles</h6><div class="display-6"><?= (int)$counts['articles'] ?></div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Documents</h6><div class="display-6"><?= (int)$counts['documents'] ?></div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Lessons</h6><div class="display-6"><?= (int)$counts['lessons'] ?></div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Discussions</h6><div class="display-6"><?= (int)$counts['discussions'] ?></div></div></div></div>
  </div>

  <div class="card mt-4">
    <div class="card-body">
      <h5 class="mb-3">Recent Activity</h5>
      <ul class="list-group list-group-flush">
        <?php if (!$activity): ?>
          <li class="list-group-item">No recent activity yet.</li>
        <?php else: ?>
          <?php foreach($activity as $ev): ?>
            <li class="list-group-item">
              <strong><?= e($ev['user_name']) ?></strong> <?= e($ev['action']) ?>
              <?php if ($ev['ref_table'] && $ev['ref_id']): ?>
                (<?= e($ev['ref_table']) ?> #<?= (int)$ev['ref_id'] ?>)
              <?php endif; ?>
              <span class="text-muted float-end"><?= e($ev['created_at']) ?></span>
            </li>
          <?php endforeach; ?>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
