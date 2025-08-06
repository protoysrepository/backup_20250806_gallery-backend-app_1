<?php
// app\Http\Controllers\Api\UploadController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class UploadController extends Controller
{
    public function uploadGallery(Request $request)
    {
        try {
            $request->validate([
                'qrcode' => 'required|string',
                'username' => 'required|string',
                'event_type' => 'required|string',
                'event_code' => 'required|string',
                'station_code' => 'required|string',
                'camera_mode' => 'required|string',
                'files.*' => 'required|file|mimes:jpeg,png,jpg,mp4',
            ]);

            $qrcode = $request->input('qrcode');
            $username = $request->input('username');
            $eventType = $request->input('event_type');
            $eventCode = $request->input('event_code');
            $stationCode = $request->input('station_code');
            $cameraMode = $request->input('camera_mode');
            $status = 'current';

            if (!$request->hasFile('files')) {
                return $this->errorResponse('No files found in the request.', new \Exception('No files uploaded'), Response::HTTP_BAD_REQUEST);
            }

            $galleryEntries = collect();

            foreach ($request->file('files') as $file) {
                $originalName = $file->getClientOriginalName();
                $directory = "public/gallery/{$eventCode}/{$qrcode}";
                $path = storage_path('app/' . $directory);

                if (!File::exists($path)) {
                    File::makeDirectory($path, 0777, true, true);
                } elseif (!File::isWritable($path)) {
                    File::chmod($path, 0777);
                }

                $fileSizeInKB = $file->getSize() / 1024;
                $file_size = round($fileSizeInKB, 4);

                $file->storeAs($directory, $originalName);

                $existingGallery = DB::table('gallery')
                    ->where('qrcode', $qrcode)
                    ->where('file_name', $originalName)
                    ->first();

                $galleryData = [
                    'qrcode' => $qrcode,
                    'file_name' => $originalName,
                    'event_type' => $eventType,
                    'event_code' => $eventCode,
                    'station_code' => $stationCode,
                    'camera_mode' => $cameraMode,
                    'file_size' => $file_size,
                    'username' => $username,
                    'status' => $status,
                ];

                if ($existingGallery) {
                    DB::table('gallery')
                        ->where('qrcode', $qrcode)
                        ->where('file_name', $originalName)
                        ->update($galleryData);
                } else {
                    DB::table('gallery')->insert($galleryData);
                }

                $galleryEntries->push((object) $galleryData);
            }

            return $this->successResponse($galleryEntries, 'Files uploaded and gallery entries created/updated successfully.', Response::HTTP_CREATED);
        } catch (\Exception $e) {
            \Log::error($e);
            return $this->errorResponse('Error occurred while processing the request.', $e);
        }
    }

    /**
     * Success response format
     */
    private function successResponse($data, $message, $statusCode = Response::HTTP_OK)
    {
        return response()->json([
            'status' => 'success',
            'message' => $data->isNotEmpty() ? $message : 'No data found.',
            'exists' => $data->isNotEmpty(),
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Error response format
     */
    private function errorResponse($message, $exception, $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'details' => $exception->getMessage(),
        ], $statusCode);
    }
}
