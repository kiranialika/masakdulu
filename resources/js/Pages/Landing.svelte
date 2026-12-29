<script>
    import { Link } from '@inertiajs/svelte';
    import AppLayout from '../Layouts/AppLayout.svelte';
</script>

<AppLayout>
    <section class="rounded-3xl bg-gradient-to-br from-emerald-600 to-teal-500 px-6 py-12 text-white shadow-lg">
        <p class="text-sm font-bold uppercase tracking-widest text-emerald-100">Tema Lingkungan</p>
        <h1 class="mt-2 text-4xl font-black leading-tight sm:text-5xl">Cek dapur dulu,<br />baru belanja.</h1>
        <p class="mt-4 max-w-2xl text-emerald-50">
            Bahan makanan di rumah sering terbuang karena lupa ada stok apa dan mana yang mau kedaluwarsa.
            MasakDulu memantau stok dapurmu dan merekomendasikan resep dari bahan yang tersedia,
            dengan prioritas bahan yang paling dekat kedaluwarsa.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
            <Link href="/register" class="rounded-xl bg-white px-6 py-3 font-bold text-emerald-700 shadow">Mulai Gratis</Link>
            <Link href="/login" class="rounded-xl border border-white/60 px-6 py-3 font-bold text-white">Masuk</Link>
        </div>
    </section>

    <section class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-2xl font-black text-emerald-600">1</p>
            <h2 class="mt-1 font-bold">Catat stok dapur</h2>
            <p class="mt-1 text-sm text-slate-600">Tambahkan bahan dari template umum, lengkap dengan tanggal kedaluwarsa dan lokasi simpan.</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-2xl font-black text-emerald-600">2</p>
            <h2 class="mt-1 font-bold">Lihat rekomendasi resep</h2>
            <p class="mt-1 text-sm text-slate-600">Mesin rekomendasi transparan menghitung persen kecocokan bahan dan memberi bonus untuk bahan yang mau kedaluwarsa.</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-2xl font-black text-emerald-600">3</p>
            <h2 class="mt-1 font-bold">Masak, stok berkurang</h2>
            <p class="mt-1 text-sm text-slate-600">Tandai sudah masak, stok berkurang otomatis, dan dampak hematmu tercatat di dashboard.</p>
        </div>
    </section>

    <section class="mt-8 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="text-xl font-extrabold text-emerald-800">Untuk siapa?</h2>
        <p class="mt-2 text-slate-600">
            Ibu rumah tangga, anak kos, pelajar yang masak sendiri, dan keluarga yang ingin belanja lebih hemat.
            Bahan yang kurang dari resep pilihanmu langsung masuk daftar belanja, jadi tidak ada lagi belanja dobel.
        </p>
        <div class="mt-4 grid gap-3 text-center sm:grid-cols-3">
            <div class="rounded-xl bg-emerald-50 p-4"><p class="font-black text-emerald-700">Lingkungan</p><p class="text-sm text-slate-600">Bahan tidak terbuang percuma</p></div>
            <div class="rounded-xl bg-emerald-50 p-4"><p class="font-black text-emerald-700">Memudahkan</p><p class="text-sm text-slate-600">Tidak bingung masak apa hari ini</p></div>
            <div class="rounded-xl bg-emerald-50 p-4"><p class="font-black text-emerald-700">Menguntungkan</p><p class="text-sm text-slate-600">Hemat uang belanja keluarga</p></div>
        </div>
    </section>
</AppLayout>
