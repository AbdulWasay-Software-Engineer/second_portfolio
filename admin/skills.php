<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
$admin = require_admin();

$pdo    = db();
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$errors = [];

$row = ['id' => 0, 'category' => '', 'icon' => 'fa-solid fa-code', 'items' => '', 'sort_order' => 0];

if (is_post() && $pdo) {
    require_admin_post();
    $postAction = clean($_POST['action'] ?? '');

    if ($postAction === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare('DELETE FROM skills WHERE id = ?')->execute([$id]);
            flash('success', 'Skill category deleted.');
        }
        redirect('skills.php');
    }

    if ($postAction === 'save') {
        $id  = (int) ($_POST['id'] ?? 0);
        $row = [
            'id'         => $id,
            'category'   => clean($_POST['category'] ?? ''),
            'icon'       => clean($_POST['icon'] ?? 'fa-solid fa-code'),
            'items'      => clean($_POST['items'] ?? ''),
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ];

        if ($row['category'] === '') {
            $errors['category'] = 'Category name is required.';
        }
        if ($row['items'] === '') {
            $errors['items'] = 'Add at least one skill.';
        }

        if (!$errors) {
            try {
                if ($id > 0) {
                    $pdo->prepare('UPDATE skills SET category = ?, icon = ?, items = ?, sort_order = ? WHERE id = ?')
                        ->execute([$row['category'], $row['icon'], $row['items'], $row['sort_order'], $id]);
                    flash('success', 'Skill category updated.');
                } else {
                    $pdo->prepare('INSERT INTO skills (category, icon, items, sort_order) VALUES (?, ?, ?, ?)')
                        ->execute([$row['category'], $row['icon'], $row['items'], $row['sort_order']]);
                    flash('success', 'Skill category added.');
                }
                redirect('skills.php');
            } catch (Throwable $e) {
                $errors['form'] = 'Database error. Please try again.';
            }
        }
    }
}

if ($editId > 0 && $pdo && !is_post()) {
    $stmt = $pdo->prepare('SELECT * FROM skills WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $found = $stmt->fetch();
    if ($found) {
        $row = array_merge($row, $found);
    }
}

$skills = [];
if ($pdo) {
    try {
        $skills = $pdo->query('SELECT * FROM skills ORDER BY sort_order ASC, id ASC')->fetchAll();
    } catch (Throwable $e) {
        $skills = [];
    }
}

$pageTitle    = 'Skills';
$pageSubtitle = 'Group your technical skills into categories';
$activePage   = 'skills.php';

require __DIR__ . '/includes/header.php';
?>

<?php if (!empty($errors['form'])): ?>
    <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i><span><?= e($errors['form']) ?></span></div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <div>
            <h2><?= $row['id'] > 0 ? 'Edit category' : 'Add category' ?></h2>
            <p>Categories appear as cards in the Skills section</p>
        </div>
    </div>
    <div class="panel-body">
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">

            <div class="form-grid">
                <div class="field">
                    <label for="category">Category *</label>
                    <input type="text" id="category" name="category" value="<?= e($row['category']) ?>" placeholder="Frontend Development" required maxlength="120">
                    <?php if (!empty($errors['category'])): ?><span class="error"><?= e($errors['category']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="icon">Font Awesome icon</label>
                    <input type="text" id="icon" name="icon" value="<?= e($row['icon']) ?>" placeholder="fa-solid fa-code">
                    <small>Example: fa-solid fa-database</small>
                </div>
                <div class="field full">
                    <label for="items">Skills *</label>
                    <textarea id="items" name="items" rows="3" required placeholder="HTML5, CSS3, JavaScript, Bootstrap 5"><?= e($row['items']) ?></textarea>
                    <small>Comma separated.</small>
                    <?php if (!empty($errors['items'])): ?><span class="error"><?= e($errors['items']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="sort_order">Sort order</label>
                    <input type="number" id="sort_order" name="sort_order" value="<?= (int) $row['sort_order'] ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                <?php if ($row['id'] > 0): ?>
                    <a href="skills.php" class="btn btn-ghost">Cancel edit</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div><h2>Existing categories</h2><p><?= count($skills) ?> total</p></div>
    </div>
    <?php if (!$skills): ?>
        <div class="empty"><i class="fa-solid fa-code"></i>No skill categories yet.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Category</th><th>Skills</th><th>Order</th><th class="actions">Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($skills as $s): ?>
                        <tr>
                            <td><i class="<?= e($s['icon']) ?>" style="color:#C4B5FD; margin-right:8px"></i><strong><?= e($s['category']) ?></strong></td>
                            <td style="max-width:420px">
                                <?php foreach (split_list((string) $s['items']) as $item): ?>
                                    <span class="tag"><?= e($item) ?></span>
                                <?php endforeach; ?>
                            </td>
                            <td class="muted"><?= (int) $s['sort_order'] ?></td>
                            <td class="actions">
                                <a href="skills.php?edit=<?= (int) $s['id'] ?>" class="btn btn-icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form method="post" style="display:inline" data-confirm="Delete this category?">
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
