{{-- Classement des problèmes récurrents. $titre = titre, $elements = catégories ou services --}}
<div>
    <strong>{{ $titre }}</strong>
    <ol>
        @forelse ($elements as $element)
            <li>{{ $element->nom }} <span class="muted">— {{ $element->reclamations_count }} réclamation(s)</span></li>
        @empty
            <li class="muted">Aucune réclamation</li>
        @endforelse
    </ol>
</div>
