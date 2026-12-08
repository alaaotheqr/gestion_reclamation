@if (session('succes'))
    <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-3 text-sm text-green-800">
        {{ session('succes') }}
    </div>
@endif

@if (session('erreur'))
    <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-800">
        {{ session('erreur') }}
    </div>
@endif
