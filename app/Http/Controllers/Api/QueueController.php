<?php
// app\Http\Controllers\Api\QueueController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class QueueController extends Controller
{
    /**
     * Get all queue entries (optional filter by status).
     */
    public function index(Request $request)
    {
        try {
            $status = $request->query('status'); // optional query param
            $queues = DB::table('queue')
                ->when($status, fn($q) => $q->where('status', $status))
                ->get();

            return $this->successResponse($queues, 'Queues');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve queues.', $e);
        }
    }

    /**
     * Create a new queue entry.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'qrcode' => 'required|string|max:255',
                'event_code' => 'required|string|max:255',
                'queue_status' => 'required|string|in:pending,success,error',
                'PARAM_1' => 'nullable|string|max:255',
                'PARAM_2' => 'nullable|string|max:255',
                'PARAM_3' => 'nullable|string|max:255',
                'status' => 'required|string|in:current,expired',
            ]);

            $queueId = DB::table('queue')->insertGetId(array_merge($validatedData, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));

            $queue = DB::table('queue')->where('id', $queueId)->first();
            return $this->successResponse($queue, 'Queue created successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create queue.', $e);
        }
    }

    /**
     * Get a specific queue entry by ID.
     */
    public function show($id)
    {
        try {
            $queue = DB::table('queue')->where('id', $id)->first();
            return $queue
                ? $this->successResponse($queue, 'Queue')
                : $this->errorResponse('Queue not found.', new \Exception());
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve queue.', $e);
        }
    }

    /**
     * Update a queue entry by ID.
     */
    public function update(Request $request, $id)
    {
        try {
            $existing = DB::table('queue')->where('id', $id)->first();
            if (!$existing) return $this->errorResponse('Queue not found.', new \Exception());

            $validatedData = $request->validate([
                'qrcode' => 'nullable|string|max:255',
                'event_code' => 'nullable|string|max:255',
                'queue_status' => 'nullable|string|in:pending,success,error',
                'PARAM_1' => 'nullable|string|max:255',
                'PARAM_2' => 'nullable|string|max:255',
                'PARAM_3' => 'nullable|string|max:255',
                'status' => 'nullable|string|in:current,expired',
            ]);

            DB::table('queue')->where('id', $id)->update(array_merge($validatedData, [
                'updated_at' => now()
            ]));

            $updated = DB::table('queue')->where('id', $id)->first();
            return $this->successResponse($updated, 'Queue updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update queue.', $e);
        }
    }

    /**
     * Delete a queue entry by ID.
     */
    public function destroy($id)
    {
        try {
            $existing = DB::table('queue')->where('id', $id)->first();
            if (!$existing) return $this->errorResponse('Queue not found.', new \Exception());

            DB::table('queue')->where('id', $id)->delete();
            return $this->successResponse(null, 'Queue deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete queue.', $e);
        }
    }

    /**
     * Standard success response.
     */
    private function successResponse($data, $message)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], Response::HTTP_OK);
    }

    /**
     * Standard error response.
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
