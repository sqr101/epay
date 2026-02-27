<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ActivityLogger
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Process request first
        $response = $next($request);

        // Only log if response is successful (status 200–299)
        if ($response->isSuccessful()) {
            ActivityLog::create([
                'user_id'    => Auth::check() ? Auth::id() : null,
                'action'     => $request->route()->getName()
                    ?? $request->route()->getActionName()
                    ?? $request->path(),
                'details'    => [
                    'method'  => $request->method(),
                    'url'     => $request->fullUrl(),
                    'status'  => $response->getStatusCode(),
                    'body'    => $request->except(['password', 'password_confirmation']), // sanitize sensitive fields
                    'auth_state' => Auth::check() ? 'authenticated' : 'guest',
                    'origin'     => $request->header('Origin') ?? $request->getSchemeAndHttpHost(),
                ],
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
            ]);
        }

        return $response;
    }
}
