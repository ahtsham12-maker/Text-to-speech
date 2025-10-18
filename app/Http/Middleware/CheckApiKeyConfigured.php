<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKeyConfigured
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->hasApiKey()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please configure your Google Cloud TTS API key first.',
                    'redirect' => route('api-settings.index'),
                ], 403);
            }

            return redirect()
                ->route('api-settings.index')
                ->with('warning', 'Please configure your Google Cloud TTS API key to use text-to-speech features.');
        }

        return $next($request);
    }
}
