<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $vendors = Vendor::with([
                'images',
                'categories',
                'coupons' => function ($query) {
                    $query->where('expires_at', '>=', now());
                },
                'reviews',
            ])
            ->when($request->search, function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('state', 'like', "%{$search}%");
                });
            })
            ->when($request->state, function ($query) use ($request) {
                $query->where('state', $request->state);
            })
            ->when($request->category, function ($query) use ($request) {
                $query->whereHas('categories', function ($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            })
            ->when($request->plan, function ($query) use ($request) {
                $query->where('plan', $request->plan);
            })
            ->latest()
            ->paginate(12);

        return response()->json([
            'success' => true,
            'data' => $vendors,
        ]);
    }

    public function show($slug)
    {
        $vendor = Vendor::with([
                'images',
                'categories',
                'coupons' => function ($query) {
                    $query->where('expires_at', '>=', now());
                },
                'reviews.user',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $vendor,
        ]);
    }
}