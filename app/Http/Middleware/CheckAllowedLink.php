<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\PrivateLink;

class CheckAllowedLink
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->route('token');
        $key   = $request->query('key');

        if (!$key) {
            return response()->json(['message' => 'Access key yoxdur'], 401);
        }

        $link = PrivateLink::where('token', $token)
                            ->where('access_key', $key)
                            ->first();

        if (!$link) {
            return response()->json(['message' => 'Icaze yoxdur'], 403);
        }

        if ($link->expires_at && now()->greaterThan($link->expires_at)) {
            return response()->json(['message' => 'Linkin vaxti bitib'], 403);
        }
        return $next($request);
    }
}
