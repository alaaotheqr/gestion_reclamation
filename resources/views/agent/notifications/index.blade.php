@extends('layouts.agent')

@section('title', 'Notifications - ReclaPro')

@section('content')

<h1>Mes notifications <span class="badge-n">{{ $nombreNonLues }} non lue(s)</span></h1>

@if(session('success'))
    <div class="alert">{{ session('success') }}</div>
@endif

<div class="card">

    @if($nombreNonLues > 0)
        <form action="{{ route('agent.notifications.readAll') }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn sm">✓ Tout marquer comme lu</button>
        </form>
    @endif

    @forelse($notifications as $notification)
        <div class="notif {{ $notification->est_lue ? '' : 'unread' }}">
            <div>{{ $notification->message }}</div>
            <span class="muted">{{ $notification->created_at->format('d/m/Y à H:i') }}</span>

            @if(!$notification->est_lue)
                <form action="{{ route('agent.notifications.read', $notification->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn grey sm">Marquer comme lue</button>
                </form>
            @endif
        </div>
    @empty
        <p class="muted">Vous n'avez aucune notification pour le moment.</p>
    @endforelse

</div>

@endsection