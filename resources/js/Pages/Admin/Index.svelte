<script>
    import { router, useForm } from '@inertiajs/svelte';
    import AppLayout from '../../Layouts/AppLayout.svelte';
    let { stats, recipes, ingredients } = $props();

    const recipeForm = useForm({ title: '', description: '', category: 'Rumahan', cooking_minutes: 20, servings: 2, instructions: '', ingredients_text: '' });
    const ingredientForm = useForm({ name: '', category: 'Sayur', default_unit: 'pcs', estimated_price: 0, shelf_life_days: 7 });

    function submitRecipe(e) { e.preventDefault(); recipeForm.post('/admin/recipes', { onSuccess: () => recipeForm.reset() }); }
    function submitIngredient(e) { e.preventDefault(); ingredientForm.post('/admin/ingredients', { onSuccess: () => ingredientForm.reset() }); }
</script>

<AppLayout>
    <h1 class="text-2xl font-extrabold text-slate-900">Admin MasakDulu</h1>
    <section class="mt-5 grid grid-cols-3 gap-3 text-center">
        <div class="rounded-3xl bg-white p-4 shadow-[0_12px_32px_rgba(2,132,199,0.10)]"><p class="text-3xl font-black text-emerald-700">{stats.users}</p><p class="text-sm text-slate-600">Pengguna</p></div>
        <div class="rounded-3xl bg-white p-4 shadow-[0_12px_32px_rgba(2,132,199,0.10)]"><p class="text-3xl font-black text-emerald-700">{stats.recipes}</p><p class="text-sm text-slate-600">Resep</p></div>
        <div class="rounded-3xl bg-white p-4 shadow-[0_12px_32px_rgba(2,132,199,0.10)]"><p class="text-3xl font-black text-emerald-700">{stats.ingredients}</p><p class="text-sm text-slate-600">Katalog bahan</p></div>
    </section>

    <form onsubmit={submitRecipe} class="mt-6 rounded-3xl bg-white p-5 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
        <h2 class="font-extrabold">Tambah Resep</h2>
        <div class="mt-4 grid gap-3 sm:grid-cols-2">
            <label class="text-sm font-semibold">Judul<input bind:value={recipeForm.title} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required /></label>
            <label class="text-sm font-semibold">Kategori<input bind:value={recipeForm.category} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required /></label>
            <label class="text-sm font-semibold">Menit masak<input type="number" min="1" bind:value={recipeForm.cooking_minutes} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required /></label>
            <label class="text-sm font-semibold">Porsi<input type="number" min="1" bind:value={recipeForm.servings} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required /></label>
            <label class="text-sm font-semibold sm:col-span-2">Deskripsi<input bind:value={recipeForm.description} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" /></label>
            <label class="text-sm font-semibold sm:col-span-2">Bahan (satu nama bahan per baris, samakan dengan katalog)
                <textarea bind:value={recipeForm.ingredients_text} rows="4" class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required placeholder="Telur&#10;Bawang Merah&#10;Garam"></textarea>
            </label>
            <label class="text-sm font-semibold sm:col-span-2">Langkah masak
                <textarea bind:value={recipeForm.instructions} rows="4" class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required></textarea>
            </label>
        </div>
        {#if recipeForm.errors.title}<p class="mt-2 text-sm text-red-600">{recipeForm.errors.title}</p>{/if}
        <button disabled={recipeForm.processing} class="mt-4 rounded-xl bg-emerald-600 px-5 py-2.5 font-bold text-white disabled:opacity-50">Tambah Resep</button>
    </form>

    <section class="mt-6 rounded-3xl bg-white p-5 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
        <h2 class="font-extrabold">Resep ({recipes.length})</h2>
        <ul class="mt-3 divide-y divide-sky-100">
            {#each recipes as recipe}
                <li class="flex items-center justify-between gap-3 py-2.5 text-sm">
                    <span><b>{recipe.title}</b> · {recipe.category} · {recipe.cooking_minutes} menit · {recipe.ingredients_count} bahan</span>
                    <button onclick={() => { if (confirm(`Hapus resep ${recipe.title}?`)) router.delete(`/admin/recipes/${recipe.id}`); }} class="rounded-lg bg-red-50 px-3 py-1.5 font-bold text-red-700">Hapus</button>
                </li>
            {/each}
        </ul>
    </section>

    <form onsubmit={submitIngredient} class="mt-6 flex flex-wrap gap-3 rounded-3xl bg-white p-5 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
        <h2 class="w-full font-extrabold">Tambah Katalog Bahan</h2>
        <label class="text-sm font-semibold">Nama<input bind:value={ingredientForm.name} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required /></label>
        <label class="text-sm font-semibold">Kategori<input bind:value={ingredientForm.category} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required /></label>
        <label class="text-sm font-semibold">Satuan<input bind:value={ingredientForm.default_unit} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required /></label>
        <label class="text-sm font-semibold">Estimasi harga<input type="number" min="0" bind:value={ingredientForm.estimated_price} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required /></label>
        <label class="text-sm font-semibold">Perkiraan umur simpan (hari)<input type="number" min="1" max="365" bind:value={ingredientForm.shelf_life_days} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required /></label>
        <button disabled={ingredientForm.processing} class="self-end rounded-xl bg-emerald-600 px-5 py-2.5 font-bold text-white disabled:opacity-50">Tambah Bahan</button>
        {#if ingredientForm.errors.name}<p class="w-full text-sm text-red-600">{ingredientForm.errors.name}</p>{/if}
        {#if ingredientForm.errors.shelf_life_days}<p class="w-full text-sm text-red-600">{ingredientForm.errors.shelf_life_days}</p>{/if}
    </form>

    <section class="mt-6 rounded-3xl bg-white p-5 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
        <h2 class="font-extrabold">Katalog Bahan ({ingredients.length})</h2>
        <div class="mt-3 flex flex-wrap gap-1.5">
            {#each ingredients as ing}
                <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-slate-900">
                    {ing.name} · ±{ing.shelf_life_days} hari
                    <button onclick={() => { if (confirm(`Hapus ${ing.name} dari katalog?`)) router.delete(`/admin/ingredients/${ing.id}`); }} class="font-black text-red-500" aria-label={`Hapus ${ing.name}`}>×</button>
                </span>
            {/each}
        </div>
    </section>
</AppLayout>
