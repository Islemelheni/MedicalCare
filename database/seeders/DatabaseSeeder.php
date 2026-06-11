<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Specialite;
use App\Models\Medecin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MedicalSeeder extends Seeder
{
    public function run(): void
    {
        $cardio = Specialite::create([
            'nom' => 'Cardiologie',
            'description' => 'Spécialité du cœur et des vaisseaux sanguins.',
        ]);

        $dentiste = Specialite::create([
            'nom' => 'Dentiste',
            'description' => 'Soins dentaires et santé bucco-dentaire.',
        ]);

        $generaliste = Specialite::create([
            'nom' => 'Médecine générale',
            'description' => 'Consultation médicale générale.',
        ]);

        User::create([
            'name' => 'Patient Test',
            'email' => 'patient@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'patient',
        ]);

        $doctor1 = User::create([
            'name' => 'Ahmed Ben Ali',
            'email' => 'medecin1@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'medecin',
        ]);

        Medecin::create([
            'user_id' => $doctor1->id,
            'specialite_id' => $cardio->id,
            'telephone' => '22000111',
            'adresse' => 'Tunis Centre',
            'bio' => 'Médecin cardiologue avec une grande expérience dans le suivi des patients.',
            'prix_consultation' => 80,
            'actif' => true,
        ]);

        $doctor2 = User::create([
            'name' => 'Sarra Trabelsi',
            'email' => 'medecin2@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'medecin',
        ]);

        Medecin::create([
            'user_id' => $doctor2->id,
            'specialite_id' => $dentiste->id,
            'telephone' => '22000222',
            'adresse' => 'Ariana',
            'bio' => 'Dentiste spécialisée dans les soins dentaires modernes.',
            'prix_consultation' => 60,
            'actif' => true,
        ]);

        $doctor3 = User::create([
            'name' => 'Mohamed Mansour',
            'email' => 'medecin3@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'medecin',
        ]);

        Medecin::create([
            'user_id' => $doctor3->id,
            'specialite_id' => $generaliste->id,
            'telephone' => '22000333',
            'adresse' => 'Sousse',
            'bio' => 'Médecin généraliste disponible pour les consultations quotidiennes.',
            'prix_consultation' => 50,
            'actif' => true,
        ]);
    }
}