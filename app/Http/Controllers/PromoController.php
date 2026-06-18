<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index(Request $request)
    {
        $promos = Promo::query()
            ->when($request->season, function ($query) use ($request) {
                $query->where('season', $request->season);
            })
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $promos,
        ]);
    }
}