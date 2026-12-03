<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Pages réservées au personnel et à l'admin (403 sinon). */
class ReservePersonnel
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->estPersonnel(), 403);

        return $next($request);
    }
}
