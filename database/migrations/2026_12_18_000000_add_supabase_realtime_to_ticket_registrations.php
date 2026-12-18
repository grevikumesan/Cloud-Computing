<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables in Supabase's public schema are reachable through its Data API with the publishable key,
     * so every Laravel table gets RLS with no policy (deny all); only ticket owners may read their rows.
     */
    private const LARAVEL_TABLES = [
        'migrations', 'users', 'password_reset_tokens', 'sessions', 'cache', 'cache_locks',
        'jobs', 'job_batches', 'failed_jobs', 'ticket_registrations',
    ];

    public function up(): void
    {
        Schema::table('ticket_registrations', function (Blueprint $table) {
            $table->uuid('user_id')->nullable()->index();
        });

        // RLS, auth.uid() and the Realtime publication only exist on Supabase Postgres (tests run on SQLite).
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        foreach (self::LARAVEL_TABLES as $table) {
            DB::statement("alter table public.\"{$table}\" enable row level security");
        }

        DB::statement(<<<'SQL'
            create policy "Users can read their own tickets"
            on public.ticket_registrations for select to authenticated
            using ((select auth.uid()) = user_id)
        SQL);

        DB::statement('alter publication supabase_realtime add table public.ticket_registrations');
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('alter publication supabase_realtime drop table public.ticket_registrations');
            DB::statement('drop policy if exists "Users can read their own tickets" on public.ticket_registrations');
        }

        Schema::table('ticket_registrations', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });
    }
};
