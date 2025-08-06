<?php
// app\Http\Controllers\Api\DownloadController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use ZipArchive;

class DownloadController extends Controller
{
    public function downloadByEventCode($event_code)
    {
        $eventDirectory = "public/gallery/{$event_code}";

        if (!Storage::exists($eventDirectory)) {
            return $this->errorResponse('Event code directory not found.', 404);
        }

        $qrcodeDirectories = Storage::directories($eventDirectory);
        if (empty($qrcodeDirectories)) {
            return $this->errorResponse('No QR code directories found.', 404);
        }

        $zipFileName = 'gallery_' . $event_code . '.zip';
        $zipFilePath = storage_path("app/{$zipFileName}");

        $zip = new ZipArchive;
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($qrcodeDirectories as $dir) {
                $qrcode = basename($dir);
                $files = Storage::files($dir);
                foreach ($files as $file) {
                    $fileName = basename($file);
                    $zip->addFile(storage_path("app/{$file}"), "{$event_code}/{$qrcode}/{$fileName}");
                }
            }
            $zip->close();
        } else {
            return $this->errorResponse('Failed to create ZIP file.', 500);
        }

        return response()->download($zipFilePath)->deleteFileAfterSend(true);
    }

    public function downloadByQrCode($event_code, $qrcode)
    {
        $dir = "public/gallery/{$event_code}/{$qrcode}";

        if (!Storage::exists($dir)) {
            return $this->errorResponse('QR code directory not found.', 404);
        }

        $files = Storage::files($dir);
        if (empty($files)) {
            return $this->errorResponse('No files found for this QR code.', 404);
        }

        $zipFileName = "{$qrcode}.zip";
        $zipFilePath = storage_path("app/{$zipFileName}");

        $zip = new ZipArchive;
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($files as $file) {
                $fileName = basename($file);
                $zip->addFile(storage_path("app/{$file}"), "{$qrcode}/{$fileName}");
            }
            $zip->close();
        } else {
            return $this->errorResponse('Failed to create ZIP file.', 500);
        }

        return response()->download($zipFilePath)->deleteFileAfterSend(true);
    }

    private function successResponse($data, $message = 'Operation successful.', $statusCode = Response::HTTP_OK)
    {
        return response()->json([
            'status' => 'success',
            'message' => $data ? $message : 'No data found.',
            'exists' => (bool) $data,
            'data' => $data,
        ], $statusCode);
    }

    private function errorResponse($message, $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'exists' => false,
            'data' => null,
        ], $statusCode);
    }
}
