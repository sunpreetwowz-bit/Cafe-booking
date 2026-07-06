// Mobile sidebar toggle
(function () {
    var sidebar = document.getElementById('admin-sidebar');
    var overlay = document.getElementById('admin-overlay');
    var toggle = document.getElementById('admin-menu-toggle');

    if (!sidebar || !toggle) return;

    function openMenu() {
        sidebar.classList.add('is-open');
        if (overlay) overlay.classList.add('is-visible');
        document.body.classList.add('admin-menu-open');
    }

    function closeMenu() {
        sidebar.classList.remove('is-open');
        if (overlay) overlay.classList.remove('is-visible');
        document.body.classList.remove('admin-menu-open');
    }

    toggle.addEventListener('click', function () {
        if (sidebar.classList.contains('is-open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    if (overlay) {
        overlay.addEventListener('click', closeMenu);
    }

    sidebar.querySelectorAll('.admin-nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth < 900) closeMenu();
        });
    });
})();
