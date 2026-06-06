<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // 1. Tambahkan import Facade Auth ini

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 2. Ganti auth()->user() dengan Auth::user()
        $user = Auth::user();

        // Jika user belum login atau role-nya tidak sesuai spesifikasi route
        if (!$user || !in_array($user->role, $roles)) {
            return response()->json([
                'message' => 'Access denied. Anda tidak memiliki hak akses untuk operasi ini.'
            ], 403);
        }

        return $next($request);
    }
}