<?php

namespace App\Http\Controllers\Brands;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Brands\Brands;

class GetBrands extends Controller
{
    public function getActiveBrands()
    {
        $brands = Brands::where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'data' => $brands
        ]);
    }

    public function createBrand(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'country_id' => 'required|exists:country,id',
        ]);

        // create slog from name
        $validatedData['slug'] = strtolower(str_replace([' ', '_', '&', "'"], '-', $validatedData['name']));

        $validatedData['is_active'] = true;

        $brand = Brands::create($validatedData);

        return response()->json([
            'success' => true,
            'data' => $brand
        ]);
    }

}
