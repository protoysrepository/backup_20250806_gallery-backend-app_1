<?php
// app\Http\Controllers\Api\UpdateDataController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class UpdateDataController extends Controller
{
    // === PRODUCTS ===

    public function updateProductStatusById(Request $request, $id)
    {
        return $this->updateStatus($request, $id, 'products', 'Product');
    }

    // === PERSONS ===

    public function updatePersonStatusById(Request $request, $id)
    {
        return $this->updateStatus($request, $id, 'persons', 'Person');
    }

    public function updatePersonParticipatedStatusById(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'participated_status' => 'required|string|in:0,1',
            ]);

            $person = DB::table('persons')->where('id', $id)->first();
            if (!$person) {
                return $this->errorResponse("Person not found.", null, 404);
            }

            DB::table('persons')->where('id', $id)->update([
                'participated_status' => $validatedData['participated_status'],
                'updated_at' => now(),
            ]);

            $updatedPerson = DB::table('persons')->where('id', $id)->first();
            return $this->successResponse($updatedPerson, "Person participated status updated successfully.");
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->errorResponse('Validation failed.', $e, 422);
        } catch (\Exception $e) {
            Log::error("Error updating person participated status: " . $e->getMessage());
            return $this->errorResponse("An error occurred while updating the person's participated status.", $e);
        }
    }

    public function updatePersonFullById(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'prefix' => 'nullable|string|max:255',
                'name' => 'nullable|string|max:255',
                'phone' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255', // ✅ Email added here
                'address' => 'nullable|string|max:255',
                'affiliation' => 'nullable|string|max:255',
                'person_type' => 'nullable|string|max:255',
                'person_code' => 'nullable|string|max:255',
                'participated_status' => 'nullable|in:0,1',
                'status' => 'nullable|in:active,inactive',
            ]);

            $person = DB::table('persons')->where('id', $id)->first();
            if (!$person) {
                return $this->errorResponse("Person not found.", null, 404);
            }

            DB::table('persons')->where('id', $id)->update([
                ...$validated,
                'updated_at' => now(),
            ]);

            $updatedPerson = DB::table('persons')->where('id', $id)->first();
            return $this->successResponse($updatedPerson, "Person fully updated.");
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->errorResponse('Validation failed.', $e, 422);
        } catch (\Exception $e) {
            Log::error("Error updating full person data: " . $e->getMessage());
            return $this->errorResponse('An error occurred while updating the person.', $e);
        }
    }

    // === QUEUES ===

    public function updateQueueQueueStatusById(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'queue_status' => 'required|string|in:pending,success,error',
            ]);

            $queue = DB::table('queues')->where('id', $id)->first();
            if (!$queue) {
                return $this->errorResponse('Queue not found.', null, 404);
            }

            DB::table('queues')->where('id', $id)->update([
                'queue_status' => $validated['queue_status'],
                'updated_at' => now(),
            ]);

            $updatedQueue = DB::table('queues')->where('id', $id)->first();
            return $this->successResponse($updatedQueue, 'Queue status updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->errorResponse('Validation failed.', $e, 422);
        } catch (\Exception $e) {
            Log::error("Error updating queue status: " . $e->getMessage());
            return $this->errorResponse('An error occurred while updating the queue.', $e);
        }
    }

    public function updateQueueQueueStatusByEventQrcode(Request $request)
    {
        try {
            $validated = $request->validate([
                'event_code'    => 'required|string|max:255',
                'qrcode'        => 'required|string|max:255',
                'queue_status'  => 'required|string|in:pending,success,error',
            ]);

            $queue = DB::table('queues')
                ->where('event_code', $validated['event_code'])
                ->where('qrcode', $validated['qrcode'])
                ->first();

            if (!$queue) {
                return $this->errorResponse('Queue not found for provided event_code and qrcode.', null, 404);
            }

            DB::table('queues')
                ->where('event_code', $validated['event_code'])
                ->where('qrcode', $validated['qrcode'])
                ->update([
                    'queue_status' => $validated['queue_status'],
                    'updated_at' => now(),
                ]);

            $updatedQueue = DB::table('queues')
                ->where('event_code', $validated['event_code'])
                ->where('qrcode', $validated['qrcode'])
                ->first();

            return $this->successResponse($updatedQueue, 'Queue status updated successfully by event_code and qrcode.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->errorResponse('Validation failed.', $e, 422);
        } catch (\Exception $e) {
            Log::error("Error updating queue status by event_code and qrcode: " . $e->getMessage());
            return $this->errorResponse('An error occurred while updating the queue.', $e);
        }
    }

    // === SHARED ===

    private function updateStatus(Request $request, $id, $table, $entityName)
    {
        try {
            $validatedData = $request->validate([
                'status' => 'required|string|in:active,inactive',
            ]);

            $entity = DB::table($table)->where('id', $id)->first();
            if (!$entity) {
                return $this->errorResponse("$entityName not found.", null, 404);
            }

            DB::table($table)->where('id', $id)->update([
                'status' => $validatedData['status'],
                'updated_at' => now(),
            ]);

            $updatedEntity = DB::table($table)->where('id', $id)->first();
            return $this->successResponse($updatedEntity, "$entityName status updated successfully.");
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->errorResponse('Validation failed.', $e, 422);
        } catch (\Exception $e) {
            Log::error("Error updating $entityName status: " . $e->getMessage());
            return $this->errorResponse("An error occurred while updating the $entityName status.", $e);
        }
    }

    private function successResponse($data, $message)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], Response::HTTP_OK);
    }

    private function errorResponse($message, $exception = null, $status = Response::HTTP_INTERNAL_SERVER_ERROR)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'details' => $exception ? $exception->getMessage() : null,
        ], $status);
    }
}
