<?php
// app\Http\Controllers\Api\MetaController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class MetaController extends Controller
{
    public function postImageToPage(Request $request)
    {
        $request->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png',
            'caption' => 'nullable|string',
        ]);

        try {
            $pageId = env('FB_PAGE_ID');
            $accessToken = env('FB_PAGE_ACCESS_TOKEN');
            $caption = $request->input('caption', '');
            $imagePath = $request->file('image')->getRealPath();
            $filename = $request->file('image')->getClientOriginalName();

            $response = Http::attach(
                'source', file_get_contents($imagePath), $filename
            )->post("https://graph.facebook.com/v23.0/{$pageId}/photos", [
                'caption' => $caption,
                'published' => 'true',
                'access_token' => $accessToken,
            ]);

            return response()->json([
                'status' => $response->status(),
                'response' => $response->json(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to post image to Facebook',
                'details' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
