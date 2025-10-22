<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/activity.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id=?");
$stmt->execute([$id]);
$article = $stmt->fetch();
if ($article && ($article['author_id'] == user()['id'] || has_role('manager') || has_role('admin'))) {
    $pdo->prepare("DELETE FROM articles WHERE id=?")->execute([$id]);
    log_activity('deleted article', 'articles', $id);
    flash('success','Article deleted.');
}
redirect(base_url('articles/list.php'));
