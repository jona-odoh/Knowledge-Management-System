<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $article_id = (int)($_POST['article_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);
    if ($article_id && $rating >=1 && $rating <=5) {
        $stmt = $pdo->prepare("INSERT INTO ratings(article_id,user_id,rating) VALUES (?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating)");
        $stmt->execute([$article_id, user()['id'], $rating]);
        flash('success','Rating saved.');
    }
    redirect('view.php?id='.$article_id);
}
