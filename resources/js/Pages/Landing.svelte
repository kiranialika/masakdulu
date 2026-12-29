<script>
    import { Link } from '@inertiajs/svelte';
    import AppLayout from '../Layouts/AppLayout.svelte';
    import LandingFooter from '../Components/LandingFooter.svelte';
</script>

<AppLayout footer={false}>
    <section class="glass-panel overflow-hidden rounded-[2rem]">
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
                    <Link href="/login" class="glass-chip rounded-full px-6 py-3 font-bold text-slate-900">Masuk</Link>
                </div>
            </div>
            <img src="/images/recipes/hero-dapur.jpg" alt="Bahan makanan segar di dapur" class="h-64 w-full object-cover sm:h-full sm:min-h-[420px]" />
        </div>
    </section>

    <section id="cara-kerja" class="mt-8 grid scroll-mt-24 gap-4 sm:grid-cols-3">
        <div class="glass-card rounded-3xl p-5">
            <p class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-amber-300 text-lg font-black text-slate-900">1</p>
            <h2 class="mt-1 font-bold">Catat stok dapur</h2>
            <p class="mt-1 text-sm text-slate-600">Tambahkan bahan dari template umum, lengkap dengan tanggal kedaluwarsa dan lokasi simpan.</p>
        </div>
        <div class="glass-card rounded-3xl p-5">
            <p class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-amber-300 text-lg font-black text-slate-900">2</p>
            <h2 class="mt-1 font-bold">Lihat rekomendasi resep</h2>
            <p class="mt-1 text-sm text-slate-600">Mesin rekomendasi transparan menghitung persen kecocokan bahan dan memberi bonus untuk bahan yang mau kedaluwarsa.</p>
        </div>
        <div class="glass-card rounded-3xl p-5">
            <p class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-amber-300 text-lg font-black text-slate-900">3</p>
            <h2 class="mt-1 font-bold">Masak, stok berkurang</h2>
            <p class="mt-1 text-sm text-slate-600">Tandai sudah masak, stok berkurang otomatis, dan dampak hematmu tercatat di dashboard.</p>
        </div>
    </section>

    <section class="mt-8 glass-card rounded-3xl p-6">
        <h2 class="text-xl font-extrabold text-slate-900">Untuk siapa?</h2>
        <p class="mt-2 text-slate-600">
            Ibu rumah tangga, anak kos, pelajar yang masak sendiri, dan keluarga yang ingin belanja lebih hemat.
            Bahan yang kurang dari resep pilihanmu langsung masuk daftar belanja, jadi tidak ada lagi belanja dobel.
        </p>
        <div class="mt-4 grid gap-3 text-center sm:grid-cols-3">
            <div class="glass-amber rounded-2xl p-4"><p class="font-black text-slate-900">Lingkungan</p><p class="text-sm text-slate-600">Bahan tidak terbuang percuma</p></div>
            <div class="glass-amber rounded-2xl p-4"><p class="font-black text-slate-900">Memudahkan</p><p class="text-sm text-slate-600">Tidak bingung masak apa hari ini</p></div>
            <div class="glass-amber rounded-2xl p-4"><p class="font-black text-slate-900">Menguntungkan</p><p class="text-sm text-slate-600">Hemat uang belanja keluarga</p></div>
        </div>
    </section>

    <section id="fitur" class="mt-8 scroll-mt-24">
        <h2 class="text-xl font-extrabold text-slate-900">Fitur unggulan</h2>
        <p class="mt-1 text-sm text-slate-600">Semua dirancang supaya bahan yang sudah ada di rumah terpakai sebelum terbuang.</p>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div class="glass-card rounded-3xl p-5">
                <p class="inline-block rounded-full bg-amber-300 px-3 py-1 text-xs font-black uppercase tracking-wide text-slate-900">Stok Dapur</p>
                <h3 class="mt-3 font-bold text-slate-900">Perkiraan kedaluwarsa per jenis bahan</h3>
                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                    Tambah bahan lewat template, tanggal kedaluwarsanya terisi otomatis sesuai jenisnya: bayam sekitar 3 hari,
                    ayam 2 hari, telur 14 hari, bumbu kering jauh lebih lama. Tanggalnya tetap bisa kamu ubah.
                </p>
            </div>
            <div class="glass-card rounded-3xl p-5">
                <p class="inline-block rounded-full bg-amber-300 px-3 py-1 text-xs font-black uppercase tracking-wide text-slate-900">Masak Sekarang</p>
                <h3 class="mt-3 font-bold text-slate-900">Rekomendasi resep yang transparan</h3>
                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                    Setiap resep menunjukkan persen bahan yang sudah kamu punya. Bahan cocok yang mau kedaluwarsa
                    menaikkan skornya, bahan yang kurang menurunkannya, jadi urutan rekomendasinya bisa dijelaskan.
                </p>
            </div>
            <div class="glass-card rounded-3xl p-5">
                <p class="inline-block rounded-full bg-amber-300 px-3 py-1 text-xs font-black uppercase tracking-wide text-slate-900">Daftar Belanja</p>
                <h3 class="mt-3 font-bold text-slate-900">Bahan kurang langsung jadi daftar belanja</h3>
                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                    Kurang satu-dua bahan untuk resep pilihanmu? Masukkan ke daftar belanja dari halaman resep,
                    jadi kamu hanya membeli yang benar-benar kurang dan tidak belanja dobel.
                </p>
            </div>
            <div class="glass-card rounded-3xl p-5">
                <p class="inline-block rounded-full bg-amber-300 px-3 py-1 text-xs font-black uppercase tracking-wide text-slate-900">Dashboard Dampak</p>
                <h3 class="mt-3 font-bold text-slate-900">Bahan terselamatkan dan estimasi hemat</h3>
                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                    Setiap kali kamu menandai sudah masak, stok berkurang otomatis dan dashboard mencatat bahan
                    yang terselamatkan beserta estimasi rupiah yang hemat.
                </p>
            </div>
        </div>
    </section>

    <section id="faq" class="mt-8 glass-card scroll-mt-24 rounded-3xl p-6">
        <h2 class="text-xl font-extrabold text-slate-900">Sering ditanyakan</h2>
        <div class="mt-4 space-y-3">
            <details class="glass-soft rounded-2xl px-4 py-3">
                <summary class="cursor-pointer font-bold text-slate-900">Kalau tidak tahu tanggal kedaluwarsanya, bagaimana?</summary>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Untuk bahan kemasan, pakai tanggal yang tercetak di kemasan. Untuk bahan segar, MasakDulu mengisi
                    perkiraan umur simpan per jenis bahan dari tanggal kamu menambahkannya, dan tanggal itu bisa diubah.
                    Statusnya bersifat pengingat, bukan jaminan keamanan, jadi tetap cek bau dan tekstur bahan sebelum memasak.
                </p>
            </details>
            <details class="glass-soft rounded-2xl px-4 py-3">
                <summary class="cursor-pointer font-bold text-slate-900">Apakah MasakDulu memakai AI?</summary>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Bukan AI generatif. Rekomendasinya dihitung mesin rekomendasi berbasis aturan yang transparan:
                    persen kecocokan bahan, bonus urgensi untuk bahan yang mau kedaluwarsa, dan penalti bahan yang kurang.
                    Hasilnya selalu bisa ditelusuri dari stok dan resep di database.
                </p>
            </details>
            <details class="glass-soft rounded-2xl px-4 py-3">
                <summary class="cursor-pointer font-bold text-slate-900">Resepnya dari mana?</summary>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Resep berasal dari database MasakDulu yang dikelola admin, berisi resep Indonesia sederhana lengkap
                    dengan bahan dan langkah masaknya. Sistem mencocokkan resep itu dengan stok dapurmu.
                </p>
            </details>
            <details class="glass-soft rounded-2xl px-4 py-3">
                <summary class="cursor-pointer font-bold text-slate-900">Apakah gratis? Siapa saja yang bisa pakai?</summary>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Gratis. MasakDulu dibuat untuk keluarga, ibu rumah tangga, anak kos, dan pelajar yang masak sendiri,
                    siapa pun yang ingin bahan di rumah terpakai sebelum terbuang dan belanja tidak dobel.
                </p>
            </details>
        </div>
    </section>

    <section class="glass-amber mt-8 rounded-[2rem] px-6 py-8 text-center sm:px-10">
        <h2 class="text-2xl font-black text-slate-900">Mulai dari stok yang sudah ada di dapurmu</h2>
        <p class="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-slate-700">
            Catat bahanmu hari ini, lihat mana yang mau kedaluwarsa, dan masak dulu sebelum belanja lagi.
        </p>
        <div class="mt-5 flex flex-wrap justify-center gap-3">
            <Link href="/register" class="rounded-full bg-emerald-600 px-6 py-3 font-bold text-white shadow-[0_10px_24px_rgba(5,150,105,0.35)]">Daftar Gratis</Link>
            <Link href="/login" class="glass-chip rounded-full px-6 py-3 font-bold text-slate-900">Masuk</Link>
        </div>
    </section>

    <LandingFooter />
</AppLayout>
