# MasakDulu

**Cek dapur dulu, baru belanja.**

MasakDulu adalah aplikasi web untuk memantau stok bahan makanan di rumah dan
merekomendasikan resep dari bahan yang tersedia, dengan prioritas bahan yang
paling dekat kedaluwarsa. Tujuannya mengurangi bahan makanan terbuang
(tema Lingkungan), memudahkan keluarga dan anak kos menentukan menu, dan
menghemat uang belanja.

Karya untuk Traspac Competition 2027, bidang Web/Mobile Apps, tema Lingkungan.

## Fitur

- **Stok Dapur** — catat bahan, jumlah, satuan, lokasi simpan, dan tanggal
  kedaluwarsa. Status otomatis: **Segar** (kedaluwarsa > 2 hari),
  **Perhatian** (0–2 hari), **Kedaluwarsa** (sudah lewat). Ada tambah cepat
  dari katalog 32 bahan umum Indonesia: tanggal kedaluwarsa terisi otomatis
  dari perkiraan umur simpan per jenis bahan (mis. bayam/kangkung ±3 hari,
  ayam/ikan segar ±2 hari, telur ±14 hari, beras/bumbu kering ±90–180 hari)
  dan tetap bisa diubah pengguna.
- **Masak Sekarang** — rekomendasi resep teratas di dashboard berdasarkan
  kecocokan bahan dan urgensi kedaluwarsa.
- **Resep** — 20 resep Indonesia sederhana dengan foto makanan, persen
  kecocokan terhadap stokmu, tanda bahan tersedia/kurang, dan langkah masak.
  Foto disimpan lokal di `public/images/recipes/` (sumber bebas pakai
  Unsplash dan Wikimedia Commons), jadi tidak bergantung hotlink.
- **Sudah Masak Ini** — stok bahan yang terpakai berkurang otomatis dan
  dampak tercatat: bahan terselamatkan dan estimasi rupiah hemat.
- **Daftar Belanja** — bahan yang kurang dari resep pilihan masuk daftar
  belanja, jadi belanja tidak dobel dengan stok di rumah.
- **Admin** — ringkasan sistem, kelola resep dan katalog bahan.
- Autentikasi session Laravel dengan role `user` dan `admin`; pengguna hanya
  dapat mengakses data miliknya (authorization di server).

## Mesin rekomendasi (transparan, bukan AI generatif)

Rekomendasi dihitung dengan aturan yang terbuka di
`app/Services/RecipeRecommendationService.php`:

- `match_percent = bahan wajib tersedia (belum kedaluwarsa) ÷ total bahan wajib × 100`
- `score = match_percent + (5 × bahan cocok yang kedaluwarsa ≤ 2 hari) − (2 × bahan wajib yang kurang)`

Resep diurutkan dari score tertinggi. Tidak ada model AI generatif dan tidak
ada resep yang dikarang sistem; semua resep berasal dari database yang
dikelola admin.

## Batas jujur

- Perkiraan umur simpan per jenis bahan hanya pengingat agar bahan tidak
  terbuang, bukan jaminan keamanan pangan. Untuk bahan kemasan, pakai
  tanggal kedaluwarsa yang tercetak di kemasan; untuk bahan segar,
  sesuaikan tanggal perkiraan dengan kondisi bahan dan tetap cek bau serta
  teksturnya sebelum memasak. Aplikasi tidak mendeteksi kesegaran bahan
  dari kamera.
- Estimasi hemat dihitung dari estimasi harga bahan yang tercatat, bukan
  harga pasar real-time.
- Resep adalah resep rumahan umum dari database aplikasi.

## Teknologi

- Laravel 13, Inertia.js, Svelte 5, Tailwind CSS 4, SQLite
- PHP 8.3+, Composer, Node.js 20+

## Instalasi

```bash
git clone <url-repo-ini>
cd masakdulu
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Pastikan `.env` memakai SQLite (bawaan):

```env
DB_CONNECTION=sqlite
```

Lalu siapkan database dan data demo:

```bash
touch database/database.sqlite
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000 di browser.

Untuk pengembangan frontend dengan hot reload, jalankan `npm run dev` di
terminal terpisah.

## Akun demo

| Role  | Email                  | Kata sandi |
|-------|------------------------|------------|
| User  | demo@masakdulu.test    | password   |
| Admin | admin@masakdulu.test   | password   |

Akun user demo sudah berisi stok dapur contoh (termasuk bayam yang
kedaluwarsa besok) dan riwayat masak, sehingga dashboard langsung hidup.
Tanggal stok demo dibuat relatif terhadap hari seeding, jadi status
segar/perhatian/kedaluwarsa selalu masuk akal saat demo kapan pun.

## Alur demo 1 menit

1. Masuk sebagai user demo. Dashboard menunjukkan total stok dan bahan yang
   perlu perhatian.
2. Bagian **Masak Sekarang** merekomendasikan Sayur Bening Bayam 100% cocok
   karena bayam mau kedaluwarsa.
3. Buka resepnya: bahan tersedia/kurang ditandai jelas.
4. Tekan **Sudah Masak Ini**: stok berkurang dan dampak hemat bertambah.
5. Buka resep lain yang bahannya kurang, tekan **Tambah Bahan Kurang ke
   Daftar Belanja**, lalu centang item di daftar belanja.
6. Masuk sebagai admin untuk menunjukkan pengelolaan resep dan katalog bahan.

## Pengujian

```bash
php artisan test
npm run build
```

Tes mencakup urutan rekomendasi (cocok penuh di atas yang kurang), bonus
urgensi bahan mau kedaluwarsa, status kedaluwarsa, masak mengurangi stok dan
mencatat dampak, kepemilikan data antar pengguna, dan route khusus admin.
