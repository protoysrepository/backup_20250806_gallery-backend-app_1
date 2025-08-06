<?php
// ZzZ
// app\Http\Controllers\Webhook\WebhookProductController.php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookProductController extends Controller
{
    /**
     * Handle webhook request, log product data, and redirect to Google.com
     */
    public function handle(Request $request)
    {
        // Log the product data from the webhook request
        $productData = $request->all();
        
        Log::info('Webhook received product data:', $productData);

        // Redirect to Google after logging the data
        return redirect('https://www.google.com');
    }
}
