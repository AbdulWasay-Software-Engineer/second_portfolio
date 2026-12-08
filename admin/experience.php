<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
$admin = require_admin();

$pdo    = db();
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$errors = [];

$row = ['id' => 0, 'organization' => '', 'position' => '', 'program' => '', 'description' => '', 'technologies' => '', 'sort_order' => 0];

if (is_post() && $pdo) {
    require_admin_post();
    $postAction = clean($_POST['action'] ?? '');

    if ($postAction === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare('DELETE FROM experience WHERE id = ?')->execute([$id]);
            flash('success', 'Experience entry deleted.');
        }
        redirect('experience.php');
    }

    if ($postAction === 'save') {
        $id  = (int) ($_POST['id'] ?? 0);
        $row = [
            'id'           => $id,
            'organization' => clean($_POST['organization'] ?? ''),
            'position'     => clean($_POST['position'] ?? ''),
            'program'      => clean($_POST['program'] ?? ''),
            'description'  => clean($_POST['description'] ?? ''),
            'technologies' => clean($_POST['technologies'] ?? ''),
            'sort_order'   => (int) ($_POST['sort_order'] ?? 0),
        ];

        if ($row['organization'] === '') {
            $errors['organization'] = 'Organization is required.';
        }
        if ($row['position'] === '') {
            $errors['position'] = 'Position is required.';
        }

        if (!$errors) {
            try {
                if ($id > 0) {
                    $pdo->prepare('UPDATE experience SET organization = ?, position = ?, program = ?, description = ?, technologies = ?, sort_order = ? WHERE id = ?')
                        ->execute([$row['organization'], $row['position'], $row['program'], $row['description'], $row['technologies'], $row['sort_order'], $id]);
                    flash('success', 'Experience updated.');
                } else {
                    $pdo->prepare('INSERT INTO experience (organization, position, program, description, technologies, sort_order) VALUES (?, ?, ?, ?, ?, ?)')
                        ->execute([$row['organization'], $row['position'], $row['program'], $row['description'], $row['technologies'], $row['sort_order']]);
                    flash('success', 'Experience added.');
                }
                redirect('experience.php');
            } catch (Throwable $e) {
                $errors['form'] = 'Database error. Please try again.';
            }
        }
    }
}

if ($editId > 0 && $pdo && !is_post()) {
    $stmt = $pdo->prepare('SELECT * FROM experience WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $found = $stmt->fetch();
    if ($found) {
        $row = array_merge($row, $found);
    }
}

$items = [];
if ($pdo) {
    try {
        $items = $pdo->query('SELECT * FROM experience ORDER BY sort_order ASC, id ASC')->fetchAll();
    } catch (Throwable $e) {
        $items = [];
    }
}

$pageTitle    = 'Experience';
$pageSubtitle = 'Internships and practical experience';
$activePage   = 'experience.php';

require __DIR__ . '/includes/header.php';
?>

<?php if (!empty($errors['form'])): ?>
    <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i><span><?= e($errors['form']) ?></span></div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <div><h2><?= $row['id'] > 0 ? 'Edit experience' : 'Add experience' ?></h2><p>Shown on the Experience timeline</p></div>
    </div>
    <div class="panel-body">
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">

            <div class="form-grid">
                <div class="field">
                    <label for="organization">Organization *</label>
                    <input type="text" id="organization" name="organization" value="<?= e($row['organization']) ?>" placeholder="InternDom" required maxlength="150">
                    <?php if (!empty($errors['organization'])): ?><span class="error"><?= e($errors['organization']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="position">Position *</label>
                    <input type="text" id="position" name="position" value="<?= e($row['position']) ?>" placeholder="Backend Development Intern" required maxlength="150">
                    <?php if (!empty($errors['position'])): ?><span class="error"><?= e($errors['position']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="program">Program / duration</label>
                    <input type="text" id="program" name="program" value="<?= e($row['program']) ?>" placeholder="1-Month Practical Internship" maxlength="150">
                </div>
                <div class="field">
                    <label for="technologies">Technologies</label>
                    <input type="text" id="technologies" name="technologies" value="<?= e($row['technologies']) ?>" placeholder="Node.js, Express.js, MongoDB" maxlength="255">
                    <small>Comma separated.</small>
                </div>
                <div class="field full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"><?= e($row['description']) ?></textarea>
                </div>
                <div class="field">
                    <label for="sort_order">Sort order</label>
                    <input type="number" id="sort_order" name="sort_order" value="<?= (int) $row['sort_order'] ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                <?php if ($row['id'] > 0): ?><a href="experience.php" class="btn btn-ghost">Cancel edit</a><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><div><h2>All entries</h2><p><?= count($items) ?> total</p></div></div>
    <?php if (!$items): ?>
        <div class="empty"><i class="fa-solid fa-briefcase"></i>No experience entries yet.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Position</th><th>Organization</th><th>Program</th><th class="actions">Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($items as $x): ?>
                        <tr>
                            <td><strong><?= e($x['position']) ?></strong></td>
                            <td class="muted"><?= e($x['organization']) ?></td>
                            <td class="muted"><?= e($x['program']) ?></td>
                            <td class="actions">
                                <a href="experience.php?edit=<?= (int) $x['id'] ?>" class="btn btn-icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form method="post" style="display:inline" data-confirm="Delete this entry?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $x['id'] ?>">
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
