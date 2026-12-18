<?php

namespace App\Http\Middleware;

use App\Services\SupabaseAuth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Laravel counterpart of the tutorial's `protect` middleware:
 * only lets requests through that carry a valid Supabase session.
 */
class EnsureSupabaseSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session()->get('supabase');

        if (! $session) {
            return redirect()->guest(route('login'));
        }

        // Refresh a minute early so the token handed to the browser for Realtime is still valid.
        if ($session['expires_at'] <= time() + 60) {
            // An unreachable Supabase counts as a failed refresh (otherwise login <-> page would loop).
            $response = rescue(fn () => SupabaseAuth::client()->post('/token?grant_type=refresh_token', [
                'refresh_token' => $session['refresh_token'],
            ]), report: false);

            if (! $response || $response->failed() || ! SupabaseAuth::remember($request->session(), $response->json() ?? [])) {
                $request->session()->forget('supabase');

                return redirect()->guest(route('login'))
                    ->withErrors(['auth' => 'Sesi kamu sudah berakhir, silakan login lagi.']);
            }
        }

        return $next($request);
    }
}
