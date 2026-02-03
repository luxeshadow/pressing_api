<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Stevebauman\Location\Facades\Location;
use Illuminate\Support\Facades\Log;


class LocationController extends Controller
{
    public function getUserLocation(Request $request)
    {
        $ip = $request->header('X-Forwarded-For') ?? $request->ip();
        Log::info('User IP: ' . $ip);
        $position = Location::get($ip);



        if ($position) {
            $locationData = [
                'ip'           => $position->ip,
                'pays'         => $position->countryName,
                'code_pays'    => $position->countryCode,
                'region'       => $position->regionName,
                'ville'        => $position->cityName,
                'code_postal'  => $position->zipCode,
                'latitude'     => $position->latitude,
                'longitude'    => $position->longitude,
            ];
            return response()->json([
                'status' => 'success',
                'data' => $locationData,
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Localisation impossible.',
        ], 404);
    }
}
