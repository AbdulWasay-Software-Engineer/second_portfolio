<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
$admin = require_admin();

$pdo    = db();
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$errors = [];

$row = ['id' => 0, 'icon' => 'fa-solid fa-code', 'title' => '', 'description' => '', 'sort_order' => 0];

if (is_post() && $pdo) {
    require_admin_post();
    $postAction = clean($_POST['action'] ?? '');

    if ($postAction === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare('DELETE FROM services WHERE id = ?')->execute([$id]);
            flash('success', 'Service deleted.');
        }
        redirect('services.php');
    }

    if ($postAction === 'save') {
        $id  = (int) ($_POST['id'] ?? 0);
        $row = [
            'id'          => $id,
            'icon'        => clean($_POST['icon'] ?? 'fa-solid fa-code'),
            'title'       => clean($_POST['title'] ?? ''),
            'description' => clean($_POST['description'] ?? ''),
            'sort_order'  => (int) ($_POST['sort_order'] ?? 0),
        ];

        if ($row['title'] === '') {
            $errors['title'] = 'Title is required.';
        }
        if ($row['description'] === '') {
            $errors['description'] = 'Description is required.';
        }

        if (!$errors) {
            try {
                if ($id > 0) {
                    $pdo->prepare('UPDATE services SET icon = ?, title = ?, description = ?, sort_order = ? WHERE id = ?')
                        ->execute([$row['icon'], $row['title'], $row['description'], $row['sort_order'], $id]);
                    flash('success', 'Service updated.');
                } else {
                    $pdo->prepare('INSERT INTO services (icon, title, description, sort_order) VALUES (?, ?, ?, ?)')
                        ->execute([$row['icon'], $row['title'], $row['description'], $row['sort_order']]);
                    flash('success', 'Service added.');
                }
                redirect('services.php');
            } catch (Throwable $e) {
                $errors['form'] = 'Database error. Please try again.';
            }
        }
    }
}

if ($editId > 0 && $pdo && !is_post()) {
    $stmt = $pdo->prepare('SELECT * FROM services WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $found = $stmt->fetch();
    if ($found) {
        $row = array_merge($row, $found);
    }
}

$services = [];
if ($pdo) {
    try {
        $services = $pdo->query('SELECT * FROM services ORDER BY sort_order ASC, id ASC')->fetchAll();
    } catch (Throwable $e) {
        $services = [];
    }
}

$pageTitle    = 'Services';
$pageSubtitle = 'What you offer — shown as cards on the site';
$activePage   = 'services.php';

require __DIR__ . '/includes/header.php';
?>

<?php if (!empty($errors['form'])): ?>
    <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i><span><?= e($errors['form']) ?></span></div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <div>
            <h2><?= $row['id'] > 0 ? 'Edit service' : 'Add service' ?></h2>
            <p>Keep descriptions to one or two sentences</p>
        </div>
    </div>
    <div class="panel-body">
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">

            <div class="form-grid">
                <div class="field">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" value="<?= e($row['title']) ?>" placeholder="Backend Development" required maxlength="120">
                    <?php if (!empty($errors['title'])): ?><span class="error"><?= e($errors['title']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="icon">Font Awesome icon</label>
                    <input type="text" id="icon" name="icon" value="<?= e($row['icon']) ?>" placeholder="fa-solid fa-server">
                    <small>Example: fa-solid fa-database</small>
                </div>
                <div class="field full">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" rows="3" required><?= e($row['description']) ?></textarea>
                    <?php if (!empty($errors['description'])): ?><span class="error"><?= e($errors['description']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="sort_order">Sort order</label>
                    <input type="number" id="sort_order" name="sort_order" value="<?= (int) $row['sort_order'] ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                <?php if ($row['id'] > 0): ?><a href="services.php" class="btn btn-ghost">Cancel edit</a><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><div><h2>Existing services</h2><p><?= count($services) ?> total</p></div></div>
    <?php if (!$services): ?>
        <div class="empty"><i class="fa-solid fa-layer-group"></i>No services yet.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Service</th><th>Description</th><th>Order</th><th class="actions">Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($services as $s): ?>
                        <tr>
                            <td><i class="<?= e($s['icon']) ?>" style="color:#67E8F9; margin-right:8px"></i><strong><?= e($s['title']) ?></strong></td>
                            <td class="muted truncate-cell"><?= e($s['description']) ?></td>
                            <td class="muted"><?= (int) $s['sort_order'] ?></td>
                            <td class="actions">
                                <a href="services.php?edit=<?= (int) $s['id'] ?>" class="btn btn-icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form method="post" style="display:inline" data-confirm="Delete this service?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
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
