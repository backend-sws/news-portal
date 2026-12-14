<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->guest(route('auth.login'))
                ->with('error', 'Please sign in to access the newsroom panel.');
        }

        $user = Auth::user();

        if ($user === null || (! $user->is_active && ! $request->session()->has('impersonator_id'))) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('auth.login')
                ->with('error', 'Your account has been deactivated. Contact the administrator.');
        }

        return $next($request);
    }
}
