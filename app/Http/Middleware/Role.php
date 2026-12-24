<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;

class Role
{
    public function handle($request, $next, ...$roles)
    {
        if ($request->user() && ! $request->user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/masuk')->withErrors('Akun ini telah dinonaktifkan.');
        }
        if ($roles && ! in_array($request->user()?->role, $roles, true)) {
            return redirect('/dashboard')->withErrors('Halaman ini tidak dapat diakses oleh peran Anda.');
        }
        view()->share('me', $request->user());
        $response = $next($request);
        if ($request->user()) {
            $response->headers->set('Cache-Control', 'private, no-store');
        }

        return $response;
    }
}
