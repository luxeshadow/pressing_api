<?php

namespace App\Http\Controllers\Api\V1;


use App\Http\Controllers\Controller;
use App\Models\Pressing;
use Illuminate\Http\Request;

class PressingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function search(Request $request)
    {
        $request->validate([
            'query' => 'nullable|string',
            'service' => 'nullable|string', 
            'distance' => 'nullable|numeric',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $query = $request->query('query');
        $service = $request->query('service');
        $maxDistance = $request->query('distance', 10);
        $latitude = $request->query('latitude');
        $longitude = $request->query('longitude');

        $pressings = Pressing::query();

        if ($query) {
            $pressings->where('name', 'like', "%$query%");
        }

        if ($service && $service !== 'All') {
            $pressings->whereHas('services', function ($q) use ($service) {
                $q->where('name', 'like', "%$service%");
            });
        }

        if ($latitude && $longitude) {
            $pressings->selectRaw(
                "*, (6371 * acos(
                cos(radians(?)) *
                cos(radians(latitude)) *
                cos(radians(longitude) - radians(?)) +
                sin(radians(?)) *
                sin(radians(latitude))
            )) AS distance",
                [$latitude, $longitude, $latitude]
            )
                ->having('distance', '<=', $maxDistance)
                ->orderBy('distance');
        }

        $pressings = $pressings->with(['services'])
            ->withAvg('ratings', 'rating')
            ->get();

        return response()->json($pressings);
    }


    public function nearby(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'distance' => 'nullable|numeric',
        ]);

        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $maxDistance = $request->distance ?? 15;

        $pressings = Pressing::selectRaw(
            "id, name, image, city, region, latitude, longitude, description,
         (6371 * acos(
            cos(radians(?)) *
            cos(radians(latitude)) *
            cos(radians(longitude) - radians(?)) +
            sin(radians(?)) *
            sin(radians(latitude))
         )) AS distance",
            [$latitude, $longitude, $latitude]
        )
            ->withAvg('ratings', 'rating')
            ->having('distance', '<=', $maxDistance)
            ->orderBy('distance')
            ->get();

        return response()->json($pressings);
    }






    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pressing = Pressing::with([
            'services.items',  // les exceptions ou items spéciaux
            'services.kilos',  // les tarifs au kilo
            'ratings'
        ])
            ->withAvg('ratings', 'rating')
            ->find($id);

        if (!$pressing) {
            return response()->json(['message' => 'Pressing not found'], 404);
        }

        return response()->json($pressing);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
