<?php
// app\Http\Controllers\Api\UserController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Get all users with optional filtering.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $status = $request->input('status', null);
            $role = $request->input('role', null);

            $users = DB::table('users')
                ->when($status, function ($query) use ($status) {
                    return $query->where('status', $status);
                })
                ->when($role, function ($query) use ($role) {
                    return $query->where('role', $role);
                })
                ->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Users retrieved successfully',
                'data' => $users,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error retrieving users: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while retrieving users.',
                'details' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a specific user by ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $user = DB::table('users')->where('id', $id)->first();

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not found.',
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'User retrieved successfully',
                'data' => $user,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error retrieving user: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while retrieving the user.',
                'details' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
                'role' => 'required|in:0,1,2',  // 0:admin, 1:staff, 2:customer
                'status' => 'required|in:active,inactive',
            ]);

            // Hash the password before storing
            $validatedData['password'] = bcrypt($validatedData['password']);

            $createdUserId = DB::table('users')->insertGetId([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'password' => $validatedData['password'],
                'role' => $validatedData['role'],
                'status' => $validatedData['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $createdUser = DB::table('users')->where('id', $createdUserId)->first();

            return response()->json([
                'status' => 'success',
                'message' => 'User created successfully',
                'data' => $createdUser,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating user: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while creating the user.',
                'details' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update an existing user by ID.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $existingUser = DB::table('users')->where('id', $id)->first();

            if (!$existingUser) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not found.',
                ], 404);
            }

            $validatedData = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
                'password' => 'sometimes|nullable|string|min:8',
                'role' => 'sometimes|required|in:0,1,2',  // 0:admin, 1:staff, 2:customer
                'status' => 'sometimes|required|in:active,inactive',
            ]);

            if (isset($validatedData['password'])) {
                // Hash the password before updating
                $validatedData['password'] = bcrypt($validatedData['password']);
            }

            $updateData = array_filter($validatedData);
            $updateData['updated_at'] = now();

            DB::table('users')->where('id', $id)->update($updateData);

            $updatedUser = DB::table('users')->where('id', $id)->first();

            return response()->json([
                'status' => 'success',
                'message' => 'User updated successfully',
                'data' => $updatedUser,
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating user: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while updating the user.',
                'details' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a user by ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $existingUser = DB::table('users')->where('id', $id)->first();

            if (!$existingUser) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not found.',
                ], 404);
            }

            DB::table('users')->where('id', $id)->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'User deleted successfully.',
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error deleting user: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the user.',
                'details' => $e->getMessage(),
            ], 500);
        }
    }
}
