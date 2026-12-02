<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsureVisitorToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie('gallery_visitor');

        if (! is_string($token) || ! Str::isUuid($token)) {
            $token = Str::uuid()->toString();

            Cookie::queue('gallery_visitor', $token, 60 * 24 * 365);
        }

        $request->attributes->set('visitor_id', $token);

        return $next($request);
    }
}
