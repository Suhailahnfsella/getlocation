<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function cekOngkir(Request $request)
    {
        $latUser = $request->lat;
        $lngUser = $request->lng;

        // Lokasi UNEJ
        // $latToko = -8.165019522609617;
        // $lngToko = 113.71639154122823;

        // Lokasi Jember Mini Zoo
        $latToko = -8.19008803837192;
        $lngToko = 113.64833457735715;

        $jarak = $this->haversine($latUser, $lngUser, $latToko, $lngToko);

        $ongkir = $this->hitungOngkir($jarak);

        return response()->json([
            'jarak_km' => round($jarak, 2),
            'ongkir' => $ongkir,
        ]);
    }

    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $R = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $R * $c;
    }

    private function hitungOngkir($jarakKm)
    {
        $tarifPerKm = 3000;
        $minimum = 5000;

        if ($jarakKm <= 1) {
            return 0; // gratis ongkir < 1km
        }

        $ongkir = $jarakKm * $tarifPerKm;

        // Pembulatan ke kelipatan 500 (opsional)
        $ongkir = round($ongkir / 500) * 500;

        return max($minimum, $ongkir);
    }

}
