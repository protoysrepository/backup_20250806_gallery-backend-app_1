<?php
// app\Http\Controllers\Api\AddressThailandController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressThailandController extends Controller
{
    public function getProvinces()
    {
        $provinces = DB::table('tambons')->select('province')->distinct()->pluck('province');
        return response()->json([
            "status" => "success",
            "message" => "Provinces retrieved successfully.",
            "data" => $provinces
        ], 200);
    }

    public function getAmphoes(Request $request)
    {
        $province = $request->query('province');
        if (!$province) {
            return $this->errorResponse("Invalid or missing province name.");
        }

        $amphoes = DB::table('tambons')
            ->where('province', $province)
            ->select('amphoe')
            ->distinct()
            ->pluck('amphoe');

        return $this->successResponse("Amphoes retrieved successfully.", $amphoes);
    }

    public function getTambons(Request $request)
    {
        $province = $request->query('province');
        $amphoe = $request->query('amphoe');
        if (!$province || !$amphoe) {
            return $this->errorResponse("Invalid or missing province/amphoe name.");
        }

        $tambons = DB::table('tambons')
            ->where('province', $province)
            ->where('amphoe', $amphoe)
            ->select('tambon')
            ->distinct()
            ->pluck('tambon');

        return $this->successResponse("Tambons retrieved successfully.", $tambons);
    }

    public function getZipcode(Request $request)
    {
        $province = $request->query('province');
        $amphoe = $request->query('amphoe');
        $tambon = $request->query('tambon');
        if (!$province || !$amphoe || !$tambon) {
            return $this->errorResponse("Invalid or missing province, amphoe, or tambon name.");
        }

        $zipcodes = DB::table('tambons')
            ->where('province', $province)
            ->where('amphoe', $amphoe)
            ->where('tambon', $tambon)
            ->select('zipcode')
            ->distinct()
            ->pluck('zipcode');

        return $this->successResponse("Zipcode retrieved successfully.", $zipcodes);
    }

    private function successResponse(string $message, $data)
    {
        return response()->json([
            "status" => "success",
            "message" => $message,
            "data" => $data ?: []
        ], 200);
    }

    private function errorResponse(string $message)
    {
        return response()->json([
            "status" => "error",
            "message" => $message,
            "data" => []
        ], 400);
    }
}
