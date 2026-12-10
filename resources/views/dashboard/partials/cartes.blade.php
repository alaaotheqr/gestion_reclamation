<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:16px">
    <div class="card" style="text-align:center">
        <div class="muted">Total</div>
        <div style="font-size:2rem;font-weight:700">{{ $total }}</div>
    </div>
    @foreach($statuts as $code => $nb)
        <div class="card" style="text-align:center">
            <div class="muted">{{ \App\Models\Reclamation::STATUTS[$code] }}</div>
            <div style="font-size:2rem;font-weight:700">{{ $nb }}</div>
        </div>
    @endforeach
</div>