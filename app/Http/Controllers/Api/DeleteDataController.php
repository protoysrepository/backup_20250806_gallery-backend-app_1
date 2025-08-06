<?php
// app\Http\Controllers\Api\DeleteDataController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class DeleteDataController extends Controller
{
    /**
     * Delete a product by ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteProductById($id)
    {
        return $this->deleteRecord('products', $id, 'Product');
    }

    /**
     * Delete a person by ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function deletePersonById($id)
    {
        return $this->deleteRecord('persons', $id, 'Person');
    }

    /**
     * Generic method to delete a record by ID.
     *
     * @param  string  $table
     * @param  int  $id
     * @param  string  $type
     * @return \Illuminate\Http\JsonResponse
     */
    private function deleteRecord($table, $id, $type)
    {
        try {
            $deleted = DB::table($table)->where('id', $id)->delete();

            if ($deleted) {
                return response()->json([
                    'status' => 'success',
                    'message' => "$type deleted successfully.",
                ], Response::HTTP_OK);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => "$type not found.",
                ], Response::HTTP_NOT_FOUND);
            }
        } catch (\Exception $e) {
            return $this->errorResponse("Error occurred while deleting the $type.", $e);
        }
    }

    /**
     * Generate an error response.
     *
     * @param  string  $message
     * @param  \Exception  $exception
     * @return \Illuminate\Http\JsonResponse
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
