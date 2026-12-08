<?php
/**
 * One-click installer.
 * Creates the database, all tables, seed content and the admin account.
 *
 * Run:  http://localhost/abdul-portfolio/install.php
 * or:   php install.php
 *
 * Delete this file after a successful install.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

$config = require __DIR__ . '/config/config.php';
$seed   = require __DIR__ . '/config/seed.php';

$isCli  = PHP_SAPI === 'cli';
$run    = $isCli || (is_post() && csrf_verify($_POST['csrf_token'] ?? null));

$log     = [];
$failed  = false;
$already = false;

function step(array &$log, string $label, bool $ok = true, string $note = ''): void
{
    $log[] = ['label' => $label, 'ok' => $ok, 'note' => $note];
}

if ($run) {
    $pdo = db_server();

    if (!$pdo) {
        step($log, 'Connect to MySQL server', false, 'MySQL is not reachable. Start it from the XAMPP control panel.');
        $failed = true;
    } else {
        step($log, 'Connected to MySQL server', true, $config['db']['host'] . ':' . $config['db']['port']);

        $dbName = $config['db']['name'];

        try {
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `{$dbName}`");
            step($log, 'Database ready', true, $dbName);
        } catch (Throwable $e) {
            step($log, 'Create database', false, $e->getMessage());
            $failed = true;
        }

        if (!$failed) {
            $tables = [
                'admins' => "CREATE TABLE IF NOT EXISTS admins (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) NOT NULL UNIQUE,
                    email VARCHAR(120) NOT NULL,
                    password_hash VARCHAR(255) NOT NULL,
                    last_login DATETIME NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                'profile' => "CREATE TABLE IF NOT EXISTS profile (
                    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
                    full_name VARCHAR(100) NOT NULL,
                    title VARCHAR(120) NOT NULL,
                    label VARCHAR(60) NOT NULL DEFAULT 'HELLO, I AM',
                    intro TEXT NOT NULL,
                    summary MEDIUMTEXT NOT NULL,
                    about_intro TEXT NULL,
                    email VARCHAR(120) NOT NULL,
                    github VARCHAR(255) NULL,
                    github_user VARCHAR(100) NULL,
                    linkedin VARCHAR(255) NULL,
                    linkedin_user VARCHAR(100) NULL,
                    location VARCHAR(120) NULL,
                    education VARCHAR(120) NULL,
                    institute VARCHAR(120) NULL,
                    semester VARCHAR(60) NULL,
                    specialization VARCHAR(120) NULL,
                    availability VARCHAR(160) NULL,
                    photo VARCHAR(255) NULL,
                    roles TEXT NULL,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                'skills' => "CREATE TABLE IF NOT EXISTS skills (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    category VARCHAR(120) NOT NULL,
                    icon VARCHAR(80) NOT NULL DEFAULT 'fa-solid fa-code',
                    items TEXT NOT NULL,
                    sort_order INT NOT NULL DEFAULT 0
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                'services' => "CREATE TABLE IF NOT EXISTS services (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    icon VARCHAR(80) NOT NULL DEFAULT 'fa-solid fa-code',
                    title VARCHAR(120) NOT NULL,
                    description TEXT NOT NULL,
                    sort_order INT NOT NULL DEFAULT 0
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                'projects' => "CREATE TABLE IF NOT EXISTS projects (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(150) NOT NULL,
                    slug VARCHAR(160) NOT NULL,
                    description TEXT NOT NULL,
                    tech VARCHAR(255) NOT NULL,
                    features TEXT NULL,
                    image VARCHAR(255) NULL,
                    live_url VARCHAR(255) NULL,
                    github_url VARCHAR(255) NULL,
                    featured TINYINT(1) NOT NULL DEFAULT 1,
                    sort_order INT NOT NULL DEFAULT 0,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                'experience' => "CREATE TABLE IF NOT EXISTS experience (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    organization VARCHAR(150) NOT NULL,
                    position VARCHAR(150) NOT NULL,
                    program VARCHAR(150) NULL,
                    description TEXT NULL,
                    technologies VARCHAR(255) NULL,
                    sort_order INT NOT NULL DEFAULT 0
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                'education' => "CREATE TABLE IF NOT EXISTS education (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    degree VARCHAR(180) NOT NULL,
                    institute VARCHAR(150) NOT NULL,
                    semester VARCHAR(60) NULL,
                    description TEXT NULL,
                    sort_order INT NOT NULL DEFAULT 0
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

                'messages' => "CREATE TABLE IF NOT EXISTS messages (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(80) NOT NULL,
                    email VARCHAR(120) NOT NULL,
                    subject VARCHAR(150) NOT NULL,
                    message TEXT NOT NULL,
                    ip_address VARCHAR(45) NULL,
                    user_agent VARCHAR(255) NULL,
                    is_read TINYINT(1) NOT NULL DEFAULT 0,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_read (is_read),
                    INDEX idx_created (created_at)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            ];

            $tableErrors = [];
            foreach ($tables as $name => $sql) {
                try {
                    $pdo->exec($sql);
                } catch (Throwable $e) {
                    $tableErrors[] = $name;
                }
            }
            step($log, 'Create ' . count($tables) . ' tables', !$tableErrors, $tableErrors ? 'Failed: ' . implode(', ', $tableErrors) : 'All good');

            if ($tableErrors) {
                $failed = true;
            }
        }

        /* ---------------- Seed content ---------------- */
        if (!$failed) {
            $existing = (int) $pdo->query('SELECT COUNT(*) FROM profile')->fetchColumn();

            if ($existing > 0) {
                $already = true;
                step($log, 'Content already present', true, 'Skipped seeding — your data was not touched');
            } else {
                try {
                    $pdo->beginTransaction();

                    $p = $seed['profile'];
                    $stmt = $pdo->prepare(
                        'INSERT INTO profile (id, full_name, title, label, intro, summary, about_intro, email, github,
                         github_user, linkedin, linkedin_user, location, education, institute, semester,
                         specialization, availability, photo, roles)
                         VALUES (1, :full_name, :title, :label, :intro, :summary, :about_intro, :email, :github,
                         :github_user, :linkedin, :linkedin_user, :location, :education, :institute, :semester,
                         :specialization, :availability, :photo, :roles)'
                    );
                    $stmt->execute([
                        ':full_name'      => $p['full_name'],
                        ':title'          => $p['title'],
                        ':label'          => $p['label'],
                        ':intro'          => $p['intro'],
                        ':summary'        => $p['summary'],
                        ':about_intro'    => $p['about_intro'],
                        ':email'          => $p['email'],
                        ':github'         => $p['github'],
                        ':github_user'    => $p['github_user'],
                        ':linkedin'       => $p['linkedin'],
                        ':linkedin_user'  => $p['linkedin_user'],
                        ':location'       => $p['location'],
                        ':education'      => $p['education'],
                        ':institute'      => $p['institute'],
                        ':semester'       => $p['semester'],
                        ':specialization' => $p['specialization'],
                        ':availability'   => $p['availability'],
                        ':photo'          => $p['photo'],
                        ':roles'          => json_encode($p['roles'], JSON_UNESCAPED_UNICODE),
                    ]);

                    $skillStmt = $pdo->prepare('INSERT INTO skills (category, icon, items, sort_order) VALUES (?, ?, ?, ?)');
                    foreach ($seed['skills'] as $i => $s) {
                        $skillStmt->execute([$s['category'], $s['icon'], $s['items'], $i]);
                    }

                    $svcStmt = $pdo->prepare('INSERT INTO services (icon, title, description, sort_order) VALUES (?, ?, ?, ?)');
                    foreach ($seed['services'] as $i => $s) {
                        $svcStmt->execute([$s['icon'], $s['title'], $s['description'], $i]);
                    }

                    $prjStmt = $pdo->prepare('INSERT INTO projects (title, slug, description, tech, features, image, live_url, github_url, featured, sort_order)
                                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                    foreach ($seed['projects'] as $i => $pr) {
                        $prjStmt->execute([
                            $pr['title'], $pr['slug'], $pr['description'], $pr['tech'], $pr['features'],
                            $pr['image'], $pr['live_url'], $pr['github_url'], $pr['featured'], $i,
                        ]);
                    }

                    $expStmt = $pdo->prepare('INSERT INTO experience (organization, position, program, description, technologies, sort_order)
                                              VALUES (?, ?, ?, ?, ?, ?)');
                    foreach ($seed['experience'] as $i => $ex) {
                        $expStmt->execute([$ex['organization'], $ex['position'], $ex['program'], $ex['description'], $ex['technologies'], $i]);
                    }

                    $eduStmt = $pdo->prepare('INSERT INTO education (degree, institute, semester, description, sort_order)
                                              VALUES (?, ?, ?, ?, ?)');
                    foreach ($seed['education'] as $i => $ed) {
                        $eduStmt->execute([$ed['degree'], $ed['institute'], $ed['semester'], $ed['description'], $i]);
                    }

                    $pdo->commit();
                    step($log, 'Seed portfolio content', true, count($seed['skills']) . ' skills · ' . count($seed['services']) . ' services · ' . count($seed['projects']) . ' projects');
                } catch (Throwable $e) {
                    $pdo->rollBack();
                    step($log, 'Seed portfolio content', false, $e->getMessage());
                    $failed = true;
                }
            }
        }

        /* ---------------- Admin account ---------------- */
        if (!$failed) {
            try {
                $count = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();

                if ($count > 0) {
                    step($log, 'Admin account exists', true, 'Password unchanged');
                } else {
                    $stmt = $pdo->prepare('INSERT INTO admins (username, email, password_hash) VALUES (?, ?, ?)');
                    $stmt->execute([
                        $config['admin']['username'],
                        $config['admin']['email'],
                        password_hash($config['admin']['password'], PASSWORD_DEFAULT),
                    ]);
                    step($log, 'Create admin account', true, $config['admin']['username']);
                }
            } catch (Throwable $e) {
                step($log, 'Create admin account', false, $e->getMessage());
                $failed = true;
            }
        }
    }
}

/* ---------------- CLI output ---------------- */
if ($isCli) {
    foreach ($log as $entry) {
        echo ($entry['ok'] ? '[ OK ] ' : '[FAIL] ') . $entry['label'] . ($entry['note'] ? ' — ' . $entry['note'] : '') . PHP_EOL;
    }
    echo $failed ? PHP_EOL . 'Installation failed.' . PHP_EOL : PHP_EOL . 'Installation complete. Open index.php' . PHP_EOL;
    exit($failed ? 1 : 0);
}

$pdoCheck  = db_server();
$dbExists  = false;
if ($pdoCheck) {
    try {
        $pdoCheck->query('USE `' . $config['db']['name'] . '`');
        $dbExists = (bool) $pdoCheck->query("SHOW TABLES LIKE 'profile'")->fetch();
    } catch (Throwable $e) {
        $dbExists = false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Install — Abdul Wasay Portfolio</title>
<style>
  :root{ --bg:#080B14; --bg2:#101626; --accent:#7C3AED; --accent2:#06B6D4; --line:rgba(255,255,255,.08); --muted:#A1A1AA; }
  *{ box-sizing:border-box; margin:0; padding:0; }
  body{
    min-height:100vh; display:grid; place-items:center; padding:40px 20px;
    background:
      radial-gradient(900px 500px at 15% 0%,rgba(124,58,237,.28),transparent 60%),
      radial-gradient(700px 500px at 90% 20%,rgba(6,182,212,.18),transparent 60%),
      var(--bg);
    color:#fff; font-family:'Inter',-apple-system,'Segoe UI',sans-serif; line-height:1.6;
  }
  .card{
    width:100%; max-width:640px; border-radius:22px; padding:38px;
    border:1px solid var(--line);
    background:linear-gradient(160deg,rgba(255,255,255,.06),rgba(255,255,255,.015));
    backdrop-filter:blur(18px);
    box-shadow:0 40px 100px -50px #000;
  }
  .brand{ font-size:1.2rem; font-weight:700; letter-spacing:-.02em; margin-bottom:6px; }
  .brand span{ color:var(--accent2); }
  h1{ font-size:1.6rem; letter-spacing:-.03em; margin:18px 0 8px; }
  p.sub{ color:var(--muted); font-size:.92rem; margin-bottom:26px; }
  .rows{ display:grid; gap:10px; margin:24px 0; }
  .row{
    display:flex; gap:12px; align-items:flex-start; padding:12px 14px; border-radius:10px;
    background:rgba(255,255,255,.035); border:1px solid var(--line); font-size:.86rem;
  }
  .row .ico{ width:18px; flex:0 0 auto; font-weight:700; }
  .row.ok .ico{ color:#34D399; }
  .row.bad .ico{ color:#F87171; }
  .row small{ display:block; color:#71717A; font-size:.76rem; }
  .btn{
    display:inline-flex; align-items:center; justify-content:center; gap:10px; width:100%;
    padding:15px 26px; border-radius:100px; border:none; cursor:pointer;
    font:inherit; font-weight:500; color:#fff;
    background:linear-gradient(100deg,#7C3AED,#5B21B6 45%,#0891B2);
    box-shadow:0 14px 40px -14px rgba(124,58,237,.95);
    transition:transform .3s ease, box-shadow .3s ease;
  }
  .btn:hover{ transform:translateY(-2px); box-shadow:0 20px 50px -14px rgba(124,58,237,1); }
  .btn-ghost{
    background:transparent; border:1px solid rgba(255,255,255,.14); box-shadow:none; color:#D4D4E0;
  }
  .btn-ghost:hover{ border-color:rgba(124,58,237,.6); background:rgba(124,58,237,.12); }
  .creds{
    margin-top:18px; padding:16px 18px; border-radius:12px; font-size:.84rem;
    background:rgba(6,182,212,.07); border:1px solid rgba(6,182,212,.24);
  }
  .creds strong{ color:#67E8F9; }
  .creds code{ background:rgba(0,0,0,.35); padding:2px 7px; border-radius:5px; font-size:.82rem; }
  .note{ font-size:.76rem; color:#5F5F72; margin-top:16px; text-align:center; }
  .warn{
    padding:12px 14px; border-radius:10px; font-size:.82rem; margin-bottom:20px;
    background:rgba(251,191,36,.08); border:1px solid rgba(251,191,36,.28); color:#FCD34D;
  }
  a{ color:var(--accent2); }
  .links{ display:grid; gap:10px; margin-top:22px; }
</style>
</head>
<body>
<div class="card">
  <div class="brand">AW<span>.</span></div>

  <?php if ($failed): ?>
    <h1>Installation failed</h1>
    <p class="sub">Fix the item below, then reload this page.</p>
  <?php elseif ($run): ?>
    <h1>Installation complete 🎉</h1>
    <p class="sub">Your portfolio is ready. Database, tables, content and admin account are in place.</p>
  <?php else: ?>
    <h1>Install portfolio</h1>
    <p class="sub">This will create the database <code><?= e($config['db']['name']) ?></code>, build all tables, seed your content and create the admin account.</p>
    <?php if (!$pdoCheck): ?>
      <div class="warn">MySQL is not reachable on <?= e($config['db']['host']) ?>:<?= e((string) $config['db']['port']) ?>. Start MySQL in the XAMPP control panel first.</div>
    <?php elseif ($dbExists): ?>
      <div class="warn">Already installed. Running again will not overwrite your content or admin password.</div>
    <?php endif; ?>
  <?php endif; ?>

  <?php if ($log): ?>
    <div class="rows">
      <?php foreach ($log as $entry): ?>
        <div class="row <?= $entry['ok'] ? 'ok' : 'bad' ?>">
          <span class="ico"><?= $entry['ok'] ? '✓' : '✕' ?></span>
          <span><?= e($entry['label']) ?><?php if ($entry['note']): ?><small><?= e($entry['note']) ?></small><?php endif; ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($run && !$failed): ?>
    <div class="creds">
      <strong>Admin login</strong><br>
      URL: <code>admin/</code><br>
      Username: <code><?= e($config['admin']['username']) ?></code><br>
      Password: <code><?= e($config['admin']['password']) ?></code>
      <?php if ($already): ?><br><small>Existing content was kept intact.</small><?php endif; ?>
    </div>
    <div class="links">
      <a class="btn" href="index.php">Open the portfolio</a>
      <a class="btn btn-ghost" href="admin/">Go to admin panel</a>
    </div>
    <p class="note">For security, delete <code>install.php</code> now, and change the admin password after logging in.</p>
  <?php elseif (!$failed): ?>
    <form method="post">
      <?= csrf_field() ?>
      <button type="submit" class="btn" <?= $pdoCheck ? '' : 'disabled' ?>>
        <?= $dbExists ? 'Re-run installer' : 'Install now' ?>
      </button>
    </form>
    <p class="note">Database settings live in <code>config/config.php</code>.</p>
  <?php endif; ?>
</div>
</body>
</html>
