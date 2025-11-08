<?php

namespace App\Http\Controllers\Package;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageStatus;
use App\Models\Route;
use Inertia\Inertia;
use DB;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('status')->get();
        $routes = Route::all();
        $trackPackageRoute = to_route('package.managePackage.trackPackage');

        return Inertia::render('Package/Index', [
            'packages' => $packages,
            'routes' => $routes,
            'trackPackageRoute' => $trackPackageRoute
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tracking_number' => 'required|string|min:1|max:20|unique:packages,tracking_number',
            'route_id' => 'required|integer|exists:routes,id'
        ]);

        try {

            $statusId = PackageStatus::where('display_order', '1')->first()->id;

            Package::create([
                'tracking_number' => $validated['tracking_number'],
                'route_id' => $validated['route_id'],
                'status_id' => $statusId
            ]);

            return redirect()->back()->with('success', 'Package created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors('error', $e->getMessage());
        }
    }

    public function trackPackage(Request $request)
    {
        $searchQuery = $request->tracking_number ?? '';
        $results = [];

        if ($request->isMethod('post') && $searchQuery) {
            $results = DB::select(
                'select * from track_package_by_tracking_number(?)',
                [$searchQuery]
            );
        }

        return Inertia::render('Package/TrackPackage', [
            'searchQuery' => $searchQuery,
            'results' => $results
        ]);
    }
}
