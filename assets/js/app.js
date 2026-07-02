document.addEventListener('DOMContentLoaded', function () {

    // ─── SIDEBAR TOGGLE ───
    const sidebar = document.querySelector('.sidebar');
    const sidebarOverlay = document.querySelector('.sidebar-overlay');
    const toggleBtn = document.querySelector('.toggle-sidebar');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
            if (window.innerWidth <= 991.98) {
                sidebar.classList.toggle('mobile-open');
                if (sidebarOverlay) sidebarOverlay.classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
            }
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function () {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('show');
        });
    }

    // ─── ACTIVE NAV LINK ───
    const currentPath = window.location.pathname.split('/').pop();
    document.querySelectorAll('.sidebar-nav .nav-item').forEach(function (link) {
        const href = link.getAttribute('href');
        if (href === currentPath) {
            link.classList.add('active');
        }
    });

    // ─── TOAST NOTIFICATION ───
    window.showToast = function (type, title, message) {
        var container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }

        var icons = { success: 'fa-check-circle', error: 'fa-times-circle' };
        var toast = document.createElement('div');
        toast.className = 'toast-notification ' + type;
        toast.innerHTML =
            '<div class="toast-icon"><i class="fas ' + (icons[type] || icons.success) + '"></i></div>' +
            '<div class="toast-content">' +
            '  <div class="toast-title">' + title + '</div>' +
            '  <div class="toast-message">' + message + '</div>' +
            '</div>' +
            '<button class="toast-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>';

        container.appendChild(toast);
        setTimeout(function () { toast.classList.add('show'); }, 10);

        setTimeout(function () {
            toast.classList.remove('show');
            setTimeout(function () { toast.remove(); }, 400);
        }, 5000);
    };

    // Auto-show PHP flash messages
    var flashMsg = document.querySelector('[data-flash]');
    if (flashMsg) {
        var type = flashMsg.getAttribute('data-flash-type') || 'success';
        showToast(type, flashMsg.getAttribute('data-flash-title') || 'Informasi', flashMsg.textContent);
        flashMsg.remove();
    }

    // ─── COUNTER ANIMATION ───
    function animateCounter(el) {
        var target = parseInt(el.getAttribute('data-target'));
        if (isNaN(target)) return;
        var duration = 1200;
        var startTime = null;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            var progress = Math.min((timestamp - startTime) / duration, 1);
            var current = Math.floor(progress * target);
            el.textContent = current.toLocaleString();
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = target.toLocaleString();
            }
        }
        requestAnimationFrame(step);
    }

    var counterObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                var el = entry.target;
                animateCounter(el);
                counterObserver.unobserve(el);
            }
        });
    }, { threshold: 0.3 });

    document.querySelectorAll('.stat-value[data-target]').forEach(function (el) {
        counterObserver.observe(el);
    });

    // ─── RIPPLE EFFECT ───
    document.querySelectorAll('.ripple').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            var rect = btn.getBoundingClientRect();
            var size = Math.max(rect.width, rect.height);
            var x = e.clientX - rect.left - size / 2;
            var y = e.clientY - rect.top - size / 2;
            var ripple = document.createElement('span');
            ripple.className = 'ripple-effect';
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            btn.appendChild(ripple);
            setTimeout(function () { ripple.remove(); }, 600);
        });
    });

    // ─── TOOLTIP MANUAL ───
    document.querySelectorAll('.btn-action').forEach(function (btn) {
        if (!btn.getAttribute('data-tooltip') && btn.getAttribute('title')) {
            btn.setAttribute('data-tooltip', btn.getAttribute('title'));
            btn.removeAttribute('title');
        }
    });

    // ─── DELETE CONFIRMATION ───
    document.querySelectorAll('[data-confirm-delete]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!confirm(el.getAttribute('data-confirm-delete') || 'Yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });

    // ─── SKELETON LOADER ───
    var skeleton = document.querySelector('.skeleton-loader');
    if (skeleton) {
        setTimeout(function () {
            skeleton.style.display = 'none';
        }, 800);
    }

    // ─── DARK MODE ───
    var themeToggle = document.querySelector('.theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            var html = document.documentElement;
            var current = html.getAttribute('data-theme');
            var next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('gym-theme', next);
            updateThemeIcon(next);
        });
    }

    function updateThemeIcon(theme) {
        var icon = document.querySelector('.theme-toggle i');
        var label = document.querySelector('.theme-toggle .nav-label');
        if (icon) {
            icon.className = theme === 'dark' ? 'fas fa-sun nav-icon' : 'fas fa-moon nav-icon';
        }
        if (label) {
            label.textContent = theme === 'dark' ? 'Mode Terang' : 'Mode Gelap';
        }
    }

    var savedTheme = localStorage.getItem('gym-theme');
    if (savedTheme) {
        document.documentElement.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme);
    } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.documentElement.setAttribute('data-theme', 'dark');
        updateThemeIcon('dark');
    }

});
