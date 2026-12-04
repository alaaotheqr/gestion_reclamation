@props(['statut'])

@php
$couleurs = [
    'nouvelle' => 'bg-gray-100 text-gray-800',
    'en_cours' => 'bg-blue-100 text-blue-800',
    'resolue'  => 'bg-green-100 text-green-800',
    'rejetee'  => 'bg-red-100 text-red-800',
];
@endphp

<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $couleurs[$statut] ?? 'bg-gray-100 text-gray-800' }}">
    {{ \App\Models\Reclamation::STATUTS[$statut] ?? $statut }}
</span>
