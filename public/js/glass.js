// ReclaHub - bouton clair/sombre (injecte dans la barre .nav, aucun HTML a modifier)
(function () {
    var root = document.documentElement;
    try { if (localStorage.getItem('reclahub-theme') === 'dark') root.setAttribute('data-theme', 'dark'); } catch (e) {}
    document.addEventListener('DOMContentLoaded', function () {
        var nav = document.querySelector('.nav');
        if (!nav) return;
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'theme-toggle';
        btn.setAttribute('aria-label', 'Changer de theme');
        var sync = function () { btn.textContent = root.getAttribute('data-theme') === 'dark' ? '☀️' : '🌙'; };
        btn.addEventListener('click', function () {
            var dark = root.getAttribute('data-theme') === 'dark';
            if (dark) root.removeAttribute('data-theme'); else root.setAttribute('data-theme', 'dark');
            try { localStorage.setItem('reclahub-theme', dark ? 'light' : 'dark'); } catch (e) {}
            sync();
        });
        sync();
        var logout = nav.querySelector('form[action*="logout"]');
        nav.insertBefore(btn, logout || null);
    });
})();
