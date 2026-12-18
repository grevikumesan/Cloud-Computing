import { createClient } from '@supabase/supabase-js';

const panel = document.getElementById('live-tickets');

if (panel) {
    const { url, key, token } = panel.dataset;
    const categories = JSON.parse(panel.dataset.categories);
    const list = panel.querySelector('[data-list]');
    const empty = panel.querySelector('[data-empty]');
    const status = panel.querySelector('[data-status]');

    // The logged-in user's JWT makes RLS return (and Realtime send) only this user's tickets.
    // shortcut: the token is not refreshed in the browser (it lasts ~1 hour); reloading the page gets a fresh one from Laravel.
    const supabase = createClient(url, key, { accessToken: async () => token });

    const loadTickets = async () => {
        const { data, error } = await supabase
            .from('ticket_registrations')
            .select('id, category, quantity, created_at')
            .order('id', { ascending: false });

        if (error) {
            status.textContent = 'Gagal memuat';
            console.error('Supabase read error:', error);
            return;
        }

        list.replaceChildren(...data.map((ticket) => {
            const item = document.createElement('li');
            item.className = 'flex justify-between gap-3 py-2.5';

            const label = document.createElement('span');
            label.textContent = `#${ticket.id} · ${categories[ticket.category] ?? ticket.category}`;

            const quantity = document.createElement('span');
            quantity.className = 'font-medium text-slate-900';
            quantity.textContent = `${ticket.quantity} tiket`;

            item.append(label, quantity);
            return item;
        }));
        empty.hidden = data.length > 0;
    };

    supabase.realtime.setAuth(token);

    supabase
        .channel('realtime-tickets')
        .on('postgres_changes', { event: '*', schema: 'public', table: 'ticket_registrations' }, (payload) => {
            console.log('Realtime event:', payload.eventType, payload);
            loadTickets();
        })
        .subscribe((state) => {
            const live = state === 'SUBSCRIBED';
            status.textContent = live ? '● Live' : 'Terputus';
            status.classList.toggle('bg-green-100', live);
            status.classList.toggle('text-green-800', live);
            status.classList.toggle('bg-slate-100', !live);
            status.classList.toggle('text-slate-600', !live);
        });

    loadTickets();
}
