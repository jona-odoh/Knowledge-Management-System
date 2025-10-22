<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/activity.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $article_id = (int)($_POST['article_id'] ?? 0);
    $body = trim($_POST['body'] ?? '');
    if ($article_id && $body) {
        $stmt = $pdo->prepare("INSERT INTO comments(article_id,user_id,body) VALUES (?,?,?)");
        $stmt->execute([$article_id, user()['id'], $body]);
        log_activity('commented on article', 'articles', $article_id);
        flash('success','Comment added.');
    }
    redirect('view.php?id='.$article_id);
}
