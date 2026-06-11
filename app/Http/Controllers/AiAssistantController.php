<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    public function message(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $message = strtolower(trim($request->message));

        if (
            str_contains($message, 'urgence') ||
            str_contains($message, 'urgent') ||
            str_contains($message, 'douleur forte') ||
            str_contains($message, 'malaise') ||
            str_contains($message, 'respire')
        ) {
            return response()->json([
                'reply' => 'Si votre situation est urgente, contactez immédiatement les services d’urgence ou allez à l’hôpital le plus proche. Cette IA ne remplace pas un médecin.'
            ]);
        }

        if (
            str_contains($message, 'coeur') ||
            str_contains($message, 'cœur') ||
            str_contains($message, 'cardio') ||
            str_contains($message, 'poitrine')
        ) {
            return response()->json([
                'reply' => 'Pour les douleurs au cœur ou à la poitrine, la spécialité adaptée est souvent la cardiologie. En cas de douleur intense, consultez en urgence.'
            ]);
        }

        if (
            str_contains($message, 'peau') ||
            str_contains($message, 'bouton') ||
            str_contains($message, 'allergie') ||
            str_contains($message, 'eczema') ||
            str_contains($message, 'eczéma')
        ) {
            return response()->json([
                'reply' => 'Pour les problèmes de peau, boutons, allergies ou eczéma, vous pouvez chercher un dermatologue.'
            ]);
        }

        if (
            str_contains($message, 'dent') ||
            str_contains($message, 'dentaire')
        ) {
            return response()->json([
                'reply' => 'Pour une douleur dentaire ou un problème de dents, vous pouvez chercher un dentiste.'
            ]);
        }

        if (
            str_contains($message, 'enfant') ||
            str_contains($message, 'bébé') ||
            str_contains($message, 'bebe')
        ) {
            return response()->json([
                'reply' => 'Pour un enfant ou un bébé, la spécialité adaptée est généralement la pédiatrie.'
            ]);
        }

        if (
            str_contains($message, 'rdv') ||
            str_contains($message, 'rendez') ||
            str_contains($message, 'réserver') ||
            str_contains($message, 'reserver')
        ) {
            return response()->json([
                'reply' => 'Pour réserver un rendez-vous, cherchez un médecin, ouvrez son profil puis cliquez sur “Prendre RDV”.'
            ]);
        }

        if (
            str_contains($message, 'prix') ||
            str_contains($message, 'consultation') ||
            str_contains($message, 'paiement')
        ) {
            return response()->json([
                'reply' => 'Le prix de consultation est affiché dans la carte de chaque médecin. Vous pouvez comparer avant de réserver.'
            ]);
        }

        return response()->json([
            'reply' => 'Je peux vous aider à choisir une spécialité, trouver un médecin ou comprendre comment réserver un rendez-vous. Décrivez simplement votre besoin.'
        ]);
    }
}