<?php

namespace App\Http\Controllers\Package;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Route;
use App\Models\RouteWaypoint;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::with(['sourceLocation', 'destinationLocation'])->get();
        return Inertia::render('Route/Index', [
            'routes' => $routes
        ]);
    }

    public function waypoints($routeId)
    {
        $route = Route::with(['sourceLocation', 'destinationLocation', 'waypoints.location'])->find($routeId);

        // get already used location Ids
        $alreadyAddedWaypoints = $route->waypoints->pluck('location_id')->toArray();
        $excludedLocationIds = array_merge(
            [$route->source_location_id, $route->destination_location_id],
            $alreadyAddedWaypoints
        );

        // do not show route source , destination & already added waypoints to avoid confusion
        $availableLocations = Location::whereNotIn('id', $excludedLocationIds)->get();

        return Inertia::render('Route/Waypoint', [
            'route' => $route,
            'availableLocations' => $availableLocations
        ]);
    }

    public function storeWaypoints(Request $request, $routeId)
    {
        $validated = $request->validate([
            'location_id' => 'required|exists:locations,id',
            'sequence_order' => 'required|integer|min:1',
            'estimated_arrival_time' => 'required|integer|min:0'
        ]);

        RouteWaypoint::create([
            'route_id' => $routeId,
            'location_id' => $validated['location_id'],
            'sequence_order' => $validated['sequence_order'],
            'estimated_arrival_time' => $validated['estimated_arrival_time']
        ]);

        return redirect()->back()->with('success', 'Waypoint added successfully');
    }

    public function deleteWaypoint($waypointId)
    {
        RouteWaypoint::findOrFail($waypointId)->delete();
        return redirect()->back()->with('success', 'Waypoint removed successfully');
    }
}
