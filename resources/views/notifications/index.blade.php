
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold mb-6">
        Mes notifications
    </h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @forelse($notifications as $notification)
        <div class="bg-white shadow rounded-lg p-4 mb-4 border
            {{ $notification->est_lue ? 'opacity-70' : 'border-blue-400' }}">

            <p class="text-gray-800">
                {{ $notification->message }}
            </p>

            @if($notification->reclamation)
                <p class="text-sm text-gray-500 mt-2">
                    Réclamation :
                    {{ $notification->reclamation->titre }}
                </p>
            @endif

            <p class="text-xs text-gray-500 mt-2">
                {{ $notification->created_at->format('d/m/Y à H:i') }}
            </p>

            @if(!$notification->est_lue)
                <form method="POST"
                      action="{{ auth()->user()->estEmploye()
                          ? route('employe.notifications.read', $notification)
                          : route('client.notifications.read', $notification) }}">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="mt-3 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Marquer comme lue
                    </button>
                </form>
            @else
                <span class="text-green-600 text-sm mt-2 inline-block">
                    Déjà lue
                </span>
            @endif
        </div>
    @empty
        <p class="text-gray-500">
            Vous n'avez aucune notification pour le moment.
        </p>
    @endforelse

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>

</div>
@endsection
