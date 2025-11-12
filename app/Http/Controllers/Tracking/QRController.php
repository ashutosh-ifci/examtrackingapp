<?php

namespace App\Http\Controllers\Tracking;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageTracking;
use Illuminate\Http\Request;
use Inertia\Inertia;
use DB;

class QRController extends Controller
{
    public function QRScanIndex()
    {
        return Inertia::render('Scanner/Scanner');
    }

    public function processQrCode(Request $request)
    {
        // return $request->all();

        $validated = $request->validate([
            'trackingNumber' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'locationCoords' => 'required',
            'scannedAt' => 'required',
            'rawCode' => 'required'
        ]);

        try {
            $package = Package::where('tracking_number', $validated['trackingNumber'])->first();
            if (!$package) {
                return redirect()->back()->withErrors(['error' => 'Package not found']);
            }

            $nearestLocation = DB::select(
                'select * from find_nearest_hub_from_coords(?,?,?) LIMIT 1',
                [
                    $validated['latitude'],
                    $validated['longitude'],
                    1
                ]
            );

            $locationId = null;
            $locationName = 'Unknown Location';

            if (!empty($nearestLocation)) {
                $locationId = $nearestLocation[0]->id;
                $locationName = $nearestLocation[0]->name;
            } else {
                \Log::warning("No location found within 100m radius", [
                    'coords' => $validated['locationCoords'],
                    'tracking_number' => $validated['trackingNumber']
                ]);
            }

            PackageTracking::create([
                'package_id' => $package->id,
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'location_id' => $locationId
            ]);
            // return response()->json([
            //     'success' => true,
            //     'message' => "Package scanned at {$locationName}"
            // ]);
            return redirect()->back()->with('success', "Package scanned at {$locationName}");
        } catch (\Exception $e) {
            \Log::error('QR scan processing failed', [
                'error' => $e->getMessage(),
                'tracking_number' => $validated['trackingNumber']
            ]);
            // return response()->json(['error' => 'Scan processing failed'], 500);
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
