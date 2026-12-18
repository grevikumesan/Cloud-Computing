<?php

namespace App\Services;

use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class SupabaseAuth
{
    /**
     * HTTP client for the Supabase Auth REST API (same endpoints supabase-js calls).
     */
    public static function client(): PendingRequest
    {
        return Http::baseUrl(rtrim((string) config('services.supabase.url'), '/').'/auth/v1')
            ->withHeaders(['apikey' => config('services.supabase.key')])
            ->acceptJson()
            ->timeout(10);
    }

    /**
     * Keep a Supabase token response in the Laravel session.
     * Returns false when the response holds no session (e.g. email confirmation still required).
     *
     * @param  array<string, mixed>  $token
     */
    public static function remember(Session $session, array $token): bool
    {
        if (empty($token['access_token'])) {
            return false;
        }

        $user = $token['user'] ?? [];
        $meta = $user['user_metadata'] ?? [];

        $session->put('supabase', [
            'access_token' => $token['access_token'],
            'refresh_token' => $token['refresh_token'],
            'expires_at' => $token['expires_at'] ?? time() + (int) ($token['expires_in'] ?? 3600),
            'user' => [
                'id' => $user['id'],
                'email' => $user['email'] ?? '',
                'name' => $meta['full_name'] ?? $meta['name'] ?? $meta['display_name'] ?? '',
            ],
        ]);

        return true;
    }
}
