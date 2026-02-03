<?php

namespace App\Http\Controllers\Api\MCP_V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pressing;

class McpPressingController extends Controller
{
    public function nearby(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);
        $lat = $request->latitude;
        $lng = $request->longitude;

        $radius = 1;
        $pressings = Pressing::selectRaw("
            id, name, latitude, longitude,
            (6371 * acos(
                cos(radians(?)) *
                cos(radians(latitude)) *
                cos(radians(longitude) - radians(?)) +
                sin(radians(?)) *
                sin(radians(latitude))
            )) AS distance
        ", [$lat, $lng, $lat])
        ->having("distance", "<=", $radius)
        ->orderBy("distance")
        ->get();

        return response()->json([
            "success" => true,
            "data" => $pressings
        ]);
    }
}
