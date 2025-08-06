<?php
// ZzZ
// app\Http\Middleware\CheckRoleAndStatus.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;    // ZzZ

class CheckRoleAndStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure  $next
     * @param  string  $role
     * @param  string  $status
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, $role, $status = 'active'): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role === $role && $user->status === $status) {
                return $next($request);
            }
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Unauthorized'
        ], 403);
    }
}
