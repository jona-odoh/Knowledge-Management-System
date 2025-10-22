<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/activity.php';

$id = (int)($_GET['id'] ?? 0);
$sth = $pdo->prepare("SELECT d.*, u.name creator FROM discussions d JOIN users u ON u.id=d.created_by WHERE d.id=?");
$sth->execute([$id]);
$disc = $sth->fetch();
if (!$disc) { http_response_code(404); echo "Not found."; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $body = trim($_POST['body'] ?? '');
    if ($body) {
        $pdo->prepare("INSERT INTO posts(discussion_id,user_id,body) VALUES (?,?,?)")->execute([$id, user()['id'], $body]);
        flash('success','Posted.');
        log_activity('posted in discussion','discussions',$id);
        header("Location: view.php?id=".$id);
        exit;
    }
}

$posts = $pdo->prepare("SELECT p.*, u.name user_name FROM posts p JOIN users u ON u.id=p.user_id WHERE discussion_id=? ORDER BY p.id ASC");
$posts->execute([$id]); $posts = $posts->fetchAll();

include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
include __DIR__ . '/../components/flash.php';
?>
<div class="container py-4">
  <h4><?= e($disc['title']) ?></h4>
  <div class="text-muted mb-3">by <?= e($disc['creator']) ?> • <?= e($disc['created_at']) ?></div>

  <div class="card mb-3">
    <div class="card-body">
      <form method="post">
        <?= csrf_field() ?>
        <div class="mb-3"><textarea class="form-control" name="body" rows="3" required></textarea></div>
        <button class="btn btn-primary">Post Reply</button>
      </form>
    </div>
  </div>

  <ul class="list-group">
    <?php foreach($posts as $p): ?>
      <li class="list-group-item">
        <strong><?= e($p['user_name']) ?></strong>
        <span class="text-muted float-end"><?= e($p['created_at']) ?></span>
        <div><?= nl2br(e($p['body'])) ?></div>
      </li>
    <?php endforeach; ?>
    <?php if (!$posts): ?><li class="list-group-item">No posts yet.</li><?php endif; ?>
  </ul>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>
