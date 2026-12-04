<?php

namespace App\Http\Controllers;

use App\Models\Kategoria;
use Illuminate\Http\JsonResponse;

class KategoriaController extends Controller
{
    /**
     * Összes kategória listázása (pl. legördülő menühöz).
     */
    public function index(): JsonResponse
    {
        $kategoriak = Kategoria::orderBy('id')->get();
        return response()->json($kategoriak);
    }
}