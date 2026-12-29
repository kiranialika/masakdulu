<script>
    import { Link, router, useForm } from '@inertiajs/svelte';
    import AppLayout from '../../Layouts/AppLayout.svelte';
    let { items, templates, filter } = $props();
    const badge = { segar: 'bg-emerald-100 text-emerald-800', perhatian: 'bg-amber-100 text-amber-800', kedaluwarsa: 'bg-red-100 text-red-700' };
    const today = new Date().toISOString().slice(0, 10);
    const form = useForm({ ingredient_id: null, name: '', quantity: 1, unit: 'pcs', purchase_date: today, expiry_date: '', location: 'Kulkas', estimated_price: null });
    let editingId = $state(null);

    function quickAdd(t) {
        form.ingredient_id = t.id; form.name = t.name; form.unit = t.default_unit;
        form.estimated_price = t.estimated_price;
        const d = new Date(); d.setDate(d.getDate() + 5);
        form.expiry_date = d.toISOString().slice(0, 10);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    function edit(item) {
        editingId = item.id;
        Object.assign(form, { ingredient_id: item.ingredient_id, name: item.name, quantity: item.quantity, unit: item.unit, purchase_date: item.purchase_date ?? '', expiry_date: item.expiry_date, location: item.location, estimated_price: item.estimated_price });
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    function submit(e) {
        e.preventDefault();
        if (editingId) form.put(`/pantry/${editingId}`, { onSuccess: () => { editingId = null; form.reset(); } });
        else form.post('/pantry', { onSuccess: () => form.reset() });
    }
    const filters = [['', 'Semua'], ['segar', 'Segar'], ['perhatian', 'Perhatian'], ['kedaluwarsa', 'Kedaluwarsa']];
</script>

<AppLayout>
    <h1 class="text-2xl font-extrabold text-emerald-900">Stok Dapur</h1>
    <p class="text-sm text-slate-600">Status: Segar (kedaluwarsa &gt;2 hari), Perhatian (0–2 hari), Kedaluwarsa (sudah lewat).</p>

    <form onsubmit={submit} class="mt-5 rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="font-extrabold">{editingId ? 'Ubah Bahan' : 'Tambah Bahan'}</h2>
        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            <label class="text-sm font-semibold">Nama bahan
                <input bind:value={form.name} class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required />
                {#if form.errors.name}<span class="text-red-600">{form.errors.name}</span>{/if}
            </label>
            <label class="text-sm font-semibold">Jumlah
                <input type="number" step="0.01" min="0.01" bind:value={form.quantity} class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required />
            </label>
            <label class="text-sm font-semibold">Satuan
                <input bind:value={form.unit} class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required />
            </label>
            <label class="text-sm font-semibold">Tanggal beli
                <input type="date" bind:value={form.purchase_date} class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" />
            </label>
            <label class="text-sm font-semibold">Tanggal kedaluwarsa
                <input type="date" bind:value={form.expiry_date} class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" required />
                {#if form.errors.expiry_date}<span class="text-red-600">{form.errors.expiry_date}</span>{/if}
            </label>
            <label class="text-sm font-semibold">Lokasi simpan
                <select bind:value={form.location} class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2">
                    <option>Kulkas</option><option>Freezer</option><option>Dapur</option><option>Rak Bumbu</option>
                </select>
            </label>
            <label class="text-sm font-semibold">Estimasi harga total (Rp)
                <input type="number" min="0" bind:value={form.estimated_price} class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2" />
            </label>
        </div>
        <div class="mt-4 flex gap-2">
            <button disabled={form.processing} class="rounded-xl bg-emerald-600 px-5 py-2.5 font-bold text-white disabled:opacity-50">{editingId ? 'Simpan Perubahan' : 'Tambah ke Stok'}</button>
            {#if editingId}<button type="button" onclick={() => { editingId = null; form.reset(); }} class="rounded-xl bg-slate-100 px-5 py-2.5 font-bold">Batal</button>{/if}
        </div>
        <div class="mt-5">
            <p class="text-sm font-bold text-slate-700">Tambah cepat dari bahan umum:</p>
            <div class="mt-2 flex flex-wrap gap-1.5">
                {#each templates as t}
                    <button type="button" onclick={() => quickAdd(t)} class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 hover:bg-emerald-100">{t.name}</button>
                {/each}
            </div>
        </div>
    </form>

    <div class="mt-6 flex flex-wrap gap-2">
        {#each filters as [value, label]}
            <Link href={value ? `/pantry?status=${value}` : '/pantry'} class="rounded-full px-4 py-1.5 text-sm font-bold {filter === value ? 'bg-emerald-600 text-white' : 'bg-white text-emerald-800 shadow-sm'}">{label}</Link>
        {/each}
    </div>

    {#if items.length}
        <ul class="mt-4 space-y-3">
            {#each items as item}
                <li class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 shadow-sm">
                    <div>
                        <p class="font-extrabold">{item.name} <span class="font-semibold text-slate-500">· {item.quantity} {item.unit}</span></p>
                        <p class="text-sm text-slate-600">{item.location} · kedaluwarsa {item.expiry_date}{item.days_left >= 0 ? ` (${item.days_left} hari lagi)` : ''}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-full px-3 py-1 text-xs font-black {badge[item.status]}">{item.status_label}</span>
                        <button onclick={() => edit(item)} class="rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-bold">Ubah</button>
                        <button onclick={() => { if (confirm(`Hapus ${item.name} dari stok?`)) router.delete(`/pantry/${item.id}`); }} class="rounded-lg bg-red-50 px-3 py-1.5 text-sm font-bold text-red-700">Hapus</button>
                    </div>
                </li>
            {/each}
        </ul>
    {:else}
        <div class="mt-4 rounded-2xl bg-white p-8 text-center text-slate-600 shadow-sm">Tidak ada bahan dengan status ini. Tambahkan stok pertamamu di atas.</div>
    {/if}
</AppLayout>
