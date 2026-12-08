<?php /** Shared site footer. */ ?>
</main>

<footer class="footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <a href="#home" class="logo">AW<span>.</span></a>
            <p>Full Stack Web Developer building modern, database-driven web applications from Karachi, Pakistan.</p>
            <div class="footer-socials">
                <a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                <a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="mailto:<?= e($profile['email']) ?>" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h4>Navigate</h4>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#services">Services</a>
            <a href="#projects">Projects</a>
        </div>

        <div class="footer-col">
            <h4>More</h4>
            <a href="#experience">Experience</a>
            <a href="#education">Education</a>
            <a href="cv.php" target="_blank" rel="noopener">Download CV</a>
            <a href="admin/" rel="nofollow">Admin</a>
        </div>

        <div class="footer-col">
            <h4>Contact</h4>
            <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a>
            <span><?= e($profile['location']) ?></span>
            <span class="footer-avail"><span class="pulse"></span> <?= e($profile['availability']) ?></span>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> <?= e($profile['full_name']) ?>. All rights reserved.</p>
        <p>Built with PHP &amp; MySQL.</p>
    </div>
</footer>

<a href="#home" class="to-top" id="toTop" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></a>

<script src="assets/js/main.js"></script>
</body>
</html>
