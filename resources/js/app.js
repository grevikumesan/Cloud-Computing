import { createClient } from '@supabase/supabase-js';

// Order summary next to the ticket form: quantity stepper and running total.
const order = document.getElementById('ticket-form');

if (order) {
    const quantity = order.querySelector('#quantity');
    const number = new Intl.NumberFormat('id-ID');
    const rupiah = (amount) => `Rp${number.format(amount)}`; // same form as the category prices
    const summary = (name) => document.querySelector(`[data-summary-${name}]`);

    const update = () => {
        const picked = order.querySelector('input[name="category"]:checked');
        const count = Math.min(Math.max(Number(quantity.value) || 1, 1), 4);
        summary('category').textContent = picked ? picked.dataset.name : 'Belum dipilih';
        summary('quantity').textContent = `${count} tiket`;
        summary('total').textContent = rupiah(picked ? picked.dataset.price * count : 0);
    };

    order.addEventListener('click', (event) => {
        const step = event.target.closest('[data-step]');
        if (!step) return;
        step.dataset.step === '1' ? quantity.stepUp() : quantity.stepDown();
        update();
    });
    order.addEventListener('input', update);
    update();
}

const panel = document.getElementById('live-tickets');

if (panel) {
    const { url, key, token } = panel.dataset;
    const categories = JSON.parse(panel.dataset.categories);
    const list = panel.querySelector('[data-list]');
    const empty = panel.querySelector('[data-empty]');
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
            element('span', 'mt-1 text-xs opacity-75', 'tiket'),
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
        .subscribe((state) => console.log('Realtime status:', state));

    loadTickets();
}
