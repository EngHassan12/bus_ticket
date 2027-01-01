<?php
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function url(string $page, string $action = 'index', array $q = []): string {
    return 'index.php?' . http_build_query(['page' => $page, 'action' => $action] + $q);
}
function redirect(string $page, string $action = 'index'): void { header('Location: ' . url($page, $action)); exit; }
function flash(string $msg, string $type = 'success'): void { $_SESSION['flash'] = [$type, $msg]; }
function role(): string { return $_SESSION['user']['role'] ?? ''; }
function csrf(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
