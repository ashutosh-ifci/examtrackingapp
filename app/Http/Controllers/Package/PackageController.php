<?php

namespace App\Http\Controllers\Package;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageStatus;
use App\Models\Route;
use Inertia\Inertia;
use DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('status')->get([
            'packages.id',
            'packages.tracking_number',
            'packages.route_id',
            'packages.status_id',
            'packages.created_at'
        ]);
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

            $qrCodeBlob = QrCode::format('svg')->size(300)->generate($validated['tracking_number']);

            Package::create([
                'tracking_number' => $validated['tracking_number'],
                'route_id' => $validated['route_id'],
                'status_id' => $statusId,
                'qr_code' => $qrCodeBlob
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

    public function generateQrCode($id)
    {
        try {
            $package = Package::findOrFail($id);

            $qrCodeData = is_resource($package->qr_code)
                ? stream_get_contents($package->qr_code)
                : $package->qr_code;

            return response($qrCodeData)->header('Content-Type', 'image/svg+xml');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function generateQrCodeDownload($id)
    {
        try {
            $package = Package::findOrFail($id);
            $qrCode = QrCode::format('svg')
                ->size(300)
                ->generate($package->tracking_number);

            return response($qrCode)
                ->header('Content-Type', 'image/svg+xml')
                ->header('Content-Disposition', 'attachment; filename="qr-code-' . $package->tracking_number . '.svg"');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
