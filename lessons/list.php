<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/activity.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $context = trim($_POST['context'] ?? '');
    $outcome = trim($_POST['outcome'] ?? '');
    $recs = trim($_POST['recommendations'] ?? '');
    if ($title) {
        $stmt = $pdo->prepare("INSERT INTO lessons(title,context,outcome,recommendations,owner_id) VALUES (?,?,?,?,?)");
        $stmt->execute([$title,$context,$outcome,$recs,user()['id']]);
        flash('success','Lesson saved.');
        log_activity('added lesson learned','lessons',$pdo->lastInsertId());
    } else {
        flash('error','Title is required.');
    }
}

$rows = $pdo->query("SELECT l.*, u.name owner FROM lessons l JOIN users u ON u.id=l.owner_id ORDER BY l.id DESC")->fetchAll();

include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
include __DIR__ . '/../components/flash.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-md-5">
      <div class="card">
        <div class="card-body">
          <h5>New Lesson Learned</h5>
          <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title" required></div>
            <div class="mb-3"><label class="form-label">Context</label><textarea class="form-control" name="context" rows="2"></textarea></div>
            <div class="mb-3"><label class="form-label">Outcome</label><textarea class="form-control" name="outcome" rows="2"></textarea></div>
            <div class="mb-3"><label class="form-label">Recommendations</label><textarea class="form-control" name="recommendations" rows="2"></textarea></div>
            <button class="btn btn-primary">Save</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <div class="card">
        <div class="card-body">
          <h5>Lessons</h5>
          <div class="list-group">
            <?php foreach($rows as $r): ?>
              <div class="list-group-item">
                <div class="d-flex justify-content-between">
                  <strong><?= e($r['title']) ?></strong>
                  <span class="text-muted"><?= e($r['created_at']) ?></span>
                </div>
                <?php if ($r['context']): ?><div><em><?= nl2br(e($r['context'])) ?></em></div><?php endif; ?>
                <?php if ($r['outcome']): ?><div>Outcome: <?= nl2br(e($r['outcome'])) ?></div><?php endif; ?>
                <?php if ($r['recommendations']): ?><div>Recommendations: <?= nl2br(e($r['recommendations'])) ?></div><?php endif; ?>
                <div class="text-muted">By <?= e($r['owner']) ?></div>
              </div>
            <?php endforeach; ?>
            <?php if (!$rows): ?><div class="list-group-item">No lessons yet.</div><?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>
