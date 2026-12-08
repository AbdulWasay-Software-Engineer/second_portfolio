<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$content = get_content();
$p      = $content['profile'];
$skills = $content['skills'];
$exp    = $content['experience'];
$edu    = $content['education'];
$prj    = $content['projects'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CV — <?= e($p['full_name']) ?></title>
<style>
  :root{ --ink:#111827; --muted:#5B6472; --accent:#5B21B6; --line:#E5E7EB; }
  *{ box-sizing:border-box; margin:0; padding:0; }
  body{
    background:#EEF1F6; color:var(--ink); padding:34px 16px;
    font-family:'Inter',-apple-system,'Segoe UI',Arial,sans-serif; line-height:1.55;
  }
  .sheet{
    width:100%; max-width:820px; margin:0 auto; background:#fff; padding:46px 48px;
    box-shadow:0 24px 60px -30px rgba(17,24,39,.4); border-radius:6px;
  }
  header{ display:flex; justify-content:space-between; gap:28px; border-bottom:2px solid var(--accent); padding-bottom:20px; }
  h1{ font-size:30px; letter-spacing:-.02em; line-height:1.1; }
  .role{ color:var(--accent); font-weight:600; font-size:14px; margin-top:4px; }
  .contact{ font-size:12.5px; color:var(--muted); text-align:right; line-height:1.9; }
  .contact a{ color:var(--muted); text-decoration:none; }
  section{ margin-top:26px; }
  h2{
    font-size:12px; letter-spacing:.18em; text-transform:uppercase; color:var(--accent);
    margin-bottom:12px; padding-bottom:6px; border-bottom:1px solid var(--line);
  }
  p{ font-size:13px; color:#374151; }
  .item{ margin-bottom:14px; }
  .item-head{ display:flex; justify-content:space-between; gap:16px; align-items:baseline; }
  .item-head strong{ font-size:13.5px; }
  .item-head span{ font-size:12px; color:var(--muted); white-space:nowrap; }
  .sub{ font-size:12.5px; color:var(--muted); margin-bottom:4px; }
  .tags{ display:flex; flex-wrap:wrap; gap:6px; margin-top:6px; }
  .tag{ font-size:11px; padding:3px 8px; border-radius:4px; background:#F3F0FF; color:#4C1D95; }
  .skill-row{ display:grid; grid-template-columns:170px 1fr; gap:10px; font-size:12.5px; padding:6px 0; border-bottom:1px dashed var(--line); }
  .skill-row b{ font-weight:600; }
  .skill-row span{ color:#374151; }
  .actions{ max-width:820px; margin:0 auto 16px; display:flex; gap:10px; justify-content:flex-end; }
  .btn{
    padding:11px 20px; border-radius:100px; border:none; cursor:pointer; font:inherit;
    font-size:13px; font-weight:500; background:#5B21B6; color:#fff; text-decoration:none;
  }
  .btn.ghost{ background:#fff; color:#374151; border:1px solid #D1D5DB; }
  @media print{
    body{ background:#fff; padding:0; }
    .sheet{ box-shadow:none; border-radius:0; padding:26px 30px; max-width:none; }
    .actions{ display:none; }
    section{ margin-top:18px; }
  }
</style>
</head>
<body>

<div class="actions">
  <a href="index.php" class="btn ghost">Back to portfolio</a>
  <button class="btn" onclick="window.print()">Download / Print PDF</button>
</div>

<div class="sheet">
  <header>
    <div>
      <h1><?= e($p['full_name']) ?></h1>
      <div class="role"><?= e($p['title']) ?></div>
    </div>
    <div class="contact">
      <div><?= e($p['location']) ?></div>
      <div><a href="mailto:<?= e($p['email']) ?>"><?= e($p['email']) ?></a></div>
      <div><a href="<?= e($p['github']) ?>"><?= e($p['github_user']) ?></a></div>
      <div><a href="<?= e($p['linkedin']) ?>"><?= e($p['linkedin_user']) ?></a></div>
    </div>
  </header>

  <section>
    <h2>Profile</h2>
    <p><?= e($p['about_intro']) ?></p>
  </section>

  <section>
    <h2>Education</h2>
    <?php foreach ($edu as $ed): ?>
      <div class="item">
        <div class="item-head">
          <strong><?= e($ed['degree']) ?></strong>
          <span><?= e($ed['semester']) ?></span>
        </div>
        <div class="sub"><?= e($ed['institute']) ?></div>
        <?php if (!empty($ed['description'])): ?><p><?= e($ed['description']) ?></p><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </section>

  <section>
    <h2>Experience</h2>
    <?php foreach ($exp as $x): ?>
      <div class="item">
        <div class="item-head">
          <strong><?= e($x['position']) ?></strong>
          <span><?= e($x['program']) ?></span>
        </div>
        <div class="sub"><?= e($x['organization']) ?></div>
        <?php if (!empty($x['description'])): ?><p><?= e($x['description']) ?></p><?php endif; ?>
        <?php if (!empty($x['technologies'])): ?>
          <div class="tags">
            <?php foreach (split_list((string) $x['technologies']) as $t): ?>
              <span class="tag"><?= e($t) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </section>

  <section>
    <h2>Technical Skills</h2>
    <?php foreach ($skills as $s): ?>
      <div class="skill-row">
        <b><?= e($s['category']) ?></b>
        <span><?= e($s['items']) ?></span>
      </div>
    <?php endforeach; ?>
  </section>

  <section>
    <h2>Projects</h2>
    <?php foreach ($prj as $pr): ?>
      <div class="item">
        <div class="item-head">
          <strong><?= e($pr['title']) ?></strong>
          <span><?= e($pr['tech']) ?></span>
        </div>
        <p><?= e($pr['description']) ?></p>
        <?php if (!empty($pr['live_url'])): ?>
          <div class="sub" style="margin-top:3px"><?= e($pr['live_url']) ?></div>
        <?php elseif (!empty($pr['github_url'])): ?>
          <div class="sub" style="margin-top:3px"><?= e($pr['github_url']) ?></div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </section>
</div>

</body>
</html>
