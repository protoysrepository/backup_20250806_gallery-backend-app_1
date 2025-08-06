<?php
// app\Http\Controllers\Api\GalleryController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class GalleryController extends Controller
{
    /**
     * Get all gallery items with optional filters.
     */
    public function index(Request $request)
    {
        try {
            $status = $request->input('status');
            $eventType = $request->input('event_type');
            $eventCode = $request->input('event_code');

            $gallery = DB::table('gallery')
                ->when($status, fn($query) => $query->where('status', $status))
                ->when($eventType, fn($query) => $query->where('event_type', $eventType))
                ->when($eventCode, fn($query) => $query->where('event_code', $eventCode))
                ->get();

            return $this->successResponse($gallery, 'Gallery items retrieved');
        } catch (\Exception $e) {
            return $this->errorResponse('Error retrieving gallery items.', $e);
        }
    }

    /**
     * Get specific gallery item by ID.
     */
    public function show($id)
    {
        try {
            $item = DB::table('gallery')->where('id', $id)->first();
            return $item ? $this->successResponse($item, 'Gallery item found')
                         : $this->errorResponse('Gallery item not found.', new \Exception());
        } catch (\Exception $e) {
            return $this->errorResponse('Error retrieving gallery item.', $e);
        }
    }

    /**
     * Store new gallery item.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'qrcode' => 'required|string|max:255',
                'file_name' => 'required|string|max:255',
                'event_type' => 'required|in:temporary,permanent',
                'event_code' => 'required|string|max:255',
                'station_code' => 'required|string|max:255',
                'camera_mode' => 'required|string|max:255',
                'file_size' => 'required|numeric|min:0',
                'username' => 'required|string|max:255',
                'status' => 'required|in:current,expired'
            ]);

            $id = DB::table('gallery')->insertGetId(array_merge($validated, [
                'created_at' => now(),
                'updated_at' => now()
            ]));

            $item = DB::table('gallery')->where('id', $id)->first();
            return $this->successResponse($item, 'Gallery item created');
        } catch (\Exception $e) {
            return $this->errorResponse('Error creating gallery item.', $e);
        }
    }

    /**
     * Update a gallery item.
     */
    public function update(Request $request, $id)
    {
        try {
            $existing = DB::table('gallery')->where('id', $id)->first();
            if (!$existing) return $this->errorResponse('Gallery item not found.', new \Exception());

            $validated = $request->validate([
                'qrcode' => 'sometimes|required|string|max:255',
                'file_name' => 'sometimes|required|string|max:255',
                'event_type' => 'sometimes|required|in:temporary,permanent',
                'event_code' => 'sometimes|required|string|max:255',
                'station_code' => 'sometimes|required|string|max:255',
                'camera_mode' => 'sometimes|required|string|max:255',
                'file_size' => 'sometimes|required|numeric|min:0',
                'username' => 'sometimes|required|string|max:255',
                'status' => 'sometimes|required|in:current,expired'
            ]);

            DB::table('gallery')->where('id', $id)->update(array_merge($validated, ['updated_at' => now()]));
            $item = DB::table('gallery')->where('id', $id)->first();

            return $this->successResponse($item, 'Gallery item updated');
        } catch (\Exception $e) {
            return $this->errorResponse('Error updating gallery item.', $e);
        }
    }

    /**
     * Delete a gallery item.
     */
    public function destroy($id)
    {
        try {
            $existing = DB::table('gallery')->where('id', $id)->first();
            if (!$existing) return $this->errorResponse('Gallery item not found.', new \Exception());

            DB::table('gallery')->where('id', $id)->delete();
            return $this->successResponse(null, 'Gallery item deleted');
        } catch (\Exception $e) {
            return $this->errorResponse('Error deleting gallery item.', $e);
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

    private function errorResponse($message, $exception)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'details' => $exception->getMessage(),
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
