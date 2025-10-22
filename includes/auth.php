<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function find_user_by_email($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function find_user_by_id($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function create_user($name, $email, $password, $roles='staff') {
    global $pdo;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users(name,email,password_hash,roles) VALUES (?,?,?,?)");
    $stmt->execute([$name, $email, $hash, $roles]);
    return $pdo->lastInsertId();
}

function login($email, $password) {
    $u = find_user_by_email($email);
    if ($u && password_verify($password, $u['password_hash'])) {
        $_SESSION['user'] = $u;
        return true;
    }
    return false;
}

function logout() {
    unset($_SESSION['user']);
    session_destroy();
}

