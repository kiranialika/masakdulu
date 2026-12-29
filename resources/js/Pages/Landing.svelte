<script>
    import { Link } from '@inertiajs/svelte';
    import AppLayout from '../Layouts/AppLayout.svelte';
</script>

<AppLayout>
    <section class="overflow-hidden rounded-[2rem] bg-white shadow-[0_16px_44px_rgba(2,132,199,0.14)]">
        <div class="grid items-center gap-0 sm:grid-cols-2">
            <div class="px-6 py-10 sm:px-10">
                <p class="inline-block rounded-full bg-amber-300 px-3 py-1 text-xs font-black uppercase tracking-widest text-slate-900">Tema Lingkungan</p>
                <h1 class="mt-4 text-4xl font-black leading-tight text-slate-900 sm:text-5xl">Cek dapur dulu,<br />baru belanja.</h1>
                <p class="mt-4 max-w-xl text-slate-600">
                    Bahan makanan di rumah sering terbuang karena lupa ada stok apa dan mana yang mau kedaluwarsa.
                    MasakDulu memantau stok dapurmu dan merekomendasikan resep dari bahan yang tersedia,
                    dengan prioritas bahan yang paling dekat kedaluwarsa.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <Link href="/register" class="rounded-full bg-emerald-600 px-6 py-3 font-bold text-white shadow-[0_10px_24px_rgba(5,150,105,0.35)]">Mulai Gratis</Link>
                    <Link href="/login" class="rounded-full bg-sky-100 px-6 py-3 font-bold text-slate-900">Masuk</Link>
                </div>
            </div>
            <img src="/images/recipes/hero-dapur.jpg" alt="Bahan makanan segar di dapur" class="h-64 w-full object-cover sm:h-full sm:min-h-[420px]" />
        </div>
    </section>

    <section class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-3xl bg-white p-5 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
            <p class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-amber-300 text-lg font-black text-slate-900">1</p>
            <h2 class="mt-1 font-bold">Catat stok dapur</h2>
            <p class="mt-1 text-sm text-slate-600">Tambahkan bahan dari template umum, lengkap dengan tanggal kedaluwarsa dan lokasi simpan.</p>
        </div>
        <div class="rounded-3xl bg-white p-5 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
            <p class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-amber-300 text-lg font-black text-slate-900">2</p>
            <h2 class="mt-1 font-bold">Lihat rekomendasi resep</h2>
            <p class="mt-1 text-sm text-slate-600">Mesin rekomendasi transparan menghitung persen kecocokan bahan dan memberi bonus untuk bahan yang mau kedaluwarsa.</p>
        </div>
        <div class="rounded-3xl bg-white p-5 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
            <p class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-amber-300 text-lg font-black text-slate-900">3</p>
            <h2 class="mt-1 font-bold">Masak, stok berkurang</h2>
            <p class="mt-1 text-sm text-slate-600">Tandai sudah masak, stok berkurang otomatis, dan dampak hematmu tercatat di dashboard.</p>
        </div>
    </section>

    <section class="mt-8 rounded-3xl bg-white p-6 shadow-[0_12px_32px_rgba(2,132,199,0.10)]">
        <h2 class="text-xl font-extrabold text-slate-900">Untuk siapa?</h2>
        <p class="mt-2 text-slate-600">
            Ibu rumah tangga, anak kos, pelajar yang masak sendiri, dan keluarga yang ingin belanja lebih hemat.
            Bahan yang kurang dari resep pilihanmu langsung masuk daftar belanja, jadi tidak ada lagi belanja dobel.
        </p>
        <div class="mt-4 grid gap-3 text-center sm:grid-cols-3">
            <div class="rounded-2xl bg-amber-100 p-4"><p class="font-black text-slate-900">Lingkungan</p><p class="text-sm text-slate-600">Bahan tidak terbuang percuma</p></div>
            <div class="rounded-2xl bg-amber-100 p-4"><p class="font-black text-slate-900">Memudahkan</p><p class="text-sm text-slate-600">Tidak bingung masak apa hari ini</p></div>
            <div class="rounded-2xl bg-amber-100 p-4"><p class="font-black text-slate-900">Menguntungkan</p><p class="text-sm text-slate-600">Hemat uang belanja keluarga</p></div>
        </div>
    </section>
</AppLayout>
