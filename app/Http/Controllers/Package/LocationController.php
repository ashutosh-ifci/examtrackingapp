<?php

namespace App\Http\Controllers\Package;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::all();
        return Inertia::render('Location/Index', [
            'locations' => $locations
        ]);
    }

    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'address' => 'required|string',
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric'
            ]);

            Location::create($validated);

            return redirect()->back()->with('success', 'Location created successfully!');
        } catch (\Exception $e) {
            \Log::error($e);
            return redirect()->back()->withErrors(['error' => 'Failed to save location: ' . $e->getMessage()]);
        }
    }
}
