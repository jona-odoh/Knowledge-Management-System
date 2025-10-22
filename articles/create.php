<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/activity.php';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$tags = $pdo->query("SELECT * FROM tags ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = $_POST['category_id'] ?: null;
    $sel_tags = $_POST['tags'] ?? [];

    if (!$title) { flash('error','Title is required.'); }
    else {
        $stmt = $pdo->prepare("INSERT INTO articles(title,summary,content,category_id,author_id) VALUES (?,?,?,?,?)");
        $stmt->execute([$title,$summary,$content,$category_id,user()['id']]);
        $article_id = $pdo->lastInsertId();

        $vstmt = $pdo->prepare("INSERT INTO article_versions(article_id,version,title,summary,content,updated_by) VALUES (?,?,?,?,?,?)");
        $vstmt->execute([$article_id,1,$title,$summary,$content,user()['id']]);

        if ($sel_tags) {
            $tstmt = $pdo->prepare("INSERT INTO article_tags(article_id,tag_id) VALUES (?,?)");
            foreach($sel_tags as $tid) { $tstmt->execute([$article_id,(int)$tid]); }
        }

        log_activity('created article', 'articles', $article_id);
        flash('success','Article created.');
        redirect(base_url('articles/view.php?id=' . $article_id));


        

    }
}
 
include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
include __DIR__ . '/../components/flash.php';
?>
<div class="container py-4">
  <h4 class="mb-3">New Article</h4>
  <form method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input class="form-control" name="title" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Summary</label>
      <textarea class="form-control" name="summary" rows="2"></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Content</label>
      <textarea class="form-control" name="content" rows="8"></textarea>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Category</label>
        <select class="form-select" name="category_id">
          <option value="">—</option>
          <?php foreach($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Tags</label>
        <select class="form-select" name="tags[]" multiple>
          <?php foreach($tags as $t): ?>
            <option value="<?= (int)$t['id'] ?>"><?= e($t['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <button class="btn btn-primary">Create</button>
  </form>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>
