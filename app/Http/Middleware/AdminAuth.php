<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('admin')->check()) {

            abort(403, 'Bu səhifəyə giriş icazəniz yoxdur.');

            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
