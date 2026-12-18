@php($event = App\Models\TicketRegistration::EVENT)

{{-- Event band, in the style of ticketing event pages: title, venue and date on a dark band --}}
<section class="bg-navy text-white">
    <div class="mx-auto max-w-6xl px-4 pt-10 pb-10 sm:px-6 md:pb-24">
        <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-white/80">Konser pop</span>
        <h1 class="mt-4 max-w-2xl text-3xl font-semibold tracking-tight sm:text-4xl">{{ $event['title'] }}</h1>
        <dl class="mt-5 space-y-2 text-white/80">
            <div class="flex items-center gap-2.5">
                <dt class="sr-only">Lokasi</dt>
                <svg aria-hidden="true" class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                <dd>{{ $event['venue'] }}</dd>
            </div>
            <div class="flex items-center gap-2.5">
                <dt class="sr-only">Waktu</dt>
                <svg aria-hidden="true" class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/></svg>
                <dd>{{ $event['date'] }}</dd>
            </div>
        </dl>
    </div>
</section>
