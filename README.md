# Registrasi Tiket Konser

Tugas individu mata kuliah Cloud Computing: website Laravel untuk memesan tiket konser, dengan login dan database realtime dari Supabase.

Live: https://laravel.agrevi.my.id

## Fitur

- **Supabase Authentication:** login dengan Google (OAuth + PKCE) atau email dan password. Laravel memanggil REST API Supabase Auth dan menyimpan token di session ([SupabaseAuthController](app/Http/Controllers/SupabaseAuthController.php), [EnsureSupabaseSession](app/Http/Middleware/EnsureSupabaseSession.php)).
- **Supabase Realtime Database:** tiket disimpan di Postgres Supabase. Panel "Tiket saya" membaca tabel `ticket_registrations` dengan `supabase-js` dan ikut berubah lewat channel `postgres_changes` tanpa refresh ([app.js](resources/js/app.js)).
- **Row Level Security:** setiap pengguna hanya bisa membaca tiketnya sendiri (`auth.uid() = user_id`). Tabel Laravel lain dikunci untuk Data API ([migration](database/migrations/2026_12_18_000000_add_supabase_realtime_to_ticket_registrations.php)).
- Email konfirmasi setelah pemesanan.
- CI/CD dengan GitHub Actions: tes, build aset, lalu deploy ke server CloudPanel.

## Menjalankan di lokal

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Isi di `.env`:

- `DB_CONNECTION=pgsql` dan `DB_URL` (connection string Session pooler dari Supabase)
- `SUPABASE_URL` dan `SUPABASE_PUBLISHABLE_KEY`

Di Supabase, aktifkan provider Google dan tambahkan `<APP_URL>/auth/callback` ke Redirect URLs.

## Tes

```bash
php artisan test
```
