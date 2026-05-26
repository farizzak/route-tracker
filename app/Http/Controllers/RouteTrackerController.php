<?php

namespace App\Http\Controllers;

use App\Models\TravelRoute;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RouteTrackerController extends Controller
{
    public function index(): View
    {
        return view('route-tracker.index');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'route_name' => ['nullable', 'string', 'max:120'],
            'total_distance_km' => ['required', 'numeric', 'min:0'],
            'locations' => ['required', 'array', 'min:2'],
            'locations.*.lat' => ['required', 'numeric', 'between:-90,90'],
            'locations.*.lng' => ['required', 'numeric', 'between:-180,180'],
            'locations.*.address' => ['nullable', 'string', 'max:255'],
            'segments' => ['required', 'array', 'min:1'],
            'segments.*.from' => ['required', 'string', 'max:255'],
            'segments.*.to' => ['required', 'string', 'max:255'],
            'segments.*.distance_km' => ['required', 'numeric', 'min:0'],
        ]);

        $route = TravelRoute::create([
            'route_name' => $validated['route_name'] ?? null,
            'total_distance_km' => round((float) $validated['total_distance_km'], 3),
            'locations' => $validated['locations'],
            'segments' => $validated['segments'],
        ]);

        return response()->json([
            'message' => 'Rute berhasil disimpan.',
            'id' => $route->id,
        ]);
    }
}
