<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::withCount(['agents', 'reclamations'])->orderBy('nom')->get();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'nom'         => ['required', 'string', 'max:255', 'unique:services,nom'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'nom.required' => 'Veuillez saisir le nom du service.',
            'nom.unique'   => 'Ce service existe déjà.',
        ]);

        Service::create($donnees);

        return redirect()->route('admin.services.index')->with('succes', 'Service créé.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $donnees = $request->validate([
            'nom'         => ['required', 'string', 'max:255', Rule::unique('services', 'nom')->ignore($service->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'nom.required' => 'Veuillez saisir le nom du service.',
            'nom.unique'   => 'Ce service existe déjà.',
        ]);

        $service->update($donnees);

        return redirect()->route('admin.services.index')->with('succes', 'Service modifié.');
    }

    public function destroy(Service $service)
{
    if ($service->reclamations()->exists()) {
        return redirect()->back()->with('erreur', 'Impossible de supprimer ce service, il est lié à des réclamations.');
    }

    $service->delete();

    return redirect()->back()->with('succes', 'Service supprimé avec succès.');
}
}
