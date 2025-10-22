<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/activity.php';

$config = require __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($title && !empty($_FILES['file']['name'])) {
        $dir = $config['app']['uploads_dir'];
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $name = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/','_', $_FILES['file']['name']);
        $dest = $dir . '/' . $name;
        if ($_FILES['file']['size'] > $config['app']['max_upload_bytes']) {
            flash('error','File too large.');
        } elseif (move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
            $rel = 'uploads/' . $name;
            $stmt = $pdo->prepare("INSERT INTO documents(title,description,file_path,uploaded_by) VALUES (?,?,?,?)");
            $stmt->execute([$title,$desc,$rel,user()['id']]);
            log_activity('uploaded document','documents',$pdo->lastInsertId());
            flash('success','File uploaded.');
        } else {
            flash('error','Upload failed.');
        }
    } else {
        flash('error','Title and file are required.');
    }
}

$docs = $pdo->query("SELECT d.*, u.name uploader FROM documents d JOIN users u ON u.id=d.uploaded_by ORDER BY d.id DESC")->fetchAll();

include __DIR__ . '/../components/header.php';
include __DIR__ . '/../components/navbar.php';
include __DIR__ . '/../components/flash.php';
?>
<div class="container py-4">
  <div class="row">
    <div class="col-md-5">
      <div class="card">
        <div class="card-body">
          <h5>Upload Document</h5>
          <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title" required></div>
            <div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="2"></textarea></div>
            <div class="mb-3"><label class="form-label">File</label><input type="file" class="form-control" name="file" required></div>
            <button class="btn btn-primary">Upload</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <div class="card">
        <div class="card-body">
          <h5>Documents</h5>
          <table class="table table-sm">
            <thead><tr><th>#</th><th>Title</th><th>Uploaded By</th><th>When</th><th>File</th></tr></thead>
            <tbody>
              <?php foreach($docs as $d): ?>
                <tr>
                  <td><?= (int)$d['id'] ?></td>
                  <td><?= e($d['title']) ?></td>
                  <td><?= e($d['uploader']) ?></td>
                  <td><?= e($d['created_at']) ?></td>
                  <td><a class="btn btn-sm btn-outline-secondary" href="../<?= e($d['file_path']) ?>" target="_blank">Download</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>
