<?php
// app\Http\Controllers\Api\CheckDataController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckDataController extends Controller
{
    /**
     * Check products by status.
     *
     * @param  string  $status
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkProductByStatus($status)
    {
        try {
            DB::enableQueryLog();
            Log::info("Checking products by status:", ['status' => $status]);

            $products = DB::table('products')->where('status', $status)->get();
            Log::info("SQL Query:", DB::getQueryLog());

            return $this->successResponse($products, 'Products');
        } catch (\Exception $e) {
            Log::error("Error in checkProductsByStatus:", ['error' => $e->getMessage()]);
            return $this->errorResponse('Error processing request.', $e);
        }
    }

    /**
     * Check persons by status.
     *
     * @param  string  $status
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkPersonByStatus($status)
    {
        try {
            DB::enableQueryLog();
            Log::info("Checking persons by status:", ['status' => $status]);

            $persons = DB::table('persons')->where('status', $status)->get();
            Log::info("SQL Query:", DB::getQueryLog());

            return $this->successResponse($persons, 'Persons');
        } catch (\Exception $e) {
            Log::error("Error in checkPersonByStatus:", ['error' => $e->getMessage()]);
            return $this->errorResponse('Error processing request.', $e);
        }
    }

    /**
     * Generate a success response.
     *
     * @param  mixed  $data
     * @param  string  $type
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
     * @param  string  $message
     * @param  \Exception  $exception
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
