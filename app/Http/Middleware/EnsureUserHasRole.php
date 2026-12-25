<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Contoh pemakaian: middleware role:admin atau role:admin,editor.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->guest(route('admin.login'));
        }

        $allowedRoles = array_values(array_filter(array_map(
            fn (string $role): ?UserRole => UserRole::tryFrom($role),
            $roles
        )));

        if (! in_array($user->role, $allowedRoles, true)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses modul ini.');
        }

        return $next($request);
    }
}
