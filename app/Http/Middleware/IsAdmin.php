<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in and is admin
        if (!session('login_id') || session('staff_name') !== 'Admin') {
            return redirect('/'); // or any page you want for unauthorized users
        }

        return $next($request);
    }
}
