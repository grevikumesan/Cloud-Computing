import { createClient } from '@supabase/supabase-js';

const panel = document.getElementById('live-tickets');

if (panel) {
    const { url, key, token } = panel.dataset;
    const categories = JSON.parse(panel.dataset.categories);
    const list = panel.querySelector('[data-list]');
    const empty = panel.querySelector('[data-empty]');
    const status = panel.querySelector('[data-status]');
    const statusText = panel.querySelector('[data-status-text]');
    const seen = new Set();
    let firstLoad = true;

    // created_at comes back as WIB wall-clock time without an offset, so it is parsed and shown as-is (no time zone shift).
    const formatDate = new Intl.DateTimeFormat('id-ID', {
        day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit',
    });

    // The logged-in user's JWT makes RLS return (and Realtime send) only this user's tickets.
    // shortcut: the token is not refreshed in the browser (it lasts ~1 hour); reloading the page gets a fresh one from Laravel.
    const supabase = createClient(url, key, { accessToken: async () => token });

    const element = (tag, className, text) => {
        const node = document.createElement(tag);
        node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    };

    const renderStub = (ticket) => {
        const [name, price] = (categories[ticket.category] ?? ticket.category).split(' — ');

        const body = element('div', 'min-w-0 px-4 py-3');
        body.append(
            element('p', 'font-semibold', name),
            element('p', 'mt-0.5 text-sm text-muted-foreground', [price, formatDate.format(new Date(ticket.created_at))].filter(Boolean).join(', ')),
            element('p', 'mt-2 text-xs tabular-nums text-muted-foreground', `No. ${String(ticket.id).padStart(6, '0')}`),
        );

        const end = element('div', 'stub-end');
        end.append(
            element('span', 'text-2xl font-semibold tabular-nums leading-none', ticket.quantity),
            element('span', 'mt-1 text-xs text-muted-foreground', 'tiket'),
        );

        // Tickets that arrive after the first load (over Realtime) get the stamp-in animation.
        const item = element('li', firstLoad || seen.has(ticket.id) ? 'stub' : 'stub stub-new');
        item.append(body, end);
        return item;
    };

    const loadTickets = async () => {
        const { data, error } = await supabase
            .from('ticket_registrations')
            .select('id, category, quantity, created_at')
            .order('id', { ascending: false });

        if (error) {
            status.dataset.state = 'off';
            statusText.textContent = 'Gagal memuat';
            console.error('Supabase read error:', error);
            return;
        }

        list.replaceChildren(...data.map(renderStub));
        data.forEach((ticket) => seen.add(ticket.id));
        firstLoad = false;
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
            status.dataset.state = live ? 'live' : 'off';
            statusText.textContent = live ? 'Live' : 'Terputus';
        });

    loadTickets();
}
