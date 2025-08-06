<?php
// ZzZ
// app\Http\Controllers\Api\MailController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

class MailController extends Controller
{
    public function sendTestMail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required|string',
            'message' => 'required|string',
        ]);

        $data = [
            'name' => $request->input('name'),
            'message' => $request->input('message')
        ];

        Mail::to($request->input('email'))->send(new TestMail($data));

        return response()->json([
            'status' => 'success',
            'message' => 'Email sent successfully!'
        ]);
    }
}
