<?php

namespace App\Http\Controllers;

use App\Models\Recept;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReceptController extends Controller
{
    /**
     * Összes recept listázása a kategória nevével együtt,
     * opcionális kategória szerinti szűréssel (?kat_id=...).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Recept::with('kategoria:id,nev')->orderBy('id');

        if ($request->filled('kat_id')) {
            $query->where('kat_id', $request->integer('kat_id'));
        }

        $receptek = $query->get()->map(function ($recept) {
            return [
                'id' => $recept->id,
                'nev' => $recept->nev,
                'kat_id' => $recept->kat_id,
                'kategoria_nev' => $recept->kategoria?->nev,
                'kep_eleresi_ut' => $recept->kep_eleresi_ut,
                'leiras' => $recept->leiras,
                'datum' => $recept->datum ?? $recept->created_at?->toDateString(),
            ];
        });

        return response()->json($receptek);
    }

    /**
     * Kategória szerinti szűrés külön végponton (/receptek/kategoria/{kat_id}).
     */
    public function szuresKategoriaSzerint(int $kat_id): JsonResponse
    {
        $receptek = Recept::with('kategoria:id,nev')
            ->where('kat_id', $kat_id)
            ->orderBy('id')
            ->get();

        return response()->json($receptek);
    }

    /**
     * Új recept rögzítése (ha nincs dátum, az aktuális dátum kerül be).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nev' => ['required', 'string', 'max:255'],
            'kat_id' => ['required', 'integer', 'exists:kategoriak,id'],
            'kep_eleresi_ut' => ['nullable', 'string', 'max:255'],
            'leiras' => ['required', 'string'],
            'datum' => ['nullable', 'date'],
        ]);

        $validated['datum'] = $validated['datum'] ?? now()->toDateString();

        $recept = Recept::create($validated);
        $recept->load('kategoria:id,nev');

        return response()->json($recept, 201);
    }

    /**
     * Recept törlése azonosító alapján.
     */
    public function destroy(int $id): JsonResponse
    {
        $recept = Recept::findOrFail($id);
        $recept->delete();

        return response()->json(['message' => 'Recept sikeresen törölve.']);
    }
}