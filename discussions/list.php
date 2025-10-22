<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/activity.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    if ($title) {
        $pdo->prepare("INSERT INTO discussions(title,created_by) VALUES (?,?)")->execute([$title, user()['id']]);
        flash('success','Discussion created.');
        log_activity('started discussion','discussions',$pdo->lastInsertId());
    }
}

$threads = $pdo->query("SELECT d.*, u.name creator, (SELECT COUNT(*) FROM posts WHERE discussion_id=d.id) posts FROM discussions d JOIN users u ON u.id=d.created_by ORDER BY d.id DESC")->fetchAll();

include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
include __DIR__ . '/../components/flash.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-md-5">
      <div class="card">
        <div class="card-body">
          <h5>Start Discussion</h5>
          <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title" required></div>
            <button class="btn btn-primary">Create</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <div class="card">
        <div class="card-body">
          <h5>Threads</h5>
          <ul class="list-group">
            <?php foreach($threads as $t): ?>
              <li class="list-group-item">
                <a href="view.php?id=<?= (int)$t['id'] ?>"><?= e($t['title']) ?></a>
                <span class="text-muted">by <?= e($t['creator']) ?> • <?= e($t['created_at']) ?></span>
                <span class="badge bg-secondary float-end"><?= (int)$t['posts'] ?> posts</span>
              </li>
            <?php endforeach; ?>
            <?php if (!$threads): ?><li class="list-group-item">No discussions yet.</li><?php endif; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>
