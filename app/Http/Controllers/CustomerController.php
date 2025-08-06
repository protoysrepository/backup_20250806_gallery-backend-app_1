<?php
// ZzZ
// app\Http\Controllers\CustomerController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function action()
    {
        return response()->json(['message' => 'Customer action performed']);
    }
}
