<?php

namespace App\Http\Controllers;

use App\Services\RuleEngineService;
use Illuminate\Http\Request;

class RekomendasiController extends Controller
{
    public function rekomendasi(Request $request, RuleEngineService $engine)
    {
        $validated = $request->validate([
            'gejala_ids' => ['required', 'array', 'min:1'],
            'gejala_ids.*' => ['integer'],
            // opsional:
            'mode' => ['nullable', 'in:loose,strict'],
            'debug' => ['nullable', 'boolean'],
        ]); // validasi request di Laravel [web:3692]

        $mode = $validated['mode'] ?? 'loose';
        $debug = (bool)($validated['debug'] ?? false);

        $matches = $engine->rekomendasi($validated['gejala_ids'], $mode, $debug);

        return response()->json([
            'mode' => $mode,
            'count' => count($matches),
            'matches' => $matches,
        ]);
    }
}
