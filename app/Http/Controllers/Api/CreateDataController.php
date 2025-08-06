<?php
// app\Http\Controllers\Api\CreateDataController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CreateDataController extends Controller
{
    /**
     * Create a new product.
     */
    public function createProduct(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'quantity' => 'required|integer|min:0',
                'status' => 'required|string|in:active,inactive',
            ]);

            $productId = DB::table('products')->insertGetId(array_merge($validatedData, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));

            $product = DB::table('products')->where('id', $productId)->first();

            return $this->successResponse($product, 'Product created successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Error occurred while creating the product.', $e);
        }
    }

    /**
     * Create a new person.
     */
    public function createPerson(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'prefix' => 'nullable|string|max:255',
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'address' => 'nullable|string|max:255',
                'affiliation' => 'nullable|string|max:255',
                'person_type' => 'nullable|string|max:255',
                'person_code' => 'nullable|string|max:255',
                'participated_status' => 'required|string|in:0,1',
                'status' => 'required|string|in:active,inactive',
            ]);

            $personId = DB::table('persons')->insertGetId(array_merge($validatedData, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));

            $person = DB::table('persons')->where('id', $personId)->first();

            return $this->successResponse($person, 'Person created successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Error occurred while creating the person.', $e);
        }
    }

    /**
     * Create a new queue.
     */
    public function createQueue(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'qrcode' => 'required|string|max:255',
                'event_code' => 'required|string|max:255',
                'PARAM_1' => 'nullable|string|max:255',
                'PARAM_2' => 'nullable|string|max:255',
                'PARAM_3' => 'nullable|string|max:255',
                'status' => 'required|string|in:current,expired',
            ]);

            $queueId = DB::table('queues')->insertGetId(array_merge($validatedData, [
                'queue_status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]));

            $queue = DB::table('queues')->where('id', $queueId)->first();

            return $this->successResponse($queue, 'Queue created successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Error occurred while creating the queue.', $e);
        }
    }

    /**
     * Generate a success response.
     */
    private function successResponse($data, $message)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], Response::HTTP_CREATED);
    }

    /**
     * Generate an error response.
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
