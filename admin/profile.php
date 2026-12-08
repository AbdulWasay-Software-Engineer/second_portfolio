<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
$admin = require_admin();

$pdo    = db();
$errors = [];
$pwErrors = [];

$fields = [
    'full_name', 'title', 'label', 'intro', 'summary', 'about_intro',
    'email', 'github', 'github_user', 'linkedin', 'linkedin_user',
    'location', 'education', 'institute', 'semester', 'specialization',
    'availability', 'photo',
];

$profile = array_fill_keys($fields, '');
$profile['roles'] = '';

if ($pdo) {
    try {
        $row = $pdo->query('SELECT * FROM profile WHERE id = 1')->fetch();
        if ($row) {
            foreach ($fields as $f) {
                $profile[$f] = (string) ($row[$f] ?? '');
            }
            $roles = json_decode((string) ($row['roles'] ?? '[]'), true);
            $profile['roles'] = is_array($roles) ? implode(', ', $roles) : '';
        }
    } catch (Throwable $e) {
        flash('error', 'Could not load the profile.');
    }
}

/* ---------------- Update profile ---------------- */
if (is_post() && ($_POST['action'] ?? '') === 'profile' && $pdo) {
    require_admin_post();

    foreach ($fields as $f) {
        $profile[$f] = clean($_POST[$f] ?? '');
    }
    $profile['roles'] = clean($_POST['roles'] ?? '');

    if ($profile['full_name'] === '') {
        $errors['full_name'] = 'Name is required.';
    }
    if (!filter_var($profile['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    foreach (['github', 'linkedin'] as $urlKey) {
        if ($profile[$urlKey] !== '' && !filter_var($profile[$urlKey], FILTER_VALIDATE_URL)) {
            $errors[$urlKey] = 'Enter a valid URL.';
        }
    }
    if ($profile['roles'] === '') {
        $errors['roles'] = 'Add at least one role for the hero animation.';
    }

    try {
        $uploaded = handle_image_upload('photo_file', 'profile');
        if ($uploaded !== null) {
            $profile['photo'] = $uploaded;
        }
    } catch (RuntimeException $e) {
        $errors['photo_file'] = $e->getMessage();
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE profile SET full_name = :full_name, title = :title, label = :label, intro = :intro,
                 summary = :summary, about_intro = :about_intro, email = :email, github = :github,
                 github_user = :github_user, linkedin = :linkedin, linkedin_user = :linkedin_user,
                 location = :location, education = :education, institute = :institute, semester = :semester,
                 specialization = :specialization, availability = :availability, photo = :photo, roles = :roles
                 WHERE id = 1'
            );
            $stmt->execute([
                ':full_name'      => $profile['full_name'],
                ':title'          => $profile['title'],
                ':label'          => $profile['label'],
                ':intro'          => $profile['intro'],
                ':summary'        => $profile['summary'],
                ':about_intro'    => $profile['about_intro'],
                ':email'          => $profile['email'],
                ':github'         => $profile['github'],
                ':github_user'    => $profile['github_user'],
                ':linkedin'       => $profile['linkedin'],
                ':linkedin_user'  => $profile['linkedin_user'],
                ':location'       => $profile['location'],
                ':education'      => $profile['education'],
                ':institute'      => $profile['institute'],
                ':semester'       => $profile['semester'],
                ':specialization' => $profile['specialization'],
                ':availability'   => $profile['availability'],
                ':photo'          => $profile['photo'],
                ':roles'          => json_encode(split_list($profile['roles']), JSON_UNESCAPED_UNICODE),
            ]);
            flash('success', 'Profile updated.');
            redirect('profile.php');
        } catch (Throwable $e) {
            $errors['form'] = 'Database error. Please try again.';
        }
    }
}

/* ---------------- Change password ---------------- */
if (is_post() && ($_POST['action'] ?? '') === 'password' && $pdo) {
    require_admin_post();

    $current = (string) ($_POST['current_password'] ?? '');
    $new     = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ? LIMIT 1');
    $stmt->execute([(int) $admin['id']]);
    $hash = (string) $stmt->fetchColumn();

    if (!password_verify($current, $hash)) {
        $pwErrors['current_password'] = 'Current password is incorrect.';
    }
    if (strlen($new) < 8) {
        $pwErrors['new_password'] = 'Use at least 8 characters.';
    }
    if ($new !== $confirm) {
        $pwErrors['confirm_password'] = 'Passwords do not match.';
    }

    if (!$pwErrors) {
        $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), (int) $admin['id']]);
        flash('success', 'Password changed successfully.');
        redirect('profile.php');
    }
}

$pageTitle    = 'Profile';
$pageSubtitle = 'Hero text, contact details and photo';
$activePage   = 'profile.php';

require __DIR__ . '/includes/header.php';
?>

<?php if (!empty($errors['form'])): ?>
    <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i><span><?= e($errors['form']) ?></span></div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <div><h2>Portfolio profile</h2><p>Everything shown in the hero and about sections</p></div>
        <a href="../index.php" target="_blank" rel="noopener" class="btn btn-ghost btn-sm"><i class="fa-solid fa-eye"></i> Preview</a>
    </div>
    <div class="panel-body">
        <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="profile">

            <div class="form-grid">
                <div class="field">
                    <label for="full_name">Full name *</label>
                    <input type="text" id="full_name" name="full_name" value="<?= e($profile['full_name']) ?>" required maxlength="100">
                    <?php if (!empty($errors['full_name'])): ?><span class="error"><?= e($errors['full_name']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="title">Professional title</label>
                    <input type="text" id="title" name="title" value="<?= e($profile['title']) ?>" maxlength="120">
                </div>

                <div class="field">
                    <label for="label">Hero label</label>
                    <input type="text" id="label" name="label" value="<?= e($profile['label']) ?>" maxlength="60">
                    <small>Small text above your name.</small>
                </div>
                <div class="field">
                    <label for="roles">Animated roles *</label>
                    <input type="text" id="roles" name="roles" value="<?= e($profile['roles']) ?>" placeholder="PHP Developer, MySQL Developer, Backend Developer">
                    <small>Comma separated — these type out in the hero.</small>
                    <?php if (!empty($errors['roles'])): ?><span class="error"><?= e($errors['roles']) ?></span><?php endif; ?>
                </div>

                <div class="field full">
                    <label for="intro">Hero introduction</label>
                    <textarea id="intro" name="intro" rows="2"><?= e($profile['intro']) ?></textarea>
                </div>

                <div class="field full">
                    <label for="summary">About me (blank line between paragraphs)</label>
                    <textarea id="summary" name="summary" rows="7"><?= e($profile['summary']) ?></textarea>
                </div>

                <div class="field">
                    <label for="availability">Availability label</label>
                    <input type="text" id="availability" name="availability" value="<?= e($profile['availability']) ?>" maxlength="160">
                </div>
                <div class="field">
                    <label for="specialization">Specialization</label>
                    <input type="text" id="specialization" name="specialization" value="<?= e($profile['specialization']) ?>" maxlength="120">
                </div>

                <div class="field">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?= e($profile['email']) ?>" required maxlength="120">
                    <?php if (!empty($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" value="<?= e($profile['location']) ?>" maxlength="120">
                </div>

                <div class="field">
                    <label for="github">GitHub URL</label>
                    <input type="url" id="github" name="github" value="<?= e($profile['github']) ?>" maxlength="255">
                    <?php if (!empty($errors['github'])): ?><span class="error"><?= e($errors['github']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="github_user">GitHub username</label>
                    <input type="text" id="github_user" name="github_user" value="<?= e($profile['github_user']) ?>" maxlength="100">
                </div>

                <div class="field">
                    <label for="linkedin">LinkedIn URL</label>
                    <input type="url" id="linkedin" name="linkedin" value="<?= e($profile['linkedin']) ?>" maxlength="255">
                    <?php if (!empty($errors['linkedin'])): ?><span class="error"><?= e($errors['linkedin']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="linkedin_user">LinkedIn display name</label>
                    <input type="text" id="linkedin_user" name="linkedin_user" value="<?= e($profile['linkedin_user']) ?>" maxlength="100">
                </div>

                <div class="field">
                    <label for="education">Education</label>
                    <input type="text" id="education" name="education" value="<?= e($profile['education']) ?>" maxlength="120">
                </div>
                <div class="field">
                    <label for="institute">Institute</label>
                    <input type="text" id="institute" name="institute" value="<?= e($profile['institute']) ?>" maxlength="120">
                </div>
                <div class="field">
                    <label for="semester">Semester</label>
                    <input type="text" id="semester" name="semester" value="<?= e($profile['semester']) ?>" maxlength="60">
                </div>
                <div class="field">
                    <label for="photo">Photo path</label>
                    <input type="text" id="photo" name="photo" value="<?= e($profile['photo']) ?>" maxlength="255">
                </div>

                <div class="field">
                    <label for="photo_file">Upload new photo</label>
                    <input type="file" id="photo_file" name="photo_file" accept="image/jpeg,image/png,image/webp">
                    <small>Square image works best (800×800 or larger).</small>
                    <?php if (!empty($errors['photo_file'])): ?><span class="error"><?= e($errors['photo_file']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label>Current photo</label>
                    <div style="display:flex; align-items:center; gap:12px; padding-top:4px">
                        <?php if (!empty($profile['photo']) && is_file(__DIR__ . '/../' . $profile['photo'])): ?>
                            <img src="../<?= e($profile['photo']) ?>" alt="Current photo" style="width:64px; height:64px; border-radius:12px; object-fit:cover; border:1px solid rgba(255,255,255,.12)">
                        <?php else: ?>
                            <span class="muted" style="font-size:.82rem">No photo uploaded yet.</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save profile</button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><div><h2>Change password</h2><p>Use a strong, unique password</p></div></div>
    <div class="panel-body">
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="password">
            <div class="form-grid">
                <div class="field full">
                    <label for="current_password">Current password *</label>
                    <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
                    <?php if (!empty($pwErrors['current_password'])): ?><span class="error"><?= e($pwErrors['current_password']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="new_password">New password *</label>
                    <input type="password" id="new_password" name="new_password" required minlength="8" autocomplete="new-password">
                    <?php if (!empty($pwErrors['new_password'])): ?><span class="error"><?= e($pwErrors['new_password']) ?></span><?php endif; ?>
                </div>
                <div class="field">
                    <label for="confirm_password">Confirm new password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="8" autocomplete="new-password">
                    <?php if (!empty($pwErrors['confirm_password'])): ?><span class="error"><?= e($pwErrors['confirm_password']) ?></span><?php endif; ?>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-ghost"><i class="fa-solid fa-key"></i> Update password</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
