<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use App\Models\Specialite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminMedecinController extends Controller
{
    public function index()
    {
        $medecins = Medecin::with(['user', 'specialite'])
            ->latest()
            ->paginate(10);

        return view('admin.medecins.index', compact('medecins'));
    }

    public function create()
    {
        $specialites = Specialite::all();

        return view('admin.medecins.create', compact('specialites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8'],
            'specialite_id' => ['required', 'exists:specialites,id'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'prix_consultation' => ['required', 'numeric', 'min:0'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'medecin',
        ]);

        Medecin::create([
            'user_id' => $user->id,
            'specialite_id' => $request->specialite_id,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'bio' => $request->bio,
            'prix_consultation' => $request->prix_consultation,
            'actif' => $request->has('actif'),
        ]);

        return redirect()
            ->route('admin.medecins.index')
            ->with('success', 'Médecin ajouté avec succès.');
    }

    public function edit(Medecin $medecin)
    {
        $medecin->load('user');
        $specialites = Specialite::all();

        return view('admin.medecins.edit', compact('medecin', 'specialites'));
    }

    public function update(Request $request, Medecin $medecin)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $medecin->user_id],
            'password' => ['nullable', 'min:8'],
            'specialite_id' => ['required', 'exists:specialites,id'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'prix_consultation' => ['required', 'numeric', 'min:0'],
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $medecin->user->update($userData);

        $medecin->update([
            'specialite_id' => $request->specialite_id,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'bio' => $request->bio,
            'prix_consultation' => $request->prix_consultation,
            'actif' => $request->has('actif'),
        ]);

        return redirect()
            ->route('admin.medecins.index')
            ->with('success', 'Médecin modifié avec succès.');
    }

    public function destroy(Medecin $medecin)
    {
        $user = $medecin->user;

        $medecin->delete();

        if ($user) {
            $user->delete();
        }

        return back()->with('success', 'Médecin supprimé avec succès.');
    }
}