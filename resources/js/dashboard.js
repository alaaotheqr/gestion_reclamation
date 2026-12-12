// Graphiques des tableaux de bord (Chart.js).
// Les données viennent du contrôleur Laravel, via window.graphiques (voir dashboard/partials/scripts.blade.php).
import Chart from 'chart.js/auto';

// Lit une couleur du thème RéclaHub (variables CSS de public/css/style.css)
const couleur = (nom) => getComputedStyle(document.documentElement).getPropertyValue(nom).trim();

// Même ordre que les statuts du contrôleur : nouvelles, en cours, résolues, rejetées
const couleursStatuts = [couleur('--info'), couleur('--warn'), couleur('--ok'), couleur('--bad')];

Chart.defaults.font.family = couleur('--font');
Chart.defaults.color = couleur('--muted');

function dessiner(canvas, graphique) {
    const estDoughnut = graphique.type === 'doughnut';
    const estCourbe = graphique.type === 'line';

    new Chart(canvas, {
        type: graphique.type,
        data: {
            // Doughnut : on écrit le nombre dans la légende, pour ne pas dépendre seulement des couleurs
            labels: estDoughnut
                ? graphique.libelles.map((libelle, i) => `${libelle} : ${graphique.valeurs[i]}`)
                : graphique.libelles,
            datasets: [{
                label: 'Réclamations',
                data: graphique.valeurs,
                backgroundColor: estDoughnut ? couleursStatuts : couleur('--brand'),
                borderColor: estCourbe ? couleur('--brand') : '#fff',
                borderWidth: estDoughnut || estCourbe ? 2 : 0,
                borderRadius: estDoughnut ? 0 : 4, // coins arrondis des barres
                maxBarThickness: 48,
                pointRadius: 4,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // le graphique remplit sa boîte (.chartbox)
            plugins: {
                legend: { display: estDoughnut, position: 'bottom' },
                // La légende du doughnut contient déjà le nombre : inutile de le répéter dans l'infobulle
                tooltip: estDoughnut ? { callbacks: { label: (point) => point.label, title: () => '' } } : {},
            },
            // Le doughnut n'a pas d'axes ; les autres commencent à 0 avec des nombres entiers
            scales: estDoughnut ? {} : {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { precision: 0 } },
            },
        },
    });
}

// Pour chaque graphique envoyé par Laravel, on cherche son <canvas> et on dessine
for (const [nom, graphique] of Object.entries(window.graphiques ?? {})) {
    const canvas = document.getElementById(`graphique-${nom}`);

    if (canvas) {
        dessiner(canvas, graphique);
    }
}
