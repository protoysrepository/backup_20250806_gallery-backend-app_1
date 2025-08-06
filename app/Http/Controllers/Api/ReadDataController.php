<?php
// app\Http\Controllers\Api\ReadDataController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ReadDataController extends Controller
{
    /**
     * Get products by status.
     *
     * @param string $status
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProductByStatus($status)
    {
        try {
            DB::enableQueryLog();
            Log::info("Fetching products by status:", ['status' => $status]);

            $products = DB::table('products')->where('status', $status)->get();
            Log::info("SQL Query:", DB::getQueryLog());

            return $this->successResponse($products, 'Products');
        } catch (\Exception $e) {
            Log::error("Error in getProductByStatus:", ['error' => $e->getMessage()]);
            return $this->errorResponse('Error processing request.', $e);
        }
    }

    /**
     * Get persons by status.
     *
     * @param string $status
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPersonByStatus($status)
    {
        try {
            DB::enableQueryLog();
            Log::info("Fetching persons by status:", ['status' => $status]);

            $persons = DB::table('persons')->where('status', $status)->get();
            Log::info("SQL Query:", DB::getQueryLog());

            return $this->successResponse($persons, 'Persons');
        } catch (\Exception $e) {
            Log::error("Error in getPersonByStatus:", ['error' => $e->getMessage()]);
            return $this->errorResponse('Error processing request.', $e);
        }
    }

    /**
     * Get gallery data by event code.
     */
    public function getGalleryByEventCode($event_code)
    {
        try {
            DB::enableQueryLog();
            Log::info("Fetching gallery by event_code:", ['event_code' => $event_code]);

            $gallery = DB::table('gallery')->where('event_code', $event_code)->get();
            Log::info("SQL Query:", DB::getQueryLog());

            return $this->successResponse($gallery, 'Gallery');
        } catch (\Exception $e) {
            Log::error("Error in getGalleryByEventCode:", ['error' => $e->getMessage()]);
            return $this->errorResponse('Error processing gallery request.', $e);
        }
    }

    /**
     * Get gallery data by event code and qrcode.
     */
    public function getGalleryByEventCodeAndQrcode($event_code, $qrcode)
    {
        try {
            DB::enableQueryLog();
            Log::info("Fetching gallery by event_code and qrcode:", ['event_code' => $event_code, 'qrcode' => $qrcode]);

            $gallery = DB::table('gallery')
                ->where('event_code', $event_code)
                ->where('qrcode', $qrcode)
                ->get();
            Log::info("SQL Query:", DB::getQueryLog());

            return $this->successResponse($gallery, 'Gallery');
        } catch (\Exception $e) {
            Log::error("Error in getGalleryByEventCodeAndQrcode:", ['error' => $e->getMessage()]);
            return $this->errorResponse('Error processing gallery request.', $e);
        }
    }

    /**
     * Generate a success response.
     *
     * @param mixed $data
     * @param string $type
     * @return \Illuminate\Http\JsonResponse
     */
    private function successResponse($data, $type)
    {
        return response()->json([
            'status' => 'success',
            'message' => $data->isNotEmpty() ? "$type found." : "$type not found.",
            'exists' => $data->isNotEmpty(),
            'data' => $data,
        ], Response::HTTP_OK);
    }

    /**
     * Generate an error response.
     *
     * @param string $message
     * @param \Exception $exception
     * @return \Illuminate\Http\JsonResponse
     */
    private function errorResponse($message, $exception)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'details' => $exception->getMessage(),
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
