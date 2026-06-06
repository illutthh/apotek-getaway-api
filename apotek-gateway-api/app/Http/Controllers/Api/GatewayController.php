<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GatewayController extends Controller
{
    // 7. Logging Sederhana mencatat method dan endpoint
    private function logRequest(Request $request)
    {
        Log::info("Gateway Access - Method: " . $request->method() . " | Endpoint: " . $request->fullUrl());
    }

    // 7. Meneruskan request ke proses utama yang sudah ada
    public function handleMedicines(Request $request)
    {
        $this->logRequest($request);
        $medicineController = app(MedicineController::class);

        if ($request->isMethod('get')) {
            return $medicineController->index();
        }

        return $medicineController->store($request);
    }

    public function profile(Request $request)
    {
        $this->logRequest($request);
        return app(AuthController::class)->profile();
    }

    // 8. Integrasi API Pihak Ketiga (Mengecek cuaca terkini lokasi apotek/gudang)
    public function getExternalWeather(Request $request)
    {
        $this->logRequest($request);

        // Konsumsi API Publik Cuaca Terbuka secara sinkronus
        $response = Http::get('https://api.openmeteo.com/v1/forecast', [
            'latitude' => -7.98, // Koordinat Kota Malang
            'longitude' => 112.63,
            'current_weather' => true
        ]);

        if ($response->failed()) {
            return response()->json([
                'message' => 'Gagal terhubung dengan layanan API pihak ketiga'
            ], 502);
        }

        return response()->json([
            'message' => 'Gateway berhasil mengintegrasikan API eksternal',
            'lokasi_gudang' => 'Malang, Indonesia',
            'kondisi_lingkungan' => $response->json('current_weather')
        ], 200);
    }
}