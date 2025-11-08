<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    public function index()
    {
        return view('qrcode');
    }

    public function generate(Request $request)
    {
        try {
            if (!$request->hasFile('image')) {
                return response()->json(['error' => 'No image file provided'], 400);
            }

            $image = $request->file('image');
            $base64 = 'data:' . $image->getMimeType() . ';base64,' . base64_encode(file_get_contents($image));
            
            $qrCode = QrCode::format('png')->size(300)->generate($base64);
            
            return response()->json([
                'success' => true,
                'qr_code' => 'data:image/png;base64,' . base64_encode($qrCode)
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
