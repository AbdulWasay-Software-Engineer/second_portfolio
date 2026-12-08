<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
$admin = require_admin();

$pdo = db();
$filter = ($_GET['filter'] ?? 'all') === 'unread' ? 'unread' : 'all';
$viewId = isset($_GET['view']) ? (int) $_GET['view'] : 0;

/* ---------------- Actions ---------------- */
if (is_post() && $pdo) {
    require_admin_post();
    $action = clean($_POST['action'] ?? '');
    $id     = (int) ($_POST['id'] ?? 0);

    try {
        if ($action === 'delete' && $id > 0) {
            $pdo->prepare('DELETE FROM messages WHERE id = ?')->execute([$id]);
            flash('success', 'Message deleted.');
        } elseif ($action === 'toggle' && $id > 0) {
            $pdo->prepare('UPDATE messages SET is_read = 1 - is_read WHERE id = ?')->execute([$id]);
            flash('success', 'Message status updated.');
        } elseif ($action === 'mark_all') {
            $pdo->exec('UPDATE messages SET is_read = 1 WHERE is_read = 0');
            flash('success', 'All messages marked as read.');
        }
    } catch (Throwable $e) {
        flash('error', 'Action failed. Please try again.');
    }

    redirect('messages.php' . ($filter === 'unread' ? '?filter=unread' : ''));
}

/* ---------------- Data ---------------- */
$messages = [];
$single   = null;

if ($pdo) {
    try {
        $sql = 'SELECT * FROM messages';
        if ($filter === 'unread') {
            $sql .= ' WHERE is_read = 0';
        }
        $sql .= ' ORDER BY created_at DESC';
        $messages = $pdo->query($sql)->fetchAll();

        if ($viewId > 0) {
            $stmt = $pdo->prepare('SELECT * FROM messages WHERE id = ? LIMIT 1');
            $stmt->execute([$viewId]);
            $single = $stmt->fetch() ?: null;

            if ($single && (int) $single['is_read'] === 0) {
                $pdo->prepare('UPDATE messages SET is_read = 1 WHERE id = ?')->execute([$viewId]);
                $single['is_read'] = 1;
            }
        }
    } catch (Throwable $e) {
        flash('error', 'Could not load messages.');
    }
}

$unreadTotal = unread_count();

$pageTitle    = 'Messages';
$pageSubtitle = $unreadTotal > 0 ? $unreadTotal . ' unread message' . ($unreadTotal === 1 ? '' : 's') : 'All caught up';
$activePage   = 'messages.php';

require __DIR__ . '/includes/header.php';
?>

<?php if ($single): ?>
    <div class="panel">
        <div class="panel-head">
            <div>
                <h2><?= e($single['subject']) ?></h2>
                <p><?= e($single['name']) ?> · <?= e($single['email']) ?></p>
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap">
                <a href="mailto:<?= e($single['email']) ?>?subject=Re: <?= e($single['subject']) ?>" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-reply"></i> Reply
                </a>
                <a href="messages.php" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i> Back</a>
            </div>
        </div>
        <div class="panel-body">
            <div class="detail-grid">
                <div class="detail-row"><span>From</span><strong><?= e($single['name']) ?> &lt;<?= e($single['email']) ?>&gt;</strong></div>
                <div class="detail-row"><span>Received</span><strong><?= e(date('d M Y, h:i A', strtotime($single['created_at']))) ?></strong></div>
                <div class="detail-row"><span>IP address</span><strong class="muted"><?= e($single['ip_address'] ?? '—') ?></strong></div>
                <div class="detail-row"><span>Subject</span><strong><?= e($single['subject']) ?></strong></div>
            </div>

            <div class="msg-body"><?= e($single['message']) ?></div>

            <div class="form-actions">
                <form method="post" data-confirm="Delete this message permanently?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $single['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Delete</button>
                </form>
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="id" value="<?= (int) $single['id'] ?>">
                    <button type="submit" class="btn btn-ghost btn-sm">
                        <i class="fa-solid fa-envelope"></i> Mark as unread
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <div>
            <h2>Inbox</h2>
            <p><?= count($messages) ?> message<?= count($messages) === 1 ? '' : 's' ?> <?= $filter === 'unread' ? 'unread' : 'total' ?></p>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap">
            <a href="messages.php" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-ghost' ?>">All</a>
            <a href="messages.php?filter=unread" class="btn btn-sm <?= $filter === 'unread' ? 'btn-primary' : 'btn-ghost' ?>">Unread</a>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="mark_all">
                <button type="submit" class="btn btn-ghost btn-sm"><i class="fa-solid fa-check-double"></i> Mark all read</button>
            </form>
        </div>
    </div>

    <?php if (!$messages): ?>
        <div class="empty">
            <i class="fa-regular fa-envelope"></i>
            No messages here yet.
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>From</th>
                        <th>Subject</th>
                        <th>Received</th>
                        <th class="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $m): ?>
                        <tr class="<?= (int) $m['is_read'] === 0 ? 'unread' : '' ?>">
                            <td>
                                <?php if ((int) $m['is_read'] === 0): ?>
                                    <span class="pill pill-new">New</span>
                                <?php else: ?>
                                    <span class="pill pill-ok">Read</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= e($m['name']) ?></strong>
                                <div class="muted" style="font-size:.76rem"><?= e($m['email']) ?></div>
                            </td>
                            <td>
                                <a href="messages.php?view=<?= (int) $m['id'] ?>" class="msg-subject"><?= e($m['subject']) ?></a>
                                <div class="msg-preview"><?= e(mb_substr($m['message'], 0, 80)) ?><?= mb_strlen($m['message']) > 80 ? '…' : '' ?></div>
                            </td>
                            <td class="muted" style="white-space:nowrap"><?= e(time_ago($m['created_at'])) ?></td>
                            <td class="actions">
                                <a href="messages.php?view=<?= (int) $m['id'] ?>" class="btn btn-icon" title="Open"><i class="fa-solid fa-eye"></i></a>
                                <form method="post" style="display:inline" data-confirm="Delete this message?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                                    <button type="submit" class="btn btn-icon" title="Delete" style="color:#FCA5A5"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
