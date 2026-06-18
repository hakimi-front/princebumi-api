<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Vendor;
use Illuminate\Http\Request;

class CouponOwnerController extends Controller
{
    public function index(Request $request)
    {
        $vendorIds = Vendor::where('user_id', $request->user()->id)
            ->pluck('id');

        $coupons = Coupon::with('vendor')
            ->whereIn('vendor_id', $vendorIds)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $coupons,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'exists:vendors,id'],
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'title' => ['required', 'string', 'max:160'],
            'discount' => ['required', 'string', 'max:100'],
            'promo_type' => ['required', 'string', 'max:100'],
            'expires_at' => ['required', 'date', 'after:today'],
        ]);

        $vendor = Vendor::where('id', $data['vendor_id'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $coupon = $vendor->coupons()->create($data);

        return response()->json([
            'success' => true,
            'message' => 'Coupon created successfully.',
            'data' => $coupon,
        ], 201);
    }

    public function show(Request $request, Coupon $coupon)
    {
        $this->authorizeCoupon($request, $coupon);

        return response()->json([
            'success' => true,
            'data' => $coupon->load('vendor'),
        ]);
    }

    public function update(Request $request, Coupon $coupon)
    {
        $this->authorizeCoupon($request, $coupon);

        $data = $request->validate([
            'code' => ['sometimes', 'string', 'max:50', 'unique:coupons,code,' . $coupon->id],
            'title' => ['sometimes', 'string', 'max:160'],
            'discount' => ['sometimes', 'string', 'max:100'],
            'promo_type' => ['sometimes', 'string', 'max:100'],
            'expires_at' => ['sometimes', 'date'],
        ]);

        $coupon->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Coupon updated successfully.',
            'data' => $coupon,
        ]);
    }

    public function destroy(Request $request, Coupon $coupon)
    {
        $this->authorizeCoupon($request, $coupon);

        $coupon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Coupon deleted successfully.',
        ]);
    }

    private function authorizeCoupon(Request $request, Coupon $coupon): void
    {
        $coupon->loadMissing('vendor');

        if ($coupon->vendor->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
    }
}