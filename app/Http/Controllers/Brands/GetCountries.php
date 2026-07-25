<?php

namespace App\Http\Controllers\Brands;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Country;

class GetCountries extends Controller
{
    public function getCountries(Request $request)
    {
        
        $countries = Country::select('id', 'name', 'iso_code')->get();

        return response()->json([
            'status' => true,
            'message' => 'Countries retrieved successfully',
            'data' => $countries
        ]);
    }
}
