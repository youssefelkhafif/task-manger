<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth ;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
        public function handle(Request $request, Closure $next): Response
    {
        // get the connected  user
        $user  = Auth::user();
        // allow  users  that have  organizer   role to   pass
        if ($user && $user->roles == "manager") {
            return $next($request);
        }
        // otherwise  you gonna  be  redirected to the error  page
        return abort(403, "sir b7alek");
    }
}
