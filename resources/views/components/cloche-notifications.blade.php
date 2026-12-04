@php
    $nombreNonLues = Auth::user()->mesNotifications()->where('est_lue', false)->count();
    $dernieresNotifications = Auth::user()->mesNotifications()->latest()->take(8)->get();
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false">
    <!-- Cloche + badge -->
    <button type="button" @click="open = ! open" aria-label="Notifications"
            class="relative p-2 text-gray-500 hover:text-gray-700 focus:outline-none">
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        @if ($nombreNonLues > 0)
            <span class="absolute top-0 end-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
                {{ $nombreNonLues > 99 ? '99+' : $nombreNonLues }}
            </span>
        @endif
    </button>

    <!-- Liste -->
    <div x-show="open" style="display: none;"
         class="absolute end-0 z-50 mt-2 w-80 max-w-[90vw] bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5">
        <div class="flex items-center justify-between px-4 py-2 border-b border-gray-100">
            <span class="text-sm font-semibold text-gray-700">Notifications</span>

            @if ($nombreNonLues > 0)
                <form method="POST" action="{{ route('notifications.toutLire') }}">
                    @csrf
                    <button type="submit" class="text-xs text-indigo-600 hover:underline">Tout marquer comme lu</button>
                </form>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto">
            @forelse ($dernieresNotifications as $notification)
                <form method="POST" action="{{ route('notifications.lire', $notification) }}">
                    @csrf
                    <button type="submit"
                            class="block w-full text-start px-4 py-3 text-sm border-b border-gray-100 hover:bg-gray-50 {{ $notification->est_lue ? 'text-gray-500' : 'bg-indigo-50 text-gray-900 font-medium' }}">
                        {{ $notification->message }}
                        <span class="block mt-1 text-xs font-normal text-gray-400">{{ $notification->created_at->format('d/m/Y H:i') }}</span>
                    </button>
                </form>
            @empty
                <p class="px-4 py-6 text-sm text-center text-gray-500">Aucune notification.</p>
            @endforelse
        </div>
    </div>
</div>
