<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/activity.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id=?");
$stmt->execute([$id]);
$article = $stmt->fetch();
if (!$article) { http_response_code(404); echo "Article not found."; exit; }
if (!($article['author_id'] == user()['id'] || has_role('manager') || has_role('admin'))) { http_response_code(403); echo "Forbidden."; exit; }

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$tags = $pdo->query("SELECT * FROM tags ORDER BY name")->fetchAll();
$sel = $pdo->prepare("SELECT tag_id FROM article_tags WHERE article_id=?");
$sel->execute([$id]); $sel = array_column($sel->fetchAll(), 'tag_id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = $_POST['category_id'] ?: null;
    $new_tags = $_POST['tags'] ?? [];

    if (!$title) { flash('error','Title is required.'); }
    else {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE articles SET title=?, summary=?, content=?, category_id=?, version=version+1, updated_at=NOW() WHERE id=?")
            ->execute([$title,$summary,$content,$category_id,$id]);

        // create version
        $v = $pdo->prepare("SELECT version FROM articles WHERE id=?"); $v->execute([$id]); $version = (int)$v->fetch()['version'];
        $pdo->prepare("INSERT INTO article_versions(article_id,version,title,summary,content,updated_by) VALUES (?,?,?,?,?,?)")
           ->execute([$id,$version,$title,$summary,$content,user()['id']]);

        // tags
        $pdo->prepare("DELETE FROM article_tags WHERE article_id=?")->execute([$id]);
        if ($new_tags) {
            $ins = $pdo->prepare("INSERT INTO article_tags(article_id,tag_id) VALUES (?,?)");
            foreach($new_tags as $tid) { $ins->execute([$id,(int)$tid]); }
        }
        $pdo->commit();
        log_activity('updated article', 'articles', $id);
        flash('success','Article updated.');
        redirect('view.php?id='.$id);
    }
}

include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
include __DIR__ . '/../components/flash.php';
?>
<div class="container py-4">
  <h4 class="mb-3">Edit Article</h4>
  <form method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input class="form-control" name="title" value="<?= e($article['title']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Summary</label>
      <textarea class="form-control" name="summary" rows="2"><?= e($article['summary']) ?></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Content</label>
      <textarea class="form-control" name="content" rows="8"><?= e($article['content']) ?></textarea>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Category</label>
        <select class="form-select" name="category_id">
          <option value="">—</option>
          <?php foreach($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= $article['category_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Tags</label>
        <select class="form-select" name="tags[]" multiple>
          <?php foreach($tags as $t): ?>
            <option value="<?= (int)$t['id'] ?>" <?= in_array($t['id'],$sel)?'selected':'' ?>><?= e($t['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <button class="btn btn-primary">Save Changes</button>
  </form>

  <hr>
  <h5>Version History</h5>
  <ul class="list-group">
    <?php
      $v = $pdo->prepare("SELECT v.*, u.name updated_by_name FROM article_versions v JOIN users u ON u.id=v.updated_by WHERE article_id=? ORDER BY version DESC");
      $v->execute([$id]);
      foreach($v->fetchAll() as $ver):
    ?>
      <li class="list-group-item">
        v<?= (int)$ver['version'] ?> — <?= e($ver['title']) ?> 
        <span class="text-muted float-end"><?= e($ver['created_at']) ?> by <?= e($ver['updated_by_name']) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>
