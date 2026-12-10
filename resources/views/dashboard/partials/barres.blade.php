@php($max = max(1, count($donnees) ? max($donnees) : 1))
<div class="card">
    <h3>{{ $titre }}</h3>
    @forelse($donnees as $label => $nb)
        <div style="margin:8px 0">
            <div style="display:flex;justify-content:space-between;font-size:.9rem">
                <span>{{ $label }}</span><strong>{{ $nb }}</strong>
            </div>
            <div style="background:#e5e7eb;border-radius:6px;height:8px">
                <div style="background:#2563eb;border-radius:6px;height:8px;width:{{ round($nb / $max * 100) }}%"></div>
            </div>
        </div>
    @empty
        <p class="muted">Aucune donnée.</p>
    @endforelse
</div>