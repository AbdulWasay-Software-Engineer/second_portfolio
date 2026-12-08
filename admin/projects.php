<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
$admin = require_admin();

$pdo     = db();
$action  = clean($_GET['action'] ?? '');
$editId  = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$errors  = [];

$row = [
    'id' => 0, 'title' => '', 'slug' => '', 'description' => '', 'tech' => '',
    'features' => '', 'image' => '', 'live_url' => '', 'github_url' => '',
    'featured' => 1, 'sort_order' => 0,
];

/* ---------------- Save ---------------- */
if (is_post() && $pdo) {
    require_admin_post();
    $postAction = clean($_POST['action'] ?? '');

    if ($postAction === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $pdo->prepare('DELETE FROM projects WHERE id = ?')->execute([$id]);
                flash('success', 'Project deleted.');
            } catch (Throwable $e) {
                flash('error', 'Could not delete project.');
            }
        }
        redirect('projects.php');
    }

    if ($postAction === 'save') {
        $id = (int) ($_POST['id'] ?? 0);

        $row = [
            'id'          => $id,
            'title'       => clean($_POST['title'] ?? ''),
            'slug'        => clean($_POST['slug'] ?? ''),
            'description' => clean($_POST['description'] ?? ''),
            'tech'        => clean($_POST['tech'] ?? ''),
            'features'    => clean($_POST['features'] ?? ''),
            'image'       => clean($_POST['image'] ?? ''),
            'live_url'    => clean($_POST['live_url'] ?? ''),
            'github_url'  => clean($_POST['github_url'] ?? ''),
            'featured'    => isset($_POST['featured']) ? 1 : 0,
            'sort_order'  => (int) ($_POST['sort_order'] ?? 0),
        ];

        if ($row['title'] === '') {
            $errors['title'] = 'Title is required.';
        }
        if ($row['description'] === '') {
            $errors['description'] = 'Description is required.';
        }
        if ($row['tech'] === '') {
            $errors['tech'] = 'Add at least one technology.';
        }
        if ($row['slug'] === '') {
            $row['slug'] = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $row['title']) ?? '');
        }
        foreach (['live_url', 'github_url'] as $urlKey) {
            if ($row[$urlKey] !== '' && !filter_var($row[$urlKey], FILTER_VALIDATE_URL)) {
                $errors[$urlKey] = 'Enter a valid URL (starting with https://).';
            }
        }

        try {
            $uploaded = handle_image_upload('image_file', 'projects');
            if ($uploaded !== null) {
                $row['image'] = $uploaded;
            }
        } catch (RuntimeException $e) {
            $errors['image_file'] = $e->getMessage();
        }

        if (!$errors) {
            try {
                if ($id > 0) {
                    $stmt = $pdo->prepare(
                        'UPDATE projects SET title = :title, slug = :slug, description = :description, tech = :tech,
                         features = :features, image = :image, live_url = :live_url, github_url = :github_url,
                         featured = :featured, sort_order = :sort_order WHERE id = :id'
                    );
                    $stmt->execute([
                        ':title' => $row['title'], ':slug' => $row['slug'], ':description' => $row['description'],
                        ':tech' => $row['tech'], ':features' => $row['features'], ':image' => $row['image'],
                        ':live_url' => $row['live_url'] ?: null, ':github_url' => $row['github_url'] ?: null,
                        ':featured' => $row['featured'], ':sort_order' => $row['sort_order'], ':id' => $id,
                    ]);
                    flash('success', 'Project updated.');
                } else {
                    $stmt = $pdo->prepare(
                        'INSERT INTO projects (title, slug, description, tech, features, image, live_url, github_url, featured, sort_order)
                         VALUES (:title, :slug, :description, :tech, :features, :image, :live_url, :github_url, :featured, :sort_order)'
                    );
                    $stmt->execute([
                        ':title' => $row['title'], ':slug' => $row['slug'], ':description' => $row['description'],
                        ':tech' => $row['tech'], ':features' => $row['features'], ':image' => $row['image'],
                        ':live_url' => $row['live_url'] ?: null, ':github_url' => $row['github_url'] ?: null,
                        ':featured' => $row['featured'], ':sort_order' => $row['sort_order'],
                    ]);
                    flash('success', 'Project added.');
                }
                redirect('projects.php');
            } catch (Throwable $e) {
                $errors['form'] = 'Database error. Please try again.';
            }
        }
    }
}

/* ---------------- Load for edit ---------------- */
if ($editId > 0 && $pdo && !is_post()) {
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ? LIMIT 1');
    $stmt->execute([$editId]);
    $found = $stmt->fetch();
    if ($found) {
        $row = array_merge($row, $found);
        $action = 'edit';
    }
}

$projects = [];
if ($pdo) {
    try {
        $projects = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC')->fetchAll();
    } catch (Throwable $e) {
        $projects = [];
    }
}

$showForm     = $action === 'new' || $action === 'edit' || $errors;
$pageTitle    = 'Projects';
$pageSubtitle = 'Add, edit or remove portfolio projects';
$activePage   = 'projects.php';

require __DIR__ . '/includes/header.php';
?>

<?php if (!empty($errors['form'])): ?>
    <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i><span><?= e($errors['form']) ?></span></div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <div>
            <h2><?= $showForm && $row['id'] > 0 ? 'Edit project' : ($showForm ? 'New project' : 'All projects') ?></h2>
            <p><?= $showForm ? 'Fields marked with * are required' : count($projects) . ' project' . (count($projects) === 1 ? '' : 's') . ' published' ?></p>
        </div>
        <?php if ($showForm): ?>
            <a href="projects.php" class="btn btn-ghost btn-sm"><i class="fa-solid fa-list"></i> View all</a>
        <?php else: ?>
            <a href="projects.php?action=new" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add project</a>
        <?php endif; ?>
    </div>

    <?php if ($showForm): ?>
        <div class="panel-body">
            <form method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">

                <div class="form-grid">
                    <div class="field">
                        <label for="title">Project title *</label>
                        <input type="text" id="title" name="title" value="<?= e($row['title']) ?>" data-slug-source required maxlength="150">
                        <?php if (!empty($errors['title'])): ?><span class="error"><?= e($errors['title']) ?></span><?php endif; ?>
                    </div>
                    <div class="field">
                        <label for="slug">Slug</label>
                        <input type="text" id="slug" name="slug" value="<?= e($row['slug']) ?>" data-slug-target maxlength="160">
                        <small>Auto-generated from the title.</small>
                    </div>

                    <div class="field full">
                        <label for="description">Short description *</label>
                        <textarea id="description" name="description" rows="3" required><?= e($row['description']) ?></textarea>
                        <?php if (!empty($errors['description'])): ?><span class="error"><?= e($errors['description']) ?></span><?php endif; ?>
                    </div>

                    <div class="field full">
                        <label for="tech">Technologies *</label>
                        <input type="text" id="tech" name="tech" value="<?= e($row['tech']) ?>" placeholder="PHP, MySQL, HTML, CSS, JavaScript">
                        <small>Comma separated — these become the tags on the card.</small>
                        <?php if (!empty($errors['tech'])): ?><span class="error"><?= e($errors['tech']) ?></span><?php endif; ?>
                    </div>

                    <div class="field full">
                        <label for="features">Key features</label>
                        <textarea id="features" name="features" rows="5" placeholder="One feature per line"><?= e($row['features']) ?></textarea>
                    </div>

                    <div class="field">
                        <label for="live_url">Live URL</label>
                        <input type="url" id="live_url" name="live_url" value="<?= e($row['live_url']) ?>" placeholder="https://example.com">
                        <?php if (!empty($errors['live_url'])): ?><span class="error"><?= e($errors['live_url']) ?></span><?php endif; ?>
                    </div>
                    <div class="field">
                        <label for="github_url">GitHub URL</label>
                        <input type="url" id="github_url" name="github_url" value="<?= e($row['github_url']) ?>" placeholder="https://github.com/user/repo">
                        <?php if (!empty($errors['github_url'])): ?><span class="error"><?= e($errors['github_url']) ?></span><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="image">Image path</label>
                        <input type="text" id="image" name="image" value="<?= e($row['image']) ?>" placeholder="assets/images/projects/my-project.svg">
                    </div>
                    <div class="field">
                        <label for="image_file">Or upload image</label>
                        <input type="file" id="image_file" name="image_file" accept="image/jpeg,image/png,image/webp">
                        <small>JPG, PNG or WEBP · max 2 MB.</small>
                        <?php if (!empty($errors['image_file'])): ?><span class="error"><?= e($errors['image_file']) ?></span><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="sort_order">Sort order</label>
                        <input type="number" id="sort_order" name="sort_order" value="<?= (int) $row['sort_order'] ?>">
                        <small>Lower numbers appear first.</small>
                    </div>
                    <div class="field">
                        <label>Visibility</label>
                        <label style="display:flex; align-items:center; gap:9px; text-transform:none; letter-spacing:0; font-size:.86rem; color:#C9C9D8; padding-top:9px">
                            <input type="checkbox" name="featured" value="1" style="width:auto" <?= (int) $row['featured'] === 1 ? 'checked' : '' ?>>
                            Show this project on the site
                        </label>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save project</button>
                    <a href="projects.php" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    <?php elseif (!$projects): ?>
        <div class="empty">
            <i class="fa-solid fa-diagram-project"></i>
            No projects yet. <a href="projects.php?action=new" style="color:#C4B5FD">Add your first one</a>.
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Technologies</th>
                        <th>Links</th>
                        <th>Order</th>
                        <th class="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $p): ?>
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:12px">
                                    <?php if (!empty($p['image'])): ?>
                                        <img src="../<?= e($p['image']) ?>" alt="" class="thumb">
                                    <?php endif; ?>
                                    <div>
                                        <strong><?= e($p['title']) ?></strong>
                                        <div class="muted" style="font-size:.76rem"><?= e(mb_substr($p['description'], 0, 58)) ?>…</div>
                                    </div>
                                </div>
                            </td>
                            <td style="max-width:220px">
                                <?php foreach (array_slice(split_list((string) $p['tech']), 0, 3) as $t): ?>
                                    <span class="tag"><?= e($t) ?></span>
                                <?php endforeach; ?>
                            </td>
                            <td>
                                <?php if (!empty($p['live_url'])): ?><a href="<?= e($p['live_url']) ?>" target="_blank" rel="noopener" class="tag" style="color:#67E8F9">Live</a><?php endif; ?>
                                <?php if (!empty($p['github_url'])): ?><a href="<?= e($p['github_url']) ?>" target="_blank" rel="noopener" class="tag">Repo</a><?php endif; ?>
                                <?php if (empty($p['live_url']) && empty($p['github_url'])): ?><span class="muted">—</span><?php endif; ?>
                            </td>
                            <td class="muted"><?= (int) $p['sort_order'] ?></td>
                            <td class="actions">
                                <a href="projects.php?edit=<?= (int) $p['id'] ?>" class="btn btn-icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form method="post" style="display:inline" data-confirm="Delete &quot;<?= e($p['title']) ?>&quot;?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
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
