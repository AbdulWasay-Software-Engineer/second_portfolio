<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
$admin = require_admin();

$pdo = db();
$stats = ['messages' => 0, 'unread' => 0, 'projects' => 0, 'skills' => 0, 'services' => 0, 'today' => 0];
$recent = [];

if ($pdo) {
    try {
        $stats['messages'] = (int) $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn();
        $stats['unread']   = (int) $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
        $stats['today']    = (int) $pdo->query('SELECT COUNT(*) FROM messages WHERE DATE(created_at) = CURDATE()')->fetchColumn();
        $stats['projects'] = (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
        $stats['skills']   = (int) $pdo->query('SELECT COUNT(*) FROM skills')->fetchColumn();
        $stats['services'] = (int) $pdo->query('SELECT COUNT(*) FROM services')->fetchColumn();

        $recent = $pdo->query('SELECT id, name, email, subject, message, is_read, created_at FROM messages ORDER BY created_at DESC LIMIT 6')->fetchAll();
    } catch (Throwable $e) {
        // tables missing — installer not run
    }
}

$pageTitle    = 'Dashboard';
$pageSubtitle = 'Overview of your portfolio activity';
$activePage   = 'index.php';

require __DIR__ . '/includes/header.php';
?>

<?php if (!$pdo): ?>
    <div class="alert alert-error">
        <i class="fa-solid fa-database"></i>
        <span>Database not connected. Start MySQL in XAMPP, then run <strong>install.php</strong>.</span>
    </div>
<?php endif; ?>

<div class="stat-grid">
    <div class="stat-card">
        <div class="label">Messages</div>
        <div class="value"><?= $stats['messages'] ?></div>
        <div class="meta"><?= $stats['today'] ?> received today</div>
        <i class="fa-solid fa-envelope"></i>
    </div>
    <div class="stat-card">
        <div class="label">Unread</div>
        <div class="value"><?= $stats['unread'] ?></div>
        <div class="meta">Needs your attention</div>
        <i class="fa-solid fa-bell"></i>
    </div>
    <div class="stat-card">
        <div class="label">Projects</div>
        <div class="value"><?= $stats['projects'] ?></div>
        <div class="meta">Published on site</div>
        <i class="fa-solid fa-diagram-project"></i>
    </div>
    <div class="stat-card">
        <div class="label">Skills &amp; Services</div>
        <div class="value"><?= $stats['skills'] + $stats['services'] ?></div>
        <div class="meta"><?= $stats['skills'] ?> categories · <?= $stats['services'] ?> services</div>
        <i class="fa-solid fa-layer-group"></i>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div>
            <h2>Recent messages</h2>
            <p>Latest enquiries from the contact form</p>
        </div>
        <a href="messages.php" class="btn btn-ghost btn-sm">View all <i class="fa-solid fa-arrow-right"></i></a>
    </div>

    <?php if (!$recent): ?>
        <div class="empty">
            <i class="fa-regular fa-envelope-open"></i>
            No messages yet. They will appear here as soon as someone uses the contact form.
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>From</th>
                        <th>Subject</th>
                        <th>Received</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent as $m): ?>
                        <tr class="<?= (int) $m['is_read'] === 0 ? 'unread' : '' ?>">
                            <td>
                                <strong><?= e($m['name']) ?></strong>
                                <div class="muted" style="font-size:.76rem"><?= e($m['email']) ?></div>
                            </td>
                            <td>
                                <div class="msg-subject"><?= e($m['subject']) ?></div>
                                <div class="msg-preview"><?= e(mb_substr($m['message'], 0, 70)) ?><?= mb_strlen($m['message']) > 70 ? '…' : '' ?></div>
                            </td>
                            <td class="muted"><?= e(time_ago($m['created_at'])) ?></td>
                            <td class="actions">
                                <a href="messages.php?view=<?= (int) $m['id'] ?>" class="btn btn-icon" aria-label="Open message">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel-head">
        <div>
            <h2>Quick actions</h2>
            <p>Jump straight into editing</p>
        </div>
    </div>
    <div class="panel-body" style="display:flex; gap:10px; flex-wrap:wrap">
        <a href="projects.php?action=new" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add project</a>
        <a href="profile.php" class="btn btn-ghost"><i class="fa-solid fa-user-pen"></i> Edit profile</a>
        <a href="skills.php" class="btn btn-ghost"><i class="fa-solid fa-code"></i> Manage skills</a>
        <a href="services.php" class="btn btn-ghost"><i class="fa-solid fa-layer-group"></i> Manage services</a>
        <a href="../index.php" target="_blank" rel="noopener" class="btn btn-ghost"><i class="fa-solid fa-eye"></i> Preview site</a>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
