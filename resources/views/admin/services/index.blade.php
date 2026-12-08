@extends('reclamations.layout')
@section('title', 'Gestion des services')
@section('content')
<div class="heading">
    <h1>Gestion des services</h1>
    <a class="btn" href="{{ route('admin.services.create') }}">+ Nouveau service</a>
</div>

<div class="tablewrap">
    <table>
        <thead>
            <tr>
                @foreach (['Nom', 'Description', 'Agents', 'Réclamations', 'Actions'] as $h)
                    <th>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($services as $service)
                <tr>
                    <td><strong>{{ $service->nom }}</strong></td>
                    <td>{{ $service->description ?? '—' }}</td>
                    <td>{{ $service->agents_count }}</td>
                    <td>{{ $service->reclamations_count }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.services.edit', $service) }}">Modifier</a>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Supprimer ce service ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn red sm">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Aucun service pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
