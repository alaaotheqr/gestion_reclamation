<div class="card">
    <h3>{{ $titre }}</h3>
    @forelse($derniers as $r)
        <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #eee">
            <div>
                <strong>{{ $r->titre }}</strong>
                <div class="muted" style="font-size:.85rem">
                    {{ $r->created_at->format('d/m/Y') }}
                    @if(isset($afficherAuteur) && $r->auteur) · {{ $r->auteur->nomComplet() }} @endif
                </div>
            </div>
            <x-badge-statut :statut="$r->statut" />
        </div>
    @empty
        <p class="muted">Aucune réclamation.</p>
    @endforelse
</div>