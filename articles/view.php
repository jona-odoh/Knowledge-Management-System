<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("
  SELECT a.*, u.name author, c.name category
  FROM articles a 
  JOIN users u ON u.id=a.author_id
  LEFT JOIN categories c ON c.id=a.category_id
  WHERE a.id=? LIMIT 1
");
$stmt->execute([$id]);
$article = $stmt->fetch();
if (!$article) { http_response_code(404); echo "Article not found."; exit; }

$tags = $pdo->prepare("SELECT t.* FROM article_tags at JOIN tags t ON t.id=at.tag_id WHERE at.article_id=?");
$tags->execute([$id]); $tags = $tags->fetchAll();

$comments = $pdo->prepare("SELECT c.*, u.name user_name FROM comments c JOIN users u ON u.id=c.user_id WHERE c.article_id=? ORDER BY c.id DESC");
$comments->execute([$id]); $comments = $comments->fetchAll();

$avg = $pdo->prepare("SELECT ROUND(AVG(rating),1) avg_rating, COUNT(*) cnt FROM ratings WHERE article_id=?");
$avg->execute([$id]); $rating = $avg->fetch();

include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h3><?= e($article['title']) ?></h3>
      <div class="text-muted">
        By <?= e($article['author']) ?> • <?= e($article['created_at']) ?> 
        <?php if ($article['category']): ?> • Category: <?= e($article['category']) ?><?php endif; ?>
        <?php if ($tags): ?> • Tags: 
          <?php foreach($tags as $i=>$t){ echo ($i?', ':'').e($t['name']); } ?>
        <?php endif; ?>
      </div>
      <?php if ($article['summary']): ?><p class="mt-2"><em><?= nl2br(e($article['summary'])) ?></em></p><?php endif; ?>
    </div>
    <div class="text-end">
      <div>Rating: <strong><?= e($rating['avg_rating'] ?? '—') ?></strong> (<?= (int)($rating['cnt'] ?? 0) ?>)</div>
      <?php if ($article['author_id'] == user()['id'] || has_role('manager') || has_role('admin')): ?>
        <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= (int)$article['id'] ?>">Edit</a>
      <?php endif; ?>
    </div>
  </div>

  <hr>
  <div class="mb-4"><?= nl2br(e($article['content'])) ?></div>

  <div class="row">
    <div class="col-md-6">
      <h5>Leave a Comment</h5>
      <form method="post" action="comment.php">
        <?= csrf_field() ?>
        <input type="hidden" name="article_id" value="<?= (int)$article['id'] ?>">
        <div class="mb-3"><textarea class="form-control" name="body" rows="3" required></textarea></div>
        <button class="btn btn-primary">Post Comment</button>
      </form>
    </div>
    <div class="col-md-6">
      <h5>Rate this Article</h5>
      <form method="post" action="rate.php">
        <?= csrf_field() ?>
        <input type="hidden" name="article_id" value="<?= (int)$article['id'] ?>">
        <div class="mb-3">
          <select class="form-select" name="rating" required>
            <option value="">Select rating</option>
            <?php for($i=1;$i<=5;$i++): ?>
              <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
          </select>
        </div>
        <button class="btn btn-outline-primary">Submit Rating</button>
      </form>
    </div>
  </div>

  <h5 class="mt-4">Comments</h5>
  <ul class="list-group">
    <?php foreach($comments as $c): ?>
      <li class="list-group-item">
        <strong><?= e($c['user_name']) ?></strong>
        <span class="text-muted float-end"><?= e($c['created_at']) ?></span>
        <div><?= nl2br(e($c['body'])) ?></div>
      </li>
    <?php endforeach; ?>
    <?php if (!$comments): ?><li class="list-group-item">No comments yet.</li><?php endif; ?>
  </ul>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>
