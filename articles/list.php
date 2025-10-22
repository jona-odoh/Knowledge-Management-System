<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php'; 

$rows = $pdo->query("
  SELECT a.*, c.name category, u.name author,
    (SELECT ROUND(AVG(rating),1) FROM ratings WHERE article_id=a.id) avg_rating
  FROM articles a
  LEFT JOIN categories c ON c.id=a.category_id
  JOIN users u ON u.id=a.author_id
  ORDER BY a.created_at DESC
")->fetchAll();

include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
include __DIR__ . '/../components/flash.php';
?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Articles</h4>
    <a class="btn btn-primary" href="create.php">New Article</a>
  </div>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Author</th><th>Rating</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><a href="view.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a></td>
            <td><?= e($r['category']) ?></td>
            <td><?= e($r['author']) ?></td>
            <td><?= e($r['avg_rating'] ?? '—') ?></td>
            <td>
              <?php if ($r['author_id'] == user()['id'] || has_role('manager') || has_role('admin')): ?>
                <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= (int)$r['id'] ?>">Edit</a>
                <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?= (int)$r['id'] ?>" onclick="return confirm('Delete this article?')">Delete</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>
