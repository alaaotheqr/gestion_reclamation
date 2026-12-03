
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mes notifications
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <!-- Titre et compteur -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 10px;">

                    <h3 style="font-size: 20px; font-weight: bold;">
                        Liste de mes notifications
                    </h3>

                    <span style="background-color: #dbeafe; color: #1e40af; padding: 8px 14px; border-radius: 20px; font-weight: bold;">
                        {{ $nombreNonLues }} non lue(s)
                    </span>

                </div>

                <!-- Message de succès -->
                @if(session('success'))
                    <div style="background-color: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Bouton tout marquer comme lu -->
                @if($nombreNonLues > 0)

                    <form action="{{ route($role . '.notifications.readAll') }}"
                          method="POST"
                          style="margin-bottom: 20px;">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                style="background-color: #16a34a; color: white; padding: 10px 18px; border-radius: 6px; border: none; cursor: pointer; font-weight: bold;">

                            ✓ Tout marquer comme lu

                        </button>

                    </form>

                @endif

                <!-- Liste des notifications -->
                @if($notifications->isEmpty())

                    <p style="background-color: #f9fafb; padding: 20px; border-radius: 8px; color: #6b7280;">
                        Vous n'avez aucune notification pour le moment.
                    </p>

                @else

                    @foreach($notifications as $notification)

                        <div style="padding: 18px; margin-bottom: 12px; border-radius: 8px; border: 1px solid #e5e7eb; background-color: {{ $notification->est_lue ? '#ffffff' : '#eff6ff' }};">

                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">

                                <p style="color: #1f2937; font-weight: {{ $notification->est_lue ? 'normal' : 'bold' }};">
                                    {{ $notification->message }}
                                </p>

                                @if(!$notification->est_lue)

                                    <span style="background-color: #dbeafe; color: #1d4ed8; padding: 5px 10px; border-radius: 15px; font-size: 12px;">
                                        Nouvelle
                                    </span>

                                @else

                                    <span style="color: #6b7280; font-size: 12px;">
                                        Lue
                                    </span>

                                @endif

                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 12px;">

                                <p style="font-size: 13px; color: #6b7280;">
                                    {{ $notification->created_at->format('d/m/Y à H:i') }}
                                </p>

                                @if(!$notification->est_lue)

                                    <form action="{{ route($role . '.notifications.read', $notification->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                style="background-color: #2563eb; color: white; padding: 8px 14px; border-radius: 6px; border: none; cursor: pointer;">

                                            Marquer comme lue

                                        </button>

                                    </form>

                                @endif

                            </div>

                        </div>

                    @endforeach

                @endif

            </div>

        </div>
    </div>

</x-app-layout>
