<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UtilisateurController extends Controller
{
    // Liste des utilisateurs
    public function index()
    {
        $utilisateurs = User::with('service')->orderBy('name')->paginate(10);

        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }

    public function create()
    {
        return view('admin.utilisateurs.form', [
            'utilisateur' => new User(),
            'services'    => Service::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'prenom'     => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
            'role'       => ['required', Rule::in(['admin', 'agent', 'employe', 'client'])],
            'service_id' => ['nullable', 'exists:services,id', 'required_if:role,agent'],
        ], [
            'service_id.required_if' => 'Un agent doit être rattaché à un service.',
        ]);

        User::create([
            'name'       => $request->name,
            'prenom'     => $request->prenom,
            'email'      => $request->email,
            'password'   => $request->password, // haché automatiquement par le modèle
            'role'       => $request->role,
            'service_id' => $request->role === 'agent' ? $request->service_id : null,
            'est_actif'  => true,
        ]);

        return redirect()->route('admin.utilisateurs.index')->with('succes', 'Utilisateur créé.');
    }

    public function edit(User $utilisateur)
    {
        return view('admin.utilisateurs.form', [
            'utilisateur' => $utilisateur,
            'services'    => Service::orderBy('nom')->get(),
        ]);
    }

    public function update(Request $request, User $utilisateur): RedirectResponse
    {
        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'prenom'     => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($utilisateur->id)],
            'password'   => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role'       => ['required', Rule::in(['admin', 'agent', 'employe', 'client'])],
            'service_id' => ['nullable', 'exists:services,id', 'required_if:role,agent'],
        ], [
            'service_id.required_if' => 'Un agent doit être rattaché à un service.',
        ]);

        // Sécurité : l'admin ne peut pas se retirer son propre rôle
        if ($utilisateur->id === $request->user()->id && $request->role !== 'admin') {
            return back()->withInput()->withErrors(['role' => 'Vous ne pouvez pas retirer votre propre rôle administrateur.']);
        }

        $utilisateur->fill([
            'name'       => $request->name,
            'prenom'     => $request->prenom,
            'email'      => $request->email,
            'role'       => $request->role,
            'service_id' => $request->role === 'agent' ? $request->service_id : null,
        ]);

        // Mot de passe : modifié seulement si le champ est rempli
        if ($request->filled('password')) {
            $utilisateur->password = $request->password;
        }

        $utilisateur->save();

        return redirect()->route('admin.utilisateurs.index')->with('succes', 'Utilisateur modifié.');
    }

    // Activer / désactiver un compte (on ne supprime pas, pour garder l'historique)
    public function basculerActif(Request $request, User $utilisateur): RedirectResponse
    {
        if ($utilisateur->id === $request->user()->id) {
            return back()->with('erreur', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $utilisateur->update(['est_actif' => ! $utilisateur->est_actif]);

        return back()->with('succes', $utilisateur->est_actif ? 'Compte réactivé.' : 'Compte désactivé.');
    }
}
