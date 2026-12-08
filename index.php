<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$content = get_content();
$profile = $content['profile'];
$config  = require __DIR__ . '/config/config.php';

/* ------------------------------------------------------------------
 |  Contact form processing
 * ------------------------------------------------------------------ */
$errors = [];
$old    = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if (is_post() && ($_POST['form'] ?? '') === 'contact') {

    $old = [
        'name'    => clean($_POST['name'] ?? ''),
        'email'   => clean($_POST['email'] ?? ''),
        'subject' => clean($_POST['subject'] ?? ''),
        'message' => clean($_POST['message'] ?? ''),
    ];

    $honeypot = clean($_POST['website'] ?? '');
    $started  = (int) ($_POST['started_at'] ?? 0);
    $elapsed  = time() - $started;

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors['form'] = 'Your session expired. Please try again.';
    } elseif ($honeypot !== '') {
        $errors['form'] = 'Submission blocked.';
    } elseif ($elapsed < (int) $config['contact']['min_seconds']) {
        $errors['form'] = 'That was a little too fast — please take a moment and resubmit.';
    } elseif (count($_SESSION['contact_hits'] ?? []) >= (int) $config['contact']['max_per_hour']) {
        $errors['form'] = 'Too many messages from this session. Please try again later.';
    } else {
        if ($old['name'] === '' || mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 80) {
            $errors['name'] = 'Please enter your name (2–80 characters).';
        }
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if ($old['subject'] === '' || mb_strlen($old['subject']) < 3 || mb_strlen($old['subject']) > 120) {
            $errors['subject'] = 'Please add a subject (3–120 characters).';
        }
        if (mb_strlen($old['message']) < 10) {
            $errors['message'] = 'Please write at least 10 characters.';
        } elseif (mb_strlen($old['message']) > (int) $config['contact']['max_message']) {
            $errors['message'] = 'Message is too long.';
        }

        if (!$errors) {
            $pdo = db();
            if (!$pdo) {
                $errors['form'] = 'Message could not be saved right now (database offline). Please email me directly.';
            } else {
                try {
                    $stmt = $pdo->prepare(
                        'INSERT INTO messages (name, email, subject, message, ip_address, user_agent, is_read, created_at)
                         VALUES (:name, :email, :subject, :message, :ip, :ua, 0, NOW())'
                    );
                    $stmt->execute([
                        ':name'    => $old['name'],
                        ':email'   => $old['email'],
                        ':subject' => $old['subject'],
                        ':message' => $old['message'],
                        ':ip'      => client_ip(),
                        ':ua'      => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
                    ]);

                    $_SESSION['contact_hits'][] = time();
                    unset($_SESSION['csrf_token']);

                    flash('success', 'Thanks ' . $old['name'] . '! Your message has been sent — I will reply within 24 hours.');
                    redirect('index.php#contact');
                } catch (Throwable $e) {
                    $errors['form'] = 'Something went wrong while saving your message. Please try again.';
                }
            }
        }
    }
}

$photoOk = profile_photo_exists((string) $profile['photo']);
$roles   = array_values((array) $profile['roles']);
$flashBag = take_flashes();
?>
<?php require __DIR__ . '/includes/header.php'; ?>

<!-- ============================== HERO ============================== -->
<section class="hero" id="home">
    <div class="hero-bg" aria-hidden="true">
        <span class="blob blob-a"></span>
        <span class="blob blob-b"></span>
        <span class="blob blob-c"></span>
        <span class="hero-grid"></span>
    </div>

    <div class="container hero-inner">
        <div class="hero-copy">
            <div class="hero-badge reveal">
                <span class="pulse"></span>
                <?= e($profile['availability']) ?>
            </div>

            <p class="hero-label reveal" style="--d:60ms"><?= e($profile['label']) ?></p>

            <h1 class="hero-name reveal" style="--d:120ms">
                Abdul <span class="grad-text">Wasay</span>
            </h1>

            <div class="hero-role reveal" style="--d:180ms">
                <span class="role-bar"></span>
                <span class="typed" id="typed" data-roles="<?= e(json_encode($roles)) ?>"></span>
                <span class="caret"></span>
            </div>

            <p class="hero-intro reveal" style="--d:240ms"><?= e($profile['intro']) ?></p>

            <div class="hero-actions reveal" style="--d:300ms">
                <a href="#projects" class="btn btn-primary magnet">
                    View My Work
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="cv.php" target="_blank" rel="noopener" class="btn btn-ghost magnet">
                    <i class="fa-solid fa-download"></i>
                    Download CV
                </a>
                <a href="#contact" class="btn btn-text magnet">Contact Me</a>
            </div>

            <div class="hero-socials reveal" style="--d:360ms">
                <a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                <a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="mailto:<?= e($profile['email']) ?>" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
                <span class="social-line"></span>
                <span class="social-note"><?= e($profile['location']) ?></span>
            </div>
        </div>

        <div class="hero-visual reveal" style="--d:200ms">
            <div class="photo-stage">
                <span class="photo-ring" aria-hidden="true"></span>
                <span class="photo-glow" aria-hidden="true"></span>

                <div class="photo-card">
                    <?php if ($photoOk): ?>
                        <img src="<?= e($profile['photo']) ?>" alt="Portrait of <?= e($profile['full_name']) ?>" width="520" height="520" />
                    <?php else: ?>
                        <div class="photo-fallback">
                            <span class="initials">AW</span>
                            <span class="hint">Add your photo at<br><code>assets/images/profile.png</code></span>
                        </div>
                    <?php endif; ?>
                    <span class="photo-shine" aria-hidden="true"></span>
                </div>

                <div class="float-chip chip-1"><i class="fa-brands fa-php"></i><span>PHP</span></div>
                <div class="float-chip chip-2"><i class="fa-solid fa-database"></i><span>MySQL</span></div>
                <div class="float-chip chip-3"><i class="fa-brands fa-node-js"></i><span>Node.js</span></div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="hero-strip reveal" style="--d:420ms">
            <div class="strip-item">
                <i class="fa-solid fa-graduation-cap"></i>
                <div><strong><?= e($profile['education']) ?></strong><span><?= e($profile['institute']) ?></span></div>
            </div>
            <div class="strip-item">
                <i class="fa-solid fa-layer-group"></i>
                <div><strong><?= e($profile['semester']) ?></strong><span>Currently enrolled</span></div>
            </div>
            <div class="strip-item">
                <i class="fa-solid fa-location-dot"></i>
                <div><strong><?= e($profile['location']) ?></strong><span>Available remotely</span></div>
            </div>
            <div class="strip-item">
                <i class="fa-solid fa-code"></i>
                <div><strong>Full Stack</strong><span><?= e($profile['specialization']) ?></span></div>
            </div>
        </div>
    </div>

    <a href="#about" class="scroll-cue" aria-label="Scroll to about">
        <span>Scroll</span><span class="cue-line"></span>
    </a>
</section>

<!-- ============================== ABOUT ============================== -->
<section class="section" id="about">
    <div class="container">
        <div class="sec-head reveal">
            <span class="eyebrow">Get to Know Me</span>
            <h2>About <span class="grad-text">Me</span></h2>
        </div>

        <div class="about-grid">
            <div class="about-copy reveal">
                <?php foreach (preg_split('/\n{2,}/', (string) $profile['summary']) as $para): ?>
                    <p><?= e(trim($para)) ?></p>
                <?php endforeach; ?>

                <div class="about-cta">
                    <a href="#contact" class="btn btn-primary magnet">Let's talk <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener" class="btn btn-ghost magnet">
                        <i class="fa-brands fa-github"></i> GitHub
                    </a>
                </div>
            </div>

            <aside class="glass-card info-card reveal" style="--d:100ms" data-spotlight>
                <h3 class="card-title"><span class="dot"></span> Quick Facts</h3>
                <ul class="fact-list">
                    <li><span>Name</span><strong><?= e($profile['full_name']) ?></strong></li>
                    <li><span>Education</span><strong><?= e($profile['education']) ?></strong></li>
                    <li><span>Institute</span><strong><?= e($profile['institute']) ?></strong></li>
                    <li><span>Semester</span><strong><?= e($profile['semester']) ?></strong></li>
                    <li><span>Location</span><strong><?= e($profile['location']) ?></strong></li>
                    <li><span>Specialization</span><strong><?= e($profile['specialization']) ?></strong></li>
                    <li><span>Email</span><strong class="truncate"><a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a></strong></li>
                </ul>
            </aside>
        </div>
    </div>
</section>

<!-- ============================== SKILLS ============================== -->
<section class="section section-alt" id="skills">
    <div class="container">
        <div class="sec-head reveal">
            <span class="eyebrow">What I Work With</span>
            <h2>Technical <span class="grad-text">Skills</span></h2>
            <p>A working toolkit built through coursework and hands-on projects — grouped by discipline rather than arbitrary percentages.</p>
        </div>

        <div class="skill-grid">
            <?php foreach ($content['skills'] as $i => $skill): ?>
                <article class="glass-card skill-card reveal" style="--d:<?= $i * 70 ?>ms" data-spotlight>
                    <div class="skill-icon"><i class="<?= e($skill['icon']) ?>"></i></div>
                    <h3><?= e($skill['category']) ?></h3>
                    <div class="tag-row">
                        <?php foreach (split_list((string) $skill['items']) as $item): ?>
                            <span class="tag"><?= e($item) ?></span>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== SERVICES ============================== -->
<section class="section" id="services">
    <div class="container">
        <div class="sec-head reveal">
            <span class="eyebrow">How I Can Help</span>
            <h2>What I <span class="grad-text">Do</span></h2>
            <p>From a single page to a complete database-driven application — end to end.</p>
        </div>

        <div class="service-grid">
            <?php foreach ($content['services'] as $i => $service): ?>
                <article class="glass-card service-card reveal" style="--d:<?= $i * 60 ?>ms" data-spotlight>
                    <div class="service-icon"><i class="<?= e($service['icon']) ?>"></i></div>
                    <h3><?= e($service['title']) ?></h3>
                    <p><?= e($service['description']) ?></p>
                    <span class="service-num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== PROJECTS ============================== -->
<section class="section section-alt" id="projects">
    <div class="container">
        <div class="sec-head reveal">
            <span class="eyebrow">Selected Work</span>
            <h2>Featured <span class="grad-text">Projects</span></h2>
            <p>Academic and practical builds — each one shipped, tested, and used.</p>
        </div>

        <div class="project-grid">
            <?php foreach ($content['projects'] as $i => $project): ?>
                <?php
                    $techList  = split_list((string) $project['tech']);
                    $featureList = array_values(array_filter(array_map('trim', explode("\n", (string) $project['features']))));
                ?>
                <article class="glass-card project-card reveal <?= $i === 0 ? 'project-wide' : '' ?>" style="--d:<?= $i * 80 ?>ms">
                    <div class="project-media">
                        <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?> preview" loading="lazy" />
                        <span class="project-overlay"></span>
                        <span class="project-badge"><?= e($techList[0] ?? 'Project') ?></span>
                    </div>

                    <div class="project-body">
                        <h3><?= e($project['title']) ?></h3>
                        <p><?= e($project['description']) ?></p>

                        <div class="tag-row">
                            <?php foreach ($techList as $tech): ?>
                                <span class="tag tag-sm"><?= e($tech) ?></span>
                            <?php endforeach; ?>
                        </div>

                        <details class="project-details">
                            <summary>Key features <i class="fa-solid fa-chevron-down"></i></summary>
                            <ul>
                                <?php foreach ($featureList as $feature): ?>
                                    <li><i class="fa-solid fa-check"></i><?= e($feature) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </details>

                        <div class="project-actions">
                            <?php if (!empty($project['live_url'])): ?>
                                <a href="<?= e($project['live_url']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-primary">
                                    View Project <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($project['github_url'])): ?>
                                <a href="<?= e($project['github_url']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-ghost">
                                    <i class="fa-brands fa-github"></i> GitHub
                                </a>
                            <?php endif; ?>
                            <?php if (empty($project['live_url']) && empty($project['github_url'])): ?>
                                <span class="btn btn-sm btn-disabled"><i class="fa-solid fa-lock"></i> Private build</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== EXPERIENCE ============================== -->
<section class="section" id="experience">
    <div class="container">
        <div class="sec-head reveal">
            <span class="eyebrow">Where I've Worked</span>
            <h2>Practical <span class="grad-text">Experience</span></h2>
        </div>

        <div class="timeline">
            <?php foreach ($content['experience'] as $i => $exp): ?>
                <article class="timeline-item reveal" style="--d:<?= $i * 90 ?>ms">
                    <span class="timeline-dot"></span>
                    <div class="glass-card timeline-card">
                        <div class="timeline-top">
                            <div>
                                <h3><?= e($exp['position']) ?></h3>
                                <p class="timeline-org"><?= e($exp['organization']) ?> <span>·</span> <?= e($exp['program']) ?></p>
                            </div>
                            <span class="chip">Internship</span>
                        </div>
                        <p class="timeline-desc"><?= e($exp['description']) ?></p>
                        <div class="tag-row">
                            <?php foreach (split_list((string) $exp['technologies']) as $tech): ?>
                                <span class="tag tag-sm"><?= e($tech) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== EDUCATION ============================== -->
<section class="section section-alt" id="education">
    <div class="container">
        <div class="sec-head reveal">
            <span class="eyebrow">Academic Background</span>
            <h2>My <span class="grad-text">Education</span></h2>
        </div>

        <div class="timeline">
            <?php foreach ($content['education'] as $i => $edu): ?>
                <article class="timeline-item reveal" style="--d:<?= $i * 90 ?>ms">
                    <span class="timeline-dot"></span>
                    <div class="glass-card timeline-card">
                        <div class="timeline-top">
                            <div>
                                <h3><?= e($edu['degree']) ?></h3>
                                <p class="timeline-org"><?= e($edu['institute']) ?> <span>·</span> <?= e($edu['semester']) ?></p>
                            </div>
                            <span class="chip chip-live"><span class="pulse"></span> Ongoing</span>
                        </div>
                        <p class="timeline-desc"><?= e($edu['description']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== CONTACT ============================== -->
<section class="section contact" id="contact">
    <div class="contact-bg" aria-hidden="true"></div>
    <div class="container">
        <div class="sec-head center reveal">
            <span class="eyebrow">Contact</span>
            <h2>Let's Work <span class="grad-text">Together</span></h2>
            <p>Have a project idea or want to discuss a development opportunity? Feel free to contact me.</p>
        </div>

        <div class="contact-grid">
            <div class="contact-info reveal">
                <a class="glass-card contact-tile" href="mailto:<?= e($profile['email']) ?>" data-spotlight>
                    <span class="tile-icon"><i class="fa-solid fa-envelope"></i></span>
                    <div><span>Email</span><strong><?= e($profile['email']) ?></strong></div>
                    <i class="fa-solid fa-arrow-up-right-from-square tile-arrow"></i>
                </a>

                <a class="glass-card contact-tile" href="<?= e($profile['github']) ?>" target="_blank" rel="noopener" data-spotlight>
                    <span class="tile-icon"><i class="fa-brands fa-github"></i></span>
                    <div><span>GitHub</span><strong><?= e($profile['github_user']) ?></strong></div>
                    <i class="fa-solid fa-arrow-up-right-from-square tile-arrow"></i>
                </a>

                <a class="glass-card contact-tile" href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener" data-spotlight>
                    <span class="tile-icon"><i class="fa-brands fa-linkedin-in"></i></span>
                    <div><span>LinkedIn</span><strong><?= e($profile['linkedin_user']) ?></strong></div>
                    <i class="fa-solid fa-arrow-up-right-from-square tile-arrow"></i>
                </a>

                <div class="glass-card contact-tile static" data-spotlight>
                    <span class="tile-icon"><i class="fa-solid fa-location-dot"></i></span>
                    <div><span>Location</span><strong><?= e($profile['location']) ?></strong></div>
                </div>

                <div class="contact-note">
                    <i class="fa-solid fa-clock"></i>
                    Usually replies within 24 hours.
                </div>
            </div>

            <div class="glass-card form-card reveal" style="--d:100ms">
                <?php if ($flashBag): ?>
                    <?php foreach ($flashBag as $f): ?>
                        <div class="alert alert-<?= e($f['type']) ?>">
                            <i class="fa-solid fa-circle-check"></i>
                            <span><?= e($f['message']) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($errors['form'])): ?>
                    <div class="alert alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?= e($errors['form']) ?></span>
                    </div>
                <?php endif; ?>

                <form method="post" action="index.php#contact" class="contact-form" id="contactForm" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="form" value="contact">
                    <input type="hidden" name="started_at" value="<?= time() ?>">
                    <div class="hp-field" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-row">
                        <div class="field">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" placeholder="Your full name" required minlength="2" maxlength="80">
                            <?php if (!empty($errors['name'])): ?><small class="error"><?= e($errors['name']) ?></small><?php endif; ?>
                        </div>
                        <div class="field">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" placeholder="you@example.com" required maxlength="120">
                            <?php if (!empty($errors['email'])): ?><small class="error"><?= e($errors['email']) ?></small><?php endif; ?>
                        </div>
                    </div>

                    <div class="field">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" value="<?= e($old['subject']) ?>" placeholder="What is this about?" required minlength="3" maxlength="120">
                        <?php if (!empty($errors['subject'])): ?><small class="error"><?= e($errors['subject']) ?></small><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" placeholder="Tell me about your project or opportunity..." required minlength="10" maxlength="<?= (int) $config['contact']['max_message'] ?>"><?= e($old['message']) ?></textarea>
                        <div class="field-foot">
                            <?php if (!empty($errors['message'])): ?><small class="error"><?= e($errors['message']) ?></small><?php else: ?><small>Minimum 10 characters.</small><?php endif; ?>
                            <small class="counter"><span id="charCount">0</span>/<?= (int) $config['contact']['max_message'] ?></small>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block magnet">
                        Send Message <i class="fa-solid fa-paper-plane"></i>
                    </button>
                    <p class="form-note"><i class="fa-solid fa-shield-halved"></i> Your details are stored securely and never shared.</p>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
