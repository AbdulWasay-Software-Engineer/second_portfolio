        </main>

        <footer class="admin-foot">
            <span>&copy; <?= date('Y') ?> Abdul Wasay — Admin Panel</span>
            <span>PHP <?= e(PHP_VERSION) ?> · MySQL</span>
        </footer>
    </div>
</div>

<script>
(function () {
    var btn = document.getElementById('menuBtn');
    var sidebar = document.getElementById('sidebar');
    if (btn && sidebar) {
        btn.addEventListener('click', function () { sidebar.classList.toggle('open'); });
    }

    // confirm destructive actions
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('submit', function (e) {
            if (!window.confirm(el.getAttribute('data-confirm'))) e.preventDefault();
        });
    });

    // auto-slug
    var titleInput = document.querySelector('[data-slug-source]');
    var slugInput = document.querySelector('[data-slug-target]');
    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function () {
            if (slugInput.dataset.touched === '1') return;
            slugInput.value = titleInput.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        });
        slugInput.addEventListener('input', function () { slugInput.dataset.touched = '1'; });
    }
})();
</script>
</body>
</html>
