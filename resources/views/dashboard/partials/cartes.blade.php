{{-- Cartes de synthèse. $cartes = liste de [texte, nombre, couleur du thème] --}}
<div class="kpis">
    @foreach ($cartes as [$texte, $nombre, $couleur])
        <div class="kpi" style="border-top-color: var({{ $couleur }})">
            <b style="color: var(--ink)">{{ $nombre }}</b>{{ $texte }}
        </div>
    @endforeach
</div>
