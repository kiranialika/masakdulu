<script>
    import { Link } from '@inertiajs/svelte';
    import AppLayout from '../../Layouts/AppLayout.svelte';
    let { recipes } = $props();
</script>

<AppLayout>
    <h1 class="text-2xl font-extrabold text-slate-900">Resep untuk Stokmu</h1>
    <p class="text-sm text-slate-600">
        Rumus transparan: persen cocok = bahan wajib tersedia ÷ total bahan wajib × 100.
        Skor urutan = persen cocok + 5 per bahan cocok yang mau kedaluwarsa − 2 per bahan yang kurang.
    </p>
    {#if recipes.length}
        <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            {#each recipes as recipe}
                <Link href={`/recipes/${recipe.id}`} class="overflow-hidden rounded-3xl bg-white shadow-[0_12px_32px_rgba(2,132,199,0.10)] transition hover:shadow-[0_16px_40px_rgba(2,132,199,0.18)]">
                    {#if recipe.image_url}<img src={recipe.image_url} alt={recipe.title} class="h-40 w-full object-cover" loading="lazy" />{/if}
                    <div class="p-5">
                    <div class="flex items-start justify-between gap-2">
                        <h2 class="font-extrabold">{recipe.title}</h2>
                        <span class="rounded-full px-2.5 py-1 text-xs font-black text-white {recipe.match_percent >= 80 ? 'bg-emerald-600' : recipe.match_percent >= 50 ? 'bg-amber-500' : 'bg-slate-400'}">{recipe.match_percent}%</span>
                    </div>
                    <p class="mt-1 text-sm text-slate-600">{recipe.description}</p>
                    <p class="mt-3 text-xs font-semibold text-slate-500">{recipe.cooking_minutes} menit · {recipe.servings} porsi · {recipe.category}</p>
                    {#if recipe.urgent_ingredients.length}
                        <p class="mt-2 rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800">Menyelamatkan: {recipe.urgent_ingredients.map(i => i.name).join(', ')}</p>
                    {/if}
                    {#if recipe.missing_ingredients.length}
                        <p class="mt-2 text-xs text-slate-500">Kurang: {recipe.missing_ingredients.map(i => i.name).join(', ')}</p>
                    {/if}
                    </div>
                </Link>
            {/each}
        </div>
    {:else}
        <div class="mt-5 rounded-3xl bg-white p-8 text-center text-slate-600 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">Belum ada resep di database.</div>
    {/if}
</AppLayout>
