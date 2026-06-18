<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $coupons = Coupon::with('vendor.images')
            ->where('expires_at', '>=', now())
            ->when($request->promo_type, function ($query) use ($request) {
                $query->where('promo_type', $request->promo_type);
            })
            ->when($request->vendor_id, function ($query) use ($request) {
                $query->where('vendor_id', $request->vendor_id);
            })
            ->latest()
            ->paginate(12);

        return response()->json([
            'success' => true,
            'data' => $coupons,
        ]);
    }
}