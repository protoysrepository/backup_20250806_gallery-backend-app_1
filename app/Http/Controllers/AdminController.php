<?php
//ZzZ
// app\Http\Controllers\AdminController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function action()
    {
        return response()->json(['message' => 'Admin action performed']);
    }
}

