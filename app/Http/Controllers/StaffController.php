<?php
// ZzZ
// app\Http\Controllers\StaffController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function action()
    {
        return response()->json(['message' => 'Staff action performed']);
    }
}
