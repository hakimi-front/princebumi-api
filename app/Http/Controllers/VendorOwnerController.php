<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VendorOwnerController extends Controller
{
    public function index(Request $request)
    {
        $vendors = Vendor::with(['images', 'categories', 'coupons', 'reviews'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $vendors,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'state' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'instagram' => ['nullable', 'string', 'max:120'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'price_range' => ['nullable', 'string', 'max:50'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ]);

        $vendor = Vendor::create([
            'user_id' => $request->user()->id,
            'slug' => $this->generateUniqueSlug($data['name']),
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'state' => $data['state'],
            'city' => $data['city'],
            'address' => $data['address'],
            'phone' => $data['phone'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'instagram' => $data['instagram'] ?? null,
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'price_range' => $data['price_range'] ?? null,
            'plan' => 'free',
        ]);

        if (! empty($data['category_ids'])) {
            $vendor->categories()->sync($data['category_ids']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Vendor created successfully.',
            'data' => $vendor->load(['images', 'categories', 'coupons']),
        ], 201);
    }

    public function show(Request $request, Vendor $vendor)
    {
        $this->authorizeVendor($request, $vendor);

        return response()->json([
            'success' => true,
            'data' => $vendor->load(['images', 'categories', 'coupons', 'reviews']),
        ]);
    }

    public function update(Request $request, Vendor $vendor)
    {
        $this->authorizeVendor($request, $vendor);

        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'state' => ['sometimes', 'string', 'max:100'],
            'city' => ['sometimes', 'string', 'max:100'],
            'address' => ['sometimes', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'instagram' => ['nullable', 'string', 'max:120'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'price_range' => ['nullable', 'string', 'max:50'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ]);

        if (isset($data['name']) && $data['name'] !== $vendor->name) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $vendor->id);
        }

        $vendor->update($data);

        if (array_key_exists('category_ids', $data)) {
            $vendor->categories()->sync($data['category_ids'] ?? []);
        }

        return response()->json([
            'success' => true,
            'message' => 'Vendor updated successfully.',
            'data' => $vendor->load(['images', 'categories', 'coupons']),
        ]);
    }

    public function destroy(Request $request, Vendor $vendor)
    {
        $this->authorizeVendor($request, $vendor);

        $vendor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Vendor deleted successfully.',
        ]);
    }

    private function authorizeVendor(Request $request, Vendor $vendor): void
    {
        if ($vendor->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Vendor::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}