<?php
require_once __DIR__ . '/helpers.php';
function require_role($role) {
    if (!has_role($role)) {
        http_response_code(403);
        echo "Forbidden: requires role " . e($role);
        exit;
    }
}
