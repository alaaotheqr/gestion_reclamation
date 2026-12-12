{{-- Cloche de notifications pour les pages en CSS simple (sans Alpine / Tailwind) --}}
@php
    $nombreNonLues = Auth::user()->mesNotifications()->where('est_lue', false)->count();
    $dernieresNotifications = Auth::user()->mesNotifications()->latest()->take(8)->get();
@endphp

<details class="cloche">
    <summary aria-label="Notifications">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        @if ($nombreNonLues > 0)
            <span class="cloche-badge">{{ $nombreNonLues > 99 ? '99+' : $nombreNonLues }}</span>
        @endif
    </summary>

    <div class="cloche-panel">
        <div class="cloche-head">
            <strong>Notifications</strong>
            @if ($nombreNonLues > 0)
                <form method="POST" action="{{ route('notifications.toutLire') }}">
                    @csrf
                    <button type="submit">Tout marquer comme lu</button>
                </form>
            @endif
        </div>

        <div class="cloche-list">
            @forelse ($dernieresNotifications as $notification)
                <form method="POST" action="{{ route('notifications.lire', $notification) }}">
                    @csrf
                    <button type="submit" class="cloche-item {{ $notification->est_lue ? '' : 'unread' }}">
                        {{ $notification->message }}
                        <small>{{ $notification->created_at->format('d/m/Y H:i') }}</small>
                    </button>
                </form>
            @empty
                <p class="cloche-empty">Aucune notification.</p>
            @endforelse
        </div>
    </div>
</details>

<script>
    // Ferme la cloche quand on clique ailleurs
    document.addEventListener('click', function (e) {
        document.querySelectorAll('details.cloche[open]').forEach(function (d) {
            if (!d.contains(e.target)) d.removeAttribute('open');
        });
    });
</script>
