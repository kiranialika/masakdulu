<script>
    import { Link } from '@inertiajs/svelte';
    import AppLayout from '../Layouts/AppLayout.svelte';
    let { stats, urgentItems, recommendations, impact } = $props();
    const rupiah = (n) => 'Rp' + Number(n).toLocaleString('id-ID');
    const badge = { segar: 'bg-emerald-100 text-emerald-800', perhatian: 'bg-amber-100 text-amber-800', kedaluwarsa: 'bg-red-100 text-red-700' };
</script>

<AppLayout>
    <h1 class="text-2xl font-extrabold text-slate-900">Beranda Dapur</h1>
    <p class="text-sm text-slate-600">Pantau stok, masak yang paling mendesak dulu.</p>

    <section class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-3xl bg-amber-300 p-4 text-slate-900 shadow-[0_12px_32px_rgba(245,158,11,0.30)]"><p class="text-3xl font-black">{stats.total}</p><p class="text-sm">Total stok bahan</p></div>
        <div class="rounded-3xl bg-white p-4 shadow-[0_12px_32px_rgba(2,132,199,0.10)]"><p class="text-3xl font-black text-emerald-600">{stats.segar}</p><p class="text-sm text-slate-600">Segar</p></div>
        <div class="rounded-3xl bg-white p-4 shadow-[0_12px_32px_rgba(2,132,199,0.10)]"><p class="text-3xl font-black text-amber-500">{stats.perhatian}</p><p class="text-sm text-slate-600">Perhatian (≤2 hari)</p></div>
        <div class="rounded-3xl bg-white p-4 shadow-[0_12px_32px_rgba(2,132,199,0.10)]"><p class="text-3xl font-black text-red-500">{stats.kedaluwarsa}</p><p class="text-sm text-slate-600">Kedaluwarsa</p></div>
    </section>

    {#if urgentItems.length}
        <section class="mt-6 rounded-3xl border border-amber-200 bg-amber-50 p-5">
            <h2 class="font-extrabold text-amber-900">Perlu segera dipakai</h2>
            <ul class="mt-3 space-y-2">
                {#each urgentItems as item}
                    <li class="flex items-center justify-between rounded-xl bg-white px-4 py-2 text-sm">
                        <span><b>{item.name}</b> · {item.quantity} {item.unit} · {item.location}</span>
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {badge[item.status]}">{item.status_label}{item.days_left >= 0 ? ` · ${item.days_left} hari lagi` : ''}</span>
                    </li>
                {/each}
            </ul>
        </section>
    {/if}

    <section class="mt-8">
        <div class="flex items-end justify-between">
            <h2 class="text-xl font-extrabold text-slate-900">Masak Sekarang</h2>
            <Link href="/recipes" class="text-sm font-bold text-sky-700">Lihat semua resep</Link>
        </div>
        <p class="mt-1 text-sm text-slate-600">Diurutkan dari persen kecocokan bahan, ditambah bonus bahan yang mau kedaluwarsa.</p>
        {#if recommendations.length}
            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                {#each recommendations as recipe}
                    <Link href={`/recipes/${recipe.id}`} class="overflow-hidden rounded-3xl bg-white shadow-[0_12px_32px_rgba(2,132,199,0.10)] transition hover:shadow-[0_16px_40px_rgba(2,132,199,0.18)]">
                        {#if recipe.image_url}<img src={recipe.image_url} alt={recipe.title} class="h-36 w-full object-cover" loading="lazy" />{/if}
                        <div class="p-5">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-extrabold">{recipe.title}</h3>
                            <span class="rounded-full bg-emerald-600 px-2.5 py-1 text-xs font-black text-white">{recipe.match_percent}% cocok</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-600">{recipe.description}</p>
                        <p class="mt-3 text-xs font-semibold text-slate-500">{recipe.cooking_minutes} menit · {recipe.servings} porsi · {recipe.category}</p>
                        {#if recipe.urgent_ingredients.length}
                            <p class="mt-2 rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800">
                                Menyelamatkan: {recipe.urgent_ingredients.map(i => i.name).join(', ')} (mau kedaluwarsa)
                            </p>
                        {/if}
                        {#if recipe.missing_ingredients.length}
                            <p class="mt-2 text-xs text-slate-500">Kurang: {recipe.missing_ingredients.map(i => i.name).join(', ')}</p>
                        {:else}
                            <p class="mt-2 text-xs font-bold text-sky-700">Semua bahan wajib tersedia</p>
                        {/if}
                        </div>
                    </Link>
                {/each}
            </div>
        {:else}
            <div class="mt-4 rounded-3xl bg-white p-6 text-center text-slate-600 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
                Belum ada rekomendasi. <Link href="/pantry" class="font-bold text-sky-700">Tambahkan stok dapur dulu</Link>.
            </div>
        {/if}
    </section>

    <section class="mt-8 rounded-3xl bg-white p-6 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
        <h2 class="text-xl font-extrabold text-slate-900">Dampakmu</h2>
        <div class="mt-4 grid grid-cols-3 gap-3 text-center">
            <div class="rounded-2xl bg-amber-100 p-4"><p class="text-2xl font-black text-slate-900">{impact.rescued_items}</p><p class="text-xs text-slate-600">bahan terselamatkan</p></div>
            <div class="rounded-2xl bg-amber-100 p-4"><p class="text-2xl font-black text-slate-900">{rupiah(impact.saved_amount)}</p><p class="text-xs text-slate-600">estimasi hemat</p></div>
            <div class="rounded-2xl bg-amber-100 p-4"><p class="text-2xl font-black text-slate-900">{impact.cooked_count}x</p><p class="text-xs text-slate-600">sudah masak</p></div>
        </div>
    </section>
</AppLayout>
