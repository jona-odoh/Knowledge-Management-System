<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// $base_url = '/km_organizational_learning_php';

function base_url($path = '') {
    static $base = null;

    if ($base === null) {
        $config = require __DIR__ . '/../config/config.php';
        $base = rtrim($config['app']['base_url'], '/');
    }

    return $base . '/' . ltrim($path, '/');
}


function e($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="'. e(csrf_token()) .'">';
}

function verify_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            echo "Invalid CSRF token.";
            exit;
        }
    }
}

function flash($key, $msg = null) {
    if ($msg !== null) {
        $_SESSION['flash'][$key] = $msg;
        return;
    }
    $val = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $val;
}



function is_logged_in() { return !empty($_SESSION['user']); }
function user() { return $_SESSION['user'] ?? null; }
function has_role($role) {
    $u = user();
    return $u && in_array($role, explode(',', $u['roles'] ?? ''), true);
}
