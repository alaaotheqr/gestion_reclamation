// Graphiques des tableaux de bord (Chart.js).
// Les données viennent de DashboardController, par window.graphiques (voir dashboard.blade.php).
import Chart from 'chart.js/auto';

// Lit une couleur du thème ReclaHub (variables CSS de public/css/style.css)
const couleur = (nom) => getComputedStyle(document.documentElement).getPropertyValue(nom).trim();

// Dessine un graphique dans son <canvas>
function dessiner(canvas, graphique) {
    const estDoughnut = graphique.type === 'doughnut';
    const estCourbe = graphique.type === 'line';

    // Même ordre que dans le contrôleur : nouvelles, en cours, résolues, rejetées
    const couleursStatuts = [couleur('--info'), couleur('--warn'), couleur('--ok'), couleur('--bad')];

    return new Chart(canvas, {
        type: graphique.type,
        data: {
            // Doughnut : le nombre est écrit dans la légende, pour ne pas dépendre seulement des couleurs
            labels: estDoughnut
                ? graphique.libelles.map((libelle, i) => `${libelle} : ${graphique.valeurs[i]}`)
                : graphique.libelles,
            datasets: [{
                label: 'Réclamations',
                data: graphique.valeurs,
                backgroundColor: estDoughnut ? couleursStatuts : couleur('--brand'),
                borderColor: couleur('--brand'),
                borderWidth: estCourbe ? 2 : 0,
                borderRadius: estDoughnut ? 0 : 4, // coins arrondis des barres
                spacing: estDoughnut ? 2 : 0,      // petit espace entre les parts
                maxBarThickness: 48,
                pointRadius: 4,
            }],
        },
        options: {
            maintainAspectRatio: false, // le graphique remplit sa boîte (.chartbox)
            plugins: {
                legend: { display: estDoughnut, position: 'bottom' },
                // La légende du doughnut contient déjà le nombre : on ne le répète pas dans l'infobulle
                tooltip: estDoughnut ? { callbacks: { title: () => '', label: (part) => part.label } } : {},
            },
            // Le doughnut n'a pas d'axes ; les autres commencent à 0, avec des nombres entiers
            scales: estDoughnut ? {} : {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: couleur('--line-strong') } },
            },
        },
    });
}

let dessines = []; // les graphiques actuellement affichés

// Dessine tous les graphiques de la page
function toutDessiner() {
    dessines.forEach((graphique) => graphique.destroy());
    dessines = [];

    Chart.defaults.font.family = couleur('--font');
    Chart.defaults.color = couleur('--muted');

    for (const [nom, graphique] of Object.entries(window.graphiques)) {
        const canvas = document.getElementById(`graphique-${nom}`);
        if (canvas) dessines.push(dessiner(canvas, graphique));
    }
}

toutDessiner();

// Bouton clair / sombre (public/js/glass.js) : on redessine avec les nouvelles couleurs
new MutationObserver(toutDessiner).observe(document.documentElement, { attributeFilter: ['data-theme'] });
