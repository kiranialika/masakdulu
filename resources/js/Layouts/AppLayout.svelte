<script>
    import { Link, page, router } from '@inertiajs/svelte';
    let { children } = $props();
    const user = $derived(page.props.auth?.user);
    const flash = $derived(page.props.flash?.success);
    const url = $derived(page.url);
    const nav = [
        { href: '/dashboard', label: 'Beranda' },
        { href: '/pantry', label: 'Stok Dapur' },
        { href: '/recipes', label: 'Resep' },
        { href: '/shopping', label: 'Belanja' },
    ];
</script>

<div class="min-h-screen text-slate-900">
    <header class="sticky top-0 z-10 border-b border-sky-100 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
            <Link href={user ? '/dashboard' : '/'} class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-amber-300 text-lg font-black text-slate-900 shadow-[0_8px_20px_rgba(245,158,11,0.35)]">M</span>
                <span class="leading-tight">
                    <span class="block font-extrabold text-slate-900">MasakDulu</span>
                    <span class="block text-[11px] text-slate-500">Cek dapur dulu, baru belanja</span>
                </span>
            </Link>
            {#if user}
                <div class="flex items-center gap-3 text-sm">
                    <span class="hidden text-slate-600 sm:block">Halo, <b>{user.name}</b></span>
                    {#if user.role === 'admin'}
                        <Link href="/admin" class="rounded-lg bg-amber-100 px-3 py-1.5 font-semibold text-amber-800">Admin</Link>
                    {/if}
                    <button onclick={() => router.post('/logout')} class="rounded-full bg-white px-3 py-1.5 font-semibold text-slate-700 shadow-[0_6px_18px_rgba(2,132,199,0.10)]">Keluar</button>
                </div>
            {:else}
                <div class="flex gap-2 text-sm">
                    <Link href="/login" class="rounded-lg px-3 py-1.5 font-semibold text-sky-700">Masuk</Link>
                    <Link href="/register" class="rounded-lg bg-emerald-600 px-3 py-1.5 font-semibold text-white">Daftar</Link>
                </div>
            {/if}
        </div>
        {#if user}
            <nav class="mx-auto flex max-w-5xl gap-1 overflow-x-auto px-4 pb-2">
                {#each nav as item}
                    <Link href={item.href} class="whitespace-nowrap rounded-full px-4 py-1.5 text-sm font-semibold {url.startsWith(item.href) ? 'bg-emerald-600 text-white' : 'bg-white text-slate-700 shadow-[0_6px_18px_rgba(2,132,199,0.10)]'}">{item.label}</Link>
                {/each}
            </nav>
        {/if}
    </header>

    <main class="mx-auto max-w-5xl px-4 py-6">
        {#if flash}
            <div class="mb-4 rounded-xl border border-sky-200 bg-sky-100 px-4 py-3 text-sm font-medium text-slate-900">{flash}</div>
        {/if}
        {@render children()}
    </main>

    <footer class="mx-auto max-w-5xl px-4 pb-8 text-center text-xs text-slate-500">
        MasakDulu — mengurangi bahan makanan terbuang dari dapur rumah. Tanggal kedaluwarsa berasal dari input pengguna.
    </footer>
</div>
