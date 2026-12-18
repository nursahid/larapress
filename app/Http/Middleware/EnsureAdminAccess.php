<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        if (! $user->active) {
            auth()->logout();

            return redirect()->route('login')->with('error', 'Akun Anda sedang dinonaktifkan.');
        }

        $isStaff = $user->can('admin.access')
            || in_array($user->role, ['superadmin', 'admin', 'editor', 'author'], true);

        if (! $isStaff) {
            abort(403, 'Anda tidak memiliki izin mengakses panel redaksi LaraPress.');
        }

        if ($permission !== null && ! in_array($user->role, ['superadmin', 'admin'], true) && ! $user->can($permission)) {
            abort(403, 'Izin diperlukan: '.$permission);
        }

        return $next($request);
    }
}
