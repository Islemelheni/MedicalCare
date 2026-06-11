<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MedecinDisponibiliteController extends Controller
{
    public function edit()
    {
        $medecin = auth()->user()->medecin;

        if (!$medecin) {
            abort(403);
        }

        $days = [
            'monday' => 'Lundi',
            'tuesday' => 'Mardi',
            'wednesday' => 'Mercredi',
            'thursday' => 'Jeudi',
            'friday' => 'Vendredi',
            'saturday' => 'Samedi',
            'sunday' => 'Dimanche',
        ];

        $slots = [
            '08:00', '08:30',
            '09:00', '09:30',
            '10:00', '10:30',
            '11:00', '11:30',
            '12:00', '12:30',
            '13:00', '13:30',
            '14:00', '14:30',
            '15:00', '15:30',
            '16:00', '16:30',
            '17:00', '17:30',
        ];

        return view('medecin.disponibilites.edit', compact('medecin', 'days', 'slots'));
    }

    public function update(Request $request)
    {
        $medecin = auth()->user()->medecin;

        if (!$medecin) {
            abort(403);
        }

        $request->validate([
            'horaires' => 'nullable|array',
            'horaires.*' => 'nullable|array',
            'horaires.*.*' => 'nullable|string',
        ]);

        $medecin->update([
            'horaires_disponibles' => $request->horaires ?? [],
        ]);

        return redirect()
            ->route('medecin.disponibilites.edit')
            ->with('success', 'Disponibilités mises à jour avec succès.');
    }
}