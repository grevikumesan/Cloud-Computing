<?php

namespace App\Http\Controllers;

use App\Models\TicketRegistration;
use App\Services\SupabaseAuth;
use Illuminate\Http\Client\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SupabaseAuthController extends Controller
{
    /**
     * Show the login / register page.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('supabase')) {
            return redirect()->route('tickets.create');
        }

        return view('auth.login', ['categories' => TicketRegistration::CATEGORIES]);
    }

    /**
     * Email + password login.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        return $this->finish($request, SupabaseAuth::client()->post('/token?grant_type=password', $credentials));
    }

    /**
     * Email + password registration ("Confirm email" must be off in Supabase to log in right away).
     */
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        return $this->finish($request, SupabaseAuth::client()->post('/signup', [
            'email' => $data['email'],
            'password' => $data['password'],
            'data' => ['display_name' => $data['name']],
        ]));
    }

    /**
     * Send the user to Google through Supabase Auth (OAuth with PKCE).
     */
    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $verifier = Str::random(64);
        $request->session()->put('supabase_pkce_verifier', $verifier);

        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

        return redirect()->away(rtrim((string) config('services.supabase.url'), '/').'/auth/v1/authorize?'.http_build_query([
            'provider' => 'google',
            'redirect_to' => route('auth.callback'),
            'code_challenge' => $challenge,
            'code_challenge_method' => 's256',
        ]));
    }

    /**
     * Supabase sends the user back here with ?code=..., which we exchange for a session.
     */
    public function callback(Request $request): RedirectResponse
    {
        $verifier = $request->session()->pull('supabase_pkce_verifier');

        if (! $request->filled('code') || ! $verifier) {
            return redirect()->route('login')->withErrors([
                'auth' => $request->query('error_description', 'Login dengan Google dibatalkan atau gagal.'),
            ]);
        }

        return $this->finish($request, SupabaseAuth::client()->post('/token?grant_type=pkce', [
            'auth_code' => $request->query('code'),
            'code_verifier' => $verifier,
        ]));
    }

    /**
     * Revoke the Supabase session and clear the Laravel one.
     */
    public function logout(Request $request): RedirectResponse
    {
        $token = $request->session()->get('supabase.access_token');

        // An expired token or network error must not block logging out locally.
        rescue(fn () => $token && SupabaseAuth::client()->withToken($token)->post('/logout'), report: false);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function finish(Request $request, Response $response): RedirectResponse
    {
        if ($response->failed()) {
            $message = $response->json('msg') ?? $response->json('error_description') ?? $response->json('message') ?? 'Login gagal, coba lagi.';

            return redirect()->route('login')->withInput($request->only('name', 'email'))->withErrors(['auth' => $message]);
        }

        if (! SupabaseAuth::remember($request->session(), $response->json() ?? [])) {
            return redirect()->route('login')->withErrors([
                'auth' => 'Akun dibuat, tapi Supabase masih meminta verifikasi email.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('tickets.create'));
    }
}
