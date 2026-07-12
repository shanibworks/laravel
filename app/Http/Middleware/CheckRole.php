<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        // Super admin has all permissions
        if ($user->role === \App\Models\User::ROLE_SUPER_ADMIN) {
            return $next($request);
        }

        // If route requires admin, check if user is admin
        if ($role === \App\Models\User::ROLE_ADMIN && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.',
            ], 403);
        }
        
        // Exact role match fallback
        if ($role !== \App\Models\User::ROLE_ADMIN && $user->role !== $role) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. ' . ucfirst($role) . ' access required.',
            ], 403);
        }

        return $next($request);
    }
}