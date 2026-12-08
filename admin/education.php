<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
$admin = require_admin();

$pdo    = db();
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$errors = [];

$row = ['id' => 0, 'degree' => '', 'institute' => '', 'semester' => '', 'description' => '', 'sort_order' => 0];

if (is_post() && $pdo) {
    require_admin_post();
    $postAction = clean($_POST['action'] ?? '');

    if ($postAction === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare('DELETE FROM education WHERE id = ?')->execute([$id]);
            flash('success', 'Education entry deleted.');
        }
        redirect('education.php');
    }

    if ($postAction === 'save') {
        $id  = (int) ($_POST['id'] ?? 0);
        $row = [
            'id'          => $id,
            'degree'      => clean($_POST['degree'] ?? ''),
            'institute'   => clean($_POST['institute'] ?? ''),
            'semester'    => clean($_POST['semester'] ?? ''),
            'description' => clean($_POST['description'] ?? ''),
            'sort_order'  => (int) ($_POST['sort_order'] ?? 0),
        ];

        if ($row['degree'] === '') {
            $errors['degree'] = 'Degree is required.';
        }
        if ($row['institute'] === '') {
            $errors['institute'] = 'Institute is required.';
        }

        if (!$errors) {
            try {
                if ($id > 0) {
                    $pdo->prepare('UPDATE education SET degree = ?, institute = ?, semester = ?, description = ?, sort_order = ? WHERE id = ?')
                        ->execute([$row['degree'], $row['institute'], $row['semester'], $row['description'], $row['sort_order'], $id]);
                    flash('success', 'Education updated.');
                } else {
                    $pdo->prepare('INSERT INTO education (degree, institute, semester, description, sort_order) VALUES (?, ?, ?, ?, ?)')
                        ->execute([$row['degree'], $row['institute'], $row['semester'], $row['description'], $row['sort_order']]);
                    flash('success', 'Education added.');
                }
                redirect('education.php');
            } catch (Throwable $e) {
                $errors['form'] = 'Database error. Please try again.';
            }
        }
    }
}

if ($editId > 0 && $pdo && !is_post()) {
    $stmt = $pdo->prepare('SELECT * FROM education WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $found = $stmt->fetch();
    if ($found) {
        $row = array_merge($row, $found);
    }
}

$items = [];
if ($pdo) {
    try {
        $items = $pdo->query('SELECT * FROM education ORDER BY sort_order ASC, id ASC')->fetchAll();
    } catch (Throwable $e) {
        $items = [];
    }
}

$pageTitle    = 'Education';
$pageSubtitle = 'Academic background and qualifications';
$activePage   = 'education.php';

require __DIR__ . '/includes/header.php';
?>

<?php if (!empty($errors['form'])): ?>
    <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i><span><?= e($errors['form']) ?></span></div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <div><h2><?= $row['id'] > 0 ? 'Edit education' : 'Add education' ?></h2><p>Shown on the Education timeline</p></div>
    </div>
    <div class="panel-body">
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">

            <div class="form-grid">
                <div class="field full">
                    <label for="degree">Degree *</label>
                    <input type="text" id="degree" name="degree" value="<?= e($row['degree']) ?>" placeholder="Advanced Diploma in Software Engineering (ADSE)" required maxlength="180">
                    <?php if (!empty($errors['degree'])): ?><span class="error"><?= e($errors['degree']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="institute">Institute *</label>
                    <input type="text" id="institute" name="institute" value="<?= e($row['institute']) ?>" placeholder="Aptech Learning" required maxlength="150">
                    <?php if (!empty($errors['institute'])): ?><span class="error"><?= e($errors['institute']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="semester">Semester / status</label>
                    <input type="text" id="semester" name="semester" value="<?= e($row['semester']) ?>" placeholder="Semester 4" maxlength="60">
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
                <?php if ($row['id'] > 0): ?><a href="education.php" class="btn btn-ghost">Cancel edit</a><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><div><h2>All entries</h2><p><?= count($items) ?> total</p></div></div>
    <?php if (!$items): ?>
        <div class="empty"><i class="fa-solid fa-graduation-cap"></i>No education entries yet.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Degree</th><th>Institute</th><th>Status</th><th class="actions">Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($items as $x): ?>
                        <tr>
                            <td><strong><?= e($x['degree']) ?></strong></td>
                            <td class="muted"><?= e($x['institute']) ?></td>
                            <td class="muted"><?= e($x['semester']) ?></td>
                            <td class="actions">
                                <a href="education.php?edit=<?= (int) $x['id'] ?>" class="btn btn-icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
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
