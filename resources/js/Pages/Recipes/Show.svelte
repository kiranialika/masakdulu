<script>
    import { Link, router } from '@inertiajs/svelte';
    import AppLayout from '../../Layouts/AppLayout.svelte';
    let { recipe } = $props();
    const steps = $derived((recipe.instructions ?? '').split('\n').filter(Boolean));
</script>

<AppLayout>
    <Link href="/recipes" class="text-sm font-bold text-emerald-700">← Semua resep</Link>
    <div class="mt-3 rounded-3xl bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-3xl font-black text-emerald-900">{recipe.title}</h1>
                <p class="mt-1 text-slate-600">{recipe.description}</p>
                <p class="mt-2 text-sm font-semibold text-slate-500">{recipe.cooking_minutes} menit · {recipe.servings} porsi · {recipe.category}</p>
            </div>
            <span class="rounded-full bg-emerald-600 px-4 py-2 font-black text-white">{recipe.match_percent}% cocok</span>
        </div>

        <h2 class="mt-6 font-extrabold">Bahan</h2>
        <ul class="mt-3 space-y-2">
            {#each recipe.available_ingredients as ing}
                <li class="flex justify-between rounded-xl bg-emerald-50 px-4 py-2 text-sm">
                    <span><b>{ing.name}</b> · {ing.quantity} {ing.unit}{ing.is_optional ? ' (opsional)' : ''}</span>
                    <span class="font-bold text-emerald-700">Tersedia{ing.days_left <= 2 ? ` · ${ing.days_left} hari lagi` : ''}</span>
                </li>
            {/each}
            {#each recipe.missing_ingredients as ing}
                <li class="flex justify-between rounded-xl bg-red-50 px-4 py-2 text-sm">
                    <span><b>{ing.name}</b> · {ing.quantity} {ing.unit}</span>
                    <span class="font-bold text-red-600">Belum ada</span>
                </li>
            {/each}
        </ul>

        <h2 class="mt-6 font-extrabold">Cara masak</h2>
        <ol class="mt-3 list-decimal space-y-2 pl-5 text-slate-700">
            {#each steps as step}<li>{step.replace(/^\d+\.\s*/, '')}</li>{/each}
        </ol>

        <div class="mt-8 flex flex-wrap gap-3">
            <button onclick={() => router.post(`/recipes/${recipe.id}/cook`)} class="rounded-xl bg-emerald-600 px-6 py-3 font-bold text-white">Sudah Masak Ini</button>
            {#if recipe.missing_ingredients.length}
                <button onclick={() => router.post(`/recipes/${recipe.id}/shopping`)} class="rounded-xl bg-amber-100 px-6 py-3 font-bold text-amber-900">Tambah Bahan Kurang ke Daftar Belanja</button>
            {/if}
        </div>
        <p class="mt-3 text-xs text-slate-500">Menekan "Sudah Masak Ini" mengurangi stok bahan yang cocok dan mencatat dampak hematmu.</p>
    </div>
</AppLayout>
