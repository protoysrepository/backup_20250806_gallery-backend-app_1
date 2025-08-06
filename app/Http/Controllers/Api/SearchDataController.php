<?php
// app\Http\Controllers\Api\SearchDataController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class SearchDataController extends Controller
{
    /**
     * Search products by exact name.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchProductByName(Request $request)
    {
        try {
            // Validate the request to ensure 'name' is present
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
            ]);

            $name = $validatedData['name'];

            DB::enableQueryLog();
            Log::info("Searching products by exact name:", ['name' => $name]);

            // Exact match search
            $products = DB::table('products')
                ->where('name', '=', $name)
                ->get();
            Log::info("SQL Query:", DB::getQueryLog());

            return $this->successResponse($products, 'Products');
        } catch (\Exception $e) {
            Log::error("Error in searchProductByName:", ['error' => $e->getMessage()]);
            return $this->errorResponse('Error processing request.', $e);
        }
    }

    /**
     * Search persons by exact name.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchPersonByName(Request $request)
    {
        try {
            // Validate the request to ensure 'name' is present
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
            ]);

            $name = $validatedData['name'];

            DB::enableQueryLog();
            Log::info("Searching persons by exact name:", ['name' => $name]);

            // Exact match search
            $persons = DB::table('persons')
                ->where('name', '=', $name)
                ->get();
            Log::info("SQL Query:", DB::getQueryLog());

            return $this->successResponse($persons, 'Persons');
        } catch (\Exception $e) {
            Log::error("Error in searchPersonByName:", ['error' => $e->getMessage()]);
            return $this->errorResponse('Error processing request.', $e);
        }
    }

    /**
     * Search persons by exact phone number.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchPersonByPhone(Request $request)
    {
        try {
            // Validate the request to ensure 'phone' is present
            $validatedData = $request->validate([
                'phone' => 'required|string|max:255',
            ]);

            $phone = $validatedData['phone'];

            DB::enableQueryLog();
            Log::info("Searching persons by exact phone:", ['phone' => $phone]);

            // Exact match search
            $persons = DB::table('persons')
                ->where('phone', '=', $phone)
                ->get();
            Log::info("SQL Query:", DB::getQueryLog());

            return $this->successResponse($persons, 'Persons');
        } catch (\Exception $e) {
            Log::error("Error in searchPersonByPhone:", ['error' => $e->getMessage()]);
            return $this->errorResponse('Error processing request.', $e);
        }
    }

    public function searchOldestPendingQueue(Request $request)
    {
        try {
            DB::enableQueryLog();
            Log::info("Searching for oldest pending queue...");

            $queue = DB::table('queues')
                ->where('queue_status', 'pending')
                ->orderBy('created_at', 'asc')
                ->first();

            Log::info("SQL:", DB::getQueryLog());

            return response()->json([
                'status' => 'success',
                'message' => $queue ? 'Oldest pending queue found.' : 'No pending queue found.',
                'exists' => $queue ? true : false,
                'data' => $queue,
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            Log::error("Error in searchOldestPendingQueue: " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Error occurred while searching the pending queue.',
                'details' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function searchQueueById($id)
    {
        try {
            DB::enableQueryLog();
            Log::info("Searching queue by ID:", ['id' => $id]);

            $queue = DB::table('queues')->where('id', $id)->first();

            Log::info("SQL Query:", DB::getQueryLog());

            return response()->json([
                'status' => 'success',
                'message' => $queue ? 'Queue found.' : 'Queue not found.',
                'exists' => (bool) $queue,
                'data' => $queue,
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            Log::error("Error in searchQueueById:", ['error' => $e->getMessage()]);

            return $this->errorResponse('Error occurred while searching queue by ID.', $e);
        }
    }

    public function searchQueueByEventCodeAndQrcode(Request $request)
    {
        try {
            $validated = $request->validate([
                'event_code' => 'required|string|max:255',
                'qrcode' => 'required|string|max:255',
            ]);

            DB::enableQueryLog();
            Log::info("Searching queue by event_code and qrcode", $validated);

            $queues = DB::table('queues')
                ->where('event_code', $validated['event_code'])
                ->where('qrcode', $validated['qrcode'])
                ->get();

            Log::info("SQL:", DB::getQueryLog());

            return $this->successResponse($queues, 'Queue');
        } catch (\Exception $e) {
            return $this->errorResponse('Error occurred while searching queue.', $e);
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
