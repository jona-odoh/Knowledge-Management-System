<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function log_activity($action, $ref_table=null, $ref_id=null) {
    global $pdo;
    if (!is_logged_in()) return;
    $stmt = $pdo->prepare("INSERT INTO activity_log(user_id,action,ref_table,ref_id) VALUES (?,?,?,?)");
    $stmt->execute([ user()['id'], $action, $ref_table, $ref_id ]);
}
