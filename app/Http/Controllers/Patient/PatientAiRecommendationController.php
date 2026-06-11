<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use App\Models\Specialite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PatientAiRecommendationController extends Controller
{
    public function recommend(Request $request)
    {
        $request->validate([
            'symptoms' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $symptoms = $request->symptoms;

        $specialites = Specialite::pluck('nom')->toArray();
        $specialitesText = implode(', ', $specialites);

        $recommendedSpeciality = null;
        $aiReason = null;

        try {
            $apiKey = config('services.gemini.api_key');
            $model = config('services.gemini.model', 'gemini-2.5-flash');

            if (!$apiKey) {
                throw new \Exception('Gemini API key missing');
            }

            $prompt = "
Tu es un assistant d'orientation médicale dans une plateforme de réservation médicale.

Le patient décrit ses symptômes.
Tu dois recommander UNE SEULE spécialité médicale parmi cette liste exactement comme elle est écrite:
{$specialitesText}

Règles importantes:
- Réponds avec le nom exact de la spécialité depuis la liste.
- N'utilise pas le nom du métier.
- Exemple: si problème de cœur, réponds Cardiologie et non Cardiologue.
- Exemple: si problème de peau, réponds Dermatologie et non Dermatologue.
- Exemple: si problème enfant, réponds Pédiatrie et non Pédiatre.
- Ne fais pas de diagnostic médical.
- Si les symptômes semblent urgents, conseille de contacter les urgences.

Symptômes du patient:
{$symptoms}

Réponds uniquement en JSON valide, sans markdown:
{
  \"specialite\": \"nom exact de la spécialité depuis la liste\",
  \"conseil\": \"courte explication en français, sans diagnostic\"
}
";

            $response = Http::withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
            ]);

            if (!$response->successful()) {
                throw new \Exception('Gemini API error');
            }

            $text = $response->json('candidates.0.content.parts.0.text');

            $text = trim($text);
            $text = Str::replace(['```json', '```'], '', $text);

            $data = json_decode($text, true);

            $recommendedSpeciality = $this->normalizeSpecialityName($data['specialite'] ?? null);
            $aiReason = $data['conseil'] ?? null;

        } catch (\Exception $e) {
            $fallback = $this->fallbackRecommendation($symptoms);

            $recommendedSpeciality = $this->normalizeSpecialityName($fallback['specialite']);
            $aiReason = $fallback['conseil'];
        }

        $specialite = Specialite::where('nom', $recommendedSpeciality)->first();

        if (!$specialite && $recommendedSpeciality) {
            $specialite = Specialite::where('nom', 'LIKE', '%' . $recommendedSpeciality . '%')->first();
        }

        $medecins = collect();

        if ($specialite) {
            $medecins = Medecin::with(['user', 'specialite'])
                ->where('actif', true)
                ->where('specialite_id', $specialite->id)
                ->take(3)
                ->get();
        }

        return back()->with('aiRecommendation', [
            'symptoms' => $symptoms,
            'specialite' => $specialite?->nom ?? $recommendedSpeciality ?? 'Médecine générale',
            'conseil' => $aiReason ?? 'Cette recommandation est une orientation et ne remplace pas un avis médical.',
            'medecins' => $medecins,
        ]);
    }

    private function normalizeSpecialityName(?string $name): ?string
    {
        if (!$name) {
            return null;
        }

        $name = trim($name);
        $key = Str::lower($name);

        $map = [
            'cardiologue' => 'Cardiologie',
            'cardiologie' => 'Cardiologie',

            'dentiste' => 'Dentiste',
            'dentisterie' => 'Dentiste',

            'médecin généraliste' => 'Médecine générale',
            'medecin generaliste' => 'Médecine générale',
            'médecine générale' => 'Médecine générale',
            'medecine generale' => 'Médecine générale',
            'generaliste' => 'Médecine générale',
            'généraliste' => 'Médecine générale',

            'dermatologue' => 'Dermatologie',
            'dermatologie' => 'Dermatologie',

            'pédiatre' => 'Pédiatrie',
            'pediatre' => 'Pédiatrie',
            'pédiatrie' => 'Pédiatrie',
            'pediatrie' => 'Pédiatrie',
        ];

        return $map[$key] ?? $name;
    }

    private function fallbackRecommendation(string $symptoms): array
    {
        $text = Str::lower($symptoms);

        if (Str::contains($text, ['dent', 'dents', 'gencive', 'carie', 'molaire'])) {
            return [
                'specialite' => 'Dentiste',
                'conseil' => 'Vos symptômes semblent liés aux soins dentaires. Il est recommandé de consulter un dentiste.',
            ];
        }

        if (Str::contains($text, ['coeur', 'cœur', 'poitrine', 'thoracique', 'essoufflement', 'palpitation', 'cardiaque'])) {
            return [
                'specialite' => 'Cardiologie',
                'conseil' => 'Ces symptômes peuvent nécessiter une orientation vers la cardiologie. En cas de douleur forte ou urgence, contactez les urgences.',
            ];
        }

        if (Str::contains($text, ['peau', 'bouton', 'boutons', 'allergie', 'rougeur', 'démangeaison', 'demangeaison'])) {
            return [
                'specialite' => 'Dermatologie',
                'conseil' => 'Vos symptômes semblent liés à la peau. Il est recommandé de consulter un spécialiste en dermatologie.',
            ];
        }

        if (Str::contains($text, ['enfant', 'bébé', 'bebe', 'nourrisson', 'pédiatrie', 'pediatrie'])) {
            return [
                'specialite' => 'Pédiatrie',
                'conseil' => 'Ces symptômes concernent un enfant. Il est recommandé de consulter un spécialiste en pédiatrie.',
            ];
        }

        return [
            'specialite' => 'Médecine générale',
            'conseil' => 'Pour ces symptômes, un médecin généraliste peut faire une première évaluation et vous orienter si nécessaire.',
        ];
    }
}