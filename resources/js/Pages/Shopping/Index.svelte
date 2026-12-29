<script>
    import { router, useForm } from '@inertiajs/svelte';
    import AppLayout from '../../Layouts/AppLayout.svelte';
    let { items } = $props();
    const form = useForm({ name: '', quantity: 1, unit: 'pcs' });
    function submit(e) { e.preventDefault(); form.post('/shopping', { onSuccess: () => form.reset() }); }
</script>

<AppLayout>
    <h1 class="text-2xl font-extrabold text-slate-900">Daftar Belanja</h1>
    <p class="text-sm text-slate-600">Belanja hanya yang benar-benar kurang, tidak dobel dengan stok di rumah.</p>

    <form onsubmit={submit} class="mt-5 flex flex-wrap gap-3 rounded-3xl bg-white p-5 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
        <label class="min-w-48 flex-1 text-sm font-semibold">Nama barang
            <input bind:value={form.name} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required />
            {#if form.errors.name}<span class="text-red-600">{form.errors.name}</span>{/if}
        </label>
        <label class="text-sm font-semibold">Jumlah
            <input type="number" step="0.01" min="0.01" bind:value={form.quantity} class="mt-1 w-24 rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required />
        </label>
        <label class="text-sm font-semibold">Satuan
            <input bind:value={form.unit} class="mt-1 w-28 rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required />
        </label>
        <button disabled={form.processing} class="self-end rounded-xl bg-emerald-600 px-5 py-2.5 font-bold text-white disabled:opacity-50">Tambah</button>
    </form>

    {#if items.length}
        <ul class="mt-5 space-y-3">
            {#each items as item}
                <li class="flex items-center justify-between gap-3 rounded-3xl bg-white p-4 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
                    <label class="flex cursor-pointer items-center gap-3">
                        <input type="checkbox" checked={item.is_checked}
                            onchange={(e) => router.put(`/shopping/${item.id}`, { is_checked: e.target.checked }, { preserveScroll: true })}
                            class="h-5 w-5 accent-emerald-600" />
                        <span class={item.is_checked ? 'text-slate-400 line-through' : 'font-semibold'}>{item.name} · {item.quantity} {item.unit}</span>
                    </label>
                    <button onclick={() => router.delete(`/shopping/${item.id}`)} class="rounded-lg bg-red-50 px-3 py-1.5 text-sm font-bold text-red-700">Hapus</button>
                </li>
            {/each}
        </ul>
    {:else}
        <div class="mt-5 rounded-3xl bg-white p-8 text-center text-slate-600 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">Daftar belanja kosong. Bahan yang kurang dari resep akan muncul di sini.</div>
    {/if}
</AppLayout>
