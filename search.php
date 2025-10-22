<?php
require_once __DIR__ . '/includes/middleware.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$q = trim($_GET['q'] ?? '');
$results = ['articles'=>[], 'documents'=>[], 'lessons'=>[]];
if ($q) {
    $like = '%' . $q . '%';
    $stmt = $pdo->prepare("SELECT id,title,summary FROM articles WHERE title LIKE ? OR summary LIKE ? OR content LIKE ? ORDER BY id DESC");
    $stmt->execute([$like,$like,$like]); $results['articles'] = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT id,title,description FROM documents WHERE title LIKE ? OR description LIKE ? ORDER BY id DESC");
    $stmt->execute([$like,$like]); $results['documents'] = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT id,title,context FROM lessons WHERE title LIKE ? OR context LIKE ? OR outcome LIKE ? ORDER BY id DESC");
    $stmt->execute([$like,$like,$like]); $results['lessons'] = $stmt->fetchAll();
}

include __DIR__ . '/components/header.php';
include __DIR__ . '/components/navbar.php';
?>
<div class="container py-4">
  <form class="mb-4" method="get">
    <div class="input-group">
      <input class="form-control" name="q" placeholder="Search..." value="<?= e($q) ?>">
      <button class="btn btn-outline-secondary">Search</button>
    </div>
  </form>

  <?php if ($q): ?>
  <h5>Results for "<?= e($q) ?>"</h5>
  <div class="row">
    <div class="col-md-4">
      <h6>Articles</h6>
      <ul>
        <?php foreach($results['articles'] as $r): ?>
          <li><a href="articles/view.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a></li>
        <?php endforeach; ?>
        <?php if (!$results['articles']): ?><li>No articles found.</li><?php endif; ?>
      </ul>
    </div>
    <div class="col-md-4">
      <h6>Documents</h6>
      <ul>
        <?php foreach($results['documents'] as $r): ?>
          <li><a href="documents/list.php"><?= e($r['title']) ?></a></li>
        <?php endforeach; ?>
        <?php if (!$results['documents']): ?><li>No documents found.</li><?php endif; ?>
      </ul>
    </div>
    <div class="col-md-4">
      <h6>Lessons</h6>
      <ul>
        <?php foreach($results['lessons'] as $r): ?>
          <li><a href="lessons/list.php"><?= e($r['title']) ?></a></li>
        <?php endforeach; ?>
        <?php if (!$results['lessons']): ?><li>No lessons found.</li><?php endif; ?>
      </ul>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/components/footer.php'; ?>
