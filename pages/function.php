<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function is_logged_in(): bool {
    return isset($_SESSION["student_id"]);
}

function require_login(): void {
    if (!is_logged_in()) {
        header("Location: login.php?next=courses.php");
        exit;
    }
}

function csrf_token(): string {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function verify_csrf(): bool {
    return isset($_POST["csrf_token"], $_SESSION["csrf_token"])
        && hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]);
}

function set_flash(string $type, string $message): void {
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

function show_flash(): void {
    if (!empty($_SESSION["flash"])) {
        $flash = $_SESSION["flash"];
        echo '<div class="alert ' . e($flash["type"]) . '" role="status">' . e($flash["message"]) . '</div>';
        unset($_SESSION["flash"]);
    }
}