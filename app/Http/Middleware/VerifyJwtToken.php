<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Exception;

class VerifyJwtToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $token = $request->session()->get('jwt_token');

        if (!$token) {
            return redirect()->route('login')->withErrors(['session_expired' => 'Session expired. Please login again.']);
        }

        try {
            // Set the token from session to JWTAuth
            JWTAuth::setToken($token);

            // Verify the token
            if (!$user = JWTAuth::authenticate()) {
                return redirect()->route('login')->withErrors(['session_expired' => 'User not found.']);
            }
        }
        catch (Exception $e) {
            // Token is invalid or expired
            $request->session()->forget('jwt_token');
            return redirect()->route('login')->withErrors(['session_expired' => 'Session expired or invalid. Please login again.']);
        }

        return $next($request);
    }
}
