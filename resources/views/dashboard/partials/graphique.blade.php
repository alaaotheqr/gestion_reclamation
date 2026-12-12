{{-- Un graphique. $nom = sa clé dans $graphiques, $titre = le titre affiché --}}
<section class="card" style="margin-bottom: 0">
    <h3>{{ $titre }}</h3>
    @if (array_sum($graphiques[$nom]['valeurs']) > 0)
        <div class="chartbox">
            {{-- Le dessin est fait par resources/js/dashboard.js --}}
            <canvas id="graphique-{{ $nom }}" role="img" aria-label="{{ $titre }}"></canvas>
        </div>
    @else
        <p class="muted">Aucune donnée à afficher pour le moment.</p>
    @endif
</section>
