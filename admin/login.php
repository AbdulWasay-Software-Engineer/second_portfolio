<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (current_admin()) {
    redirect('index.php');
}

$error = '';
$username = '';

if (is_post()) {
    $username = clean($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'first' => time()];
    if (time() - (int) $attempts['first'] > 600) {
        $attempts = ['count' => 0, 'first' => time()];
    }

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $error = 'Session expired. Please try again.';
    } elseif ($attempts['count'] >= 5) {
        $error = 'Too many failed attempts. Please wait 10 minutes.';
    } elseif ($username === '' || $password === '') {
        $error = 'Enter both username and password.';
    } else {
        $pdo = db();

        if (!$pdo) {
            $error = 'Database is offline. Start MySQL and try again.';
        } else {
            $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $row = $stmt->fetch();

            if ($row && password_verify($password, $row['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int) $row['id'];
                unset($_SESSION['login_attempts']);

                $pdo->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?')->execute([(int) $row['id']]);

                flash('success', 'Welcome back, ' . $row['username'] . '.');
                redirect('index.php');
            }

            $attempts['count']++;
            $_SESSION['login_attempts'] = $attempts;
            usleep(400000); // slow brute force slightly
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login — Abdul Wasay</title>
<meta name="robots" content="noindex,nofollow">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <a href="../index.php" class="brand">AW<span>.</span></a>
        <h1>Admin Sign In</h1>
        <p class="sub">Manage your portfolio content and messages.</p>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><?= e($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            <?= csrf_field() ?>
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus maxlength="50">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required maxlength="200">
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="margin-top:6px">
                <i class="fa-solid fa-arrow-right-to-bracket"></i> Sign in
            </button>
        </form>

        <p class="login-note">Default: admin / Admin@12345 — change it after first login.</p>
        <a href="../index.php" class="login-back"><i class="fa-solid fa-arrow-left"></i> Back to portfolio</a>
    </div>
</div>
</body>
</html>
