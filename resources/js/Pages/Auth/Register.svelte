<script>
    import { Link, useForm } from '@inertiajs/svelte';
    import AppLayout from '../../Layouts/AppLayout.svelte';
    const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });
    function submit(e) { e.preventDefault(); form.post('/register'); }
</script>

<AppLayout>
    <div class="mx-auto max-w-md rounded-3xl bg-white p-6 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
        <h1 class="text-2xl font-extrabold text-slate-900">Daftar</h1>
        <p class="mt-1 text-sm text-slate-600">Buat akun untuk mulai memantau stok dapurmu.</p>
        <form onsubmit={submit} class="mt-5 space-y-4">
            <label class="block text-sm font-semibold">Nama
                <input bind:value={form.name} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required />
                {#if form.errors.name}<span class="text-sm text-red-600">{form.errors.name}</span>{/if}
            </label>
            <label class="block text-sm font-semibold">Email
                <input type="email" bind:value={form.email} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required />
                {#if form.errors.email}<span class="text-sm text-red-600">{form.errors.email}</span>{/if}
            </label>
            <label class="block text-sm font-semibold">Kata sandi
                <input type="password" bind:value={form.password} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required />
                {#if form.errors.password}<span class="text-sm text-red-600">{form.errors.password}</span>{/if}
            </label>
            <label class="block text-sm font-semibold">Ulangi kata sandi
                <input type="password" bind:value={form.password_confirmation} class="mt-1 w-full rounded-xl border border-sky-200 bg-sky-50/60 px-3 py-2" required />
            </label>
            <button disabled={form.processing} class="w-full rounded-xl bg-emerald-600 py-3 font-bold text-white disabled:opacity-50">Daftar</button>
        </form>
        <p class="mt-4 text-sm text-slate-600">Sudah punya akun? <Link href="/login" class="font-bold text-sky-700">Masuk</Link></p>
    </div>
</AppLayout>
