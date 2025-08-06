<?php
// app\Http\Controllers\Api\ProductController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    /**
     * Get all products with optional filtering.
     */
    public function index(Request $request)
    {
        try {
            $status = $request->input('status', null);
            $minPrice = $request->input('min_price', null);
            $maxPrice = $request->input('max_price', null);

            $products = DB::table('products')
                ->when($status, fn($query) => $query->where('status', $status))
                ->when($minPrice, fn($query) => $query->where('price', '>=', $minPrice))
                ->when($maxPrice, fn($query) => $query->where('price', '<=', $maxPrice))
                ->get();

            return $this->successResponse($products, 'Products');
        } catch (\Exception $e) {
            return $this->errorResponse('Error retrieving products.', $e);
        }
    }

    /**
     * Get a specific product by ID.
     */
    public function show($id)
    {
        try {
            $product = DB::table('products')->where('id', $id)->first();
            return $product ? $this->successResponse($product, 'Product') : $this->errorResponse('Product not found.', new \Exception());
        } catch (\Exception $e) {
            return $this->errorResponse('Error retrieving product.', $e);
        }
    }

    /**
     * Create a new product.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'quantity' => 'required|integer|min:0',
                'status' => 'required|in:active,inactive',
            ]);

            $createdProductId = DB::table('products')->insertGetId(array_merge($validatedData, ['created_at' => now(), 'updated_at' => now()]));
            $createdProduct = DB::table('products')->where('id', $createdProductId)->first();

            return $this->successResponse($createdProduct, 'Product created successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Error creating product.', $e);
        }
    }

    /**
     * Update an existing product by ID.
     */
    public function update(Request $request, $id)
    {
        try {
            $existingProduct = DB::table('products')->where('id', $id)->first();
            if (!$existingProduct) return $this->errorResponse('Product not found.', new \Exception());

            $validatedData = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|nullable|string',
                'price' => 'sometimes|required|numeric|min:0',
                'quantity' => 'sometimes|required|integer|min:0',
                'status' => 'sometimes|required|in:active,inactive',
            ]);

            DB::table('products')->where('id', $id)->update(array_merge($validatedData, ['updated_at' => now()]));
            $updatedProduct = DB::table('products')->where('id', $id)->first();

            return $this->successResponse($updatedProduct, 'Product updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Error updating product.', $e);
        }
    }

    /**
     * Delete a product by ID.
     */
    public function destroy($id)
    {
        try {
            $existingProduct = DB::table('products')->where('id', $id)->first();
            if (!$existingProduct) return $this->errorResponse('Product not found.', new \Exception());

            DB::table('products')->where('id', $id)->delete();
            return $this->successResponse(null, 'Product deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Error deleting product.', $e);
        }
    }

    /**
     * Generate a success response.
     */
    private function successResponse($data, $message)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], Response::HTTP_OK);
    }

    /**
     * Generate an error response.
     */
    private function errorResponse($message, $exception)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'details' => $exception->getMessage(),
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
