<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use App\Models\Specialite;
use Illuminate\Http\Request;

class PatientMedecinController extends Controller
{
    public function index(Request $request)
    {
        $specialites = Specialite::all();

        $medecins = Medecin::with(['user', 'specialite'])
            ->where('actif', true)
            ->when($request->search, function ($query) use ($request) {
                $query->whereHas('user', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->specialite_id, function ($query) use ($request) {
                $query->where('specialite_id', $request->specialite_id);
            })
            ->paginate(9);

        return view('patient.medecins.index', compact('medecins', 'specialites'));
    }

    public function show(Medecin $medecin)
    {
        $medecin->load(['user', 'specialite']);

        return view('patient.medecins.show', compact('medecin'));
    }
}