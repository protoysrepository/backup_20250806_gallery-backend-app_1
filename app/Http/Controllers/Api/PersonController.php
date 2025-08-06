<?php
// app\Http\Controllers\Api\PersonController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class PersonController extends Controller
{
    /**
     * Get all persons.
     */
    public function index()
    {
        try {
            $persons = DB::table('persons')->get();
            return $this->successResponse($persons, 'Persons retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve persons.', $e);
        }
    }

    /**
     * Store a new person.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'prefix' => 'nullable|string|max:255',
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'address' => 'nullable|string|max:255',
                'affiliation' => 'nullable|string|max:255',
                'person_type' => 'nullable|string|max:255',
                'person_code' => 'nullable|string|max:255',
                'participated_status' => 'nullable|in:0,1',
                'status' => 'required|in:active,inactive',
            ]);

            $personId = DB::table('persons')->insertGetId([
                ...$validatedData,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $person = DB::table('persons')->where('id', $personId)->first();
            return $this->successResponse($person, 'Person created successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create person.', $e);
        }
    }

    /**
     * Get a specific person by ID.
     */
    public function show($id)
    {
        try {
            $person = DB::table('persons')->where('id', $id)->first();
            return $person
                ? $this->successResponse($person, 'Person retrieved successfully')
                : $this->errorResponse('Person not found.', new \Exception());
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve person.', $e);
        }
    }

    /**
     * Update a person by ID.
     */
    public function update(Request $request, $id)
    {
        try {
            $person = DB::table('persons')->where('id', $id)->first();
            if (!$person) {
                return $this->errorResponse('Person not found.', new \Exception());
            }

            $validatedData = $request->validate([
                'prefix' => 'nullable|string|max:255',
                'name' => 'nullable|string|max:255',
                'phone' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'address' => 'nullable|string|max:255',
                'affiliation' => 'nullable|string|max:255',
                'person_type' => 'nullable|string|max:255',
                'person_code' => 'nullable|string|max:255',
                'participated_status' => 'nullable|in:0,1',
                'status' => 'nullable|in:active,inactive',
            ]);

            DB::table('persons')->where('id', $id)->update([
                ...$validatedData,
                'updated_at' => now()
            ]);

            $updatedPerson = DB::table('persons')->where('id', $id)->first();
            return $this->successResponse($updatedPerson, 'Person updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update person.', $e);
        }
    }

    /**
     * Delete a person by ID.
     */
    public function destroy($id)
    {
        try {
            $person = DB::table('persons')->where('id', $id)->first();
            if (!$person) {
                return $this->errorResponse('Person not found.', new \Exception());
            }

            DB::table('persons')->where('id', $id)->delete();
            return $this->successResponse(null, 'Person deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete person.', $e);
        }
    }

    /**
     * Format a success response.
     */
    private function successResponse($data, $message)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], Response::HTTP_OK);
    }

    /**
     * Format an error response.
     */
    private function errorResponse($message, $exception)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'details' => $exception->getMessage()
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
