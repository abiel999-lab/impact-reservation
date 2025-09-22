<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireMfaIfEnabled
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user && $user->mfa_secret) {
            if (! session()->get('mfa_passed', false)) {
                return redirect()->route('mfa.challenge.show');
            }
        }
        return $next($request);
    }
}
