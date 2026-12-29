<script>
    import { Link } from '@inertiajs/svelte';
</script>

<footer class="glass-panel mt-8 rounded-[2rem] px-6 py-8 sm:px-10">
    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
        <div class="lg:col-span-2">
            <div class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-amber-300 text-lg font-black text-slate-900 shadow-[0_8px_20px_rgba(245,158,11,0.35)]">M</span>
                <span class="leading-tight">
                    <span class="block font-extrabold text-slate-900">MasakDulu</span>
                    <span class="block text-[11px] text-slate-500">Cek dapur dulu, baru belanja</span>
                </span>
            </div>
            <p class="mt-3 max-w-sm text-sm leading-relaxed text-slate-600">
                Aplikasi web untuk memantau stok bahan makanan di rumah dan merekomendasikan resep dari bahan
                yang tersedia, dengan prioritas bahan yang paling dekat kedaluwarsa, supaya bahan tidak terbuang percuma.
            </p>
        </div>

        <nav aria-label="Tautan akun">
            <h3 class="text-sm font-extrabold uppercase tracking-wide text-slate-900">Mulai</h3>
            <ul class="mt-3 space-y-2 text-sm font-semibold">
                <li><Link href="/login" class="text-sky-700 hover:text-sky-900 hover:underline">Masuk</Link></li>
                <li><Link href="/register" class="text-sky-700 hover:text-sky-900 hover:underline">Daftar</Link></li>
            </ul>
        </nav>

        <nav aria-label="Tautan bagian beranda">
            <h3 class="text-sm font-extrabold uppercase tracking-wide text-slate-900">Jelajahi</h3>
            <ul class="mt-3 space-y-2 text-sm font-semibold">
                <li><a href="#cara-kerja" class="text-sky-700 hover:text-sky-900 hover:underline">Cara Kerja</a></li>
                <li><a href="#fitur" class="text-sky-700 hover:text-sky-900 hover:underline">Fitur</a></li>
                <li><a href="#faq" class="text-sky-700 hover:text-sky-900 hover:underline">FAQ</a></li>
            </ul>
        </nav>
    </div>

    <div class="mt-8 grid gap-4 border-t border-white/60 pt-6 text-sm text-slate-600 sm:grid-cols-2">
        <div>
            <p class="font-semibold text-slate-900">Karya untuk Traspac Competition 2027, bidang Web/Mobile Apps, tema Lingkungan.</p>
            <p class="mt-1">Dibuat oleh Kirani Alika Putri, SMK Telkom Sidoarjo, kelas 12 TJAT 1.</p>
        </div>
        <div class="sm:text-right">
            <a href="https://github.com/kiranialika/masakdulu" target="_blank" rel="noopener noreferrer" class="font-semibold text-sky-700 hover:text-sky-900 hover:underline">github.com/kiranialika/masakdulu</a>
            <p class="mt-1">Tanggal kedaluwarsa berasal dari input pengguna dan sifatnya pengingat.</p>
        </div>
    </div>

    <p class="mt-6 text-center text-xs text-slate-500">&copy; 2026 MasakDulu. Cek dapur dulu, baru belanja.</p>
</footer>
