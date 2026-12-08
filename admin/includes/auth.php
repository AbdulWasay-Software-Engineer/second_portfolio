<?php
/**
 * Admin authentication guard.
 * Include this at the top of every protected admin page.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../config/database.php';

/** Currently logged-in admin row, or null. */
function current_admin(): ?array
{
    static $admin   = null;
    static $checked = false;

    if ($checked) {
        return $admin;
    }
    $checked = true;

    if (empty($_SESSION['admin_id'])) {
        return null;
    }

    $pdo = db();
    if (!$pdo) {
        return null;
    }

    try {
        $stmt = $pdo->prepare('SELECT id, username, email, last_login, created_at FROM admins WHERE id = ? LIMIT 1');
        $stmt->execute([(int) $_SESSION['admin_id']]);
        $row = $stmt->fetch();
        $admin = $row ?: null;
    } catch (Throwable $e) {
        $admin = null;
    }

    return $admin;
}

/** Stop the request unless an admin is signed in. */
function require_admin(): array
{
    $admin = current_admin();
    if (!$admin) {
        redirect('login.php');
    }
    return $admin;
}

/** True when the request is a valid, authenticated POST. */
function require_admin_post(): array
{
    $admin = require_admin();
    if (!is_post() || !csrf_verify($_POST['csrf_token'] ?? null)) {
        flash('error', 'Invalid or expired request. Please try again.');
        redirect(basename($_SERVER['PHP_SELF']));
    }
    return $admin;
}

/** Unread message count for the sidebar badge. */
function unread_count(): int
{
    $pdo = db();
    if (!$pdo) {
        return 0;
    }
    try {
        return (int) $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}
