<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class pincodeLookupController extends Controller
{
    
    public function index(Request $request, $pincode)
    {
        $response = Http::get("https://app.zipcodebase.com/landing_demo/?codes={$pincode}")->json();
        $countryList = collect(config('countries'));
    
        if (!empty($response['results'])) {
            $result = $response['results'][$pincode][0] ?? [];
            $code = strtoupper($result['country_code']);
            $countryData = $countryList->firstWhere('code', $code);

            return [
                'country'  => $countryData['name'] ?? $code,
                'isd_code' => $countryData['isd_code'] ?? "",
                'state'    => $result['state'] ?? ($result['state_en'] ?? ''),
                'city'     => $result['province'] ?? ($result['city'] ?? ''),
            ];
        }
        return response()->json(['error' => 'Invalid PIN'], 404);
    }
}
