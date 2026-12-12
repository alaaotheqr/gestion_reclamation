// ReclaHub - bouton clair/sombre (injecte dans la barre .nav, aucun HTML a modifier)
(function () {
    var root = document.documentElement;
    try { if (localStorage.getItem('reclahub-theme') === 'dark') root.setAttribute('data-theme', 'dark'); } catch (e) {}
    // Icones en contour : lune (mode clair) et soleil (mode sombre)
    var icone = function (dessin) {
        return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + dessin + '</svg>';
    };
    var LUNE = icone('<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>');
    var SOLEIL = icone('<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>');
    document.addEventListener('DOMContentLoaded', function () {
        var nav = document.querySelector('.nav');
        if (!nav) return;
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'theme-toggle';
        var sync = function () {
            var dark = root.getAttribute('data-theme') === 'dark';
            btn.innerHTML = dark ? SOLEIL : LUNE;
            btn.setAttribute('aria-label', dark ? 'Passer en mode clair' : 'Passer en mode sombre');
        };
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
