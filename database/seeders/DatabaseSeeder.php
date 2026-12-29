<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@masakdulu.test'],
            ['name' => 'Admin MasakDulu', 'password' => Hash::make('password'), 'role' => 'admin']
        );
        $user = User::updateOrCreate(
            ['email' => 'demo@masakdulu.test'],
            ['name' => 'Pengguna Demo', 'password' => Hash::make('password'), 'role' => 'user']
        );

        // [nama, kategori, satuan, estimasi harga per satuan (Rp), perkiraan umur simpan (hari)]
        // Umur simpan adalah perkiraan pengingat, bukan jaminan keamanan;
        // bahan kemasan tetap mengikuti tanggal kedaluwarsa di kemasan.
        $ingredientData = [
            ['Beras', 'Pokok', 'kg', 14000, 90], ['Telur', 'Protein', 'butir', 2500, 14],
            ['Ayam', 'Protein', 'potong', 12000, 2], ['Tempe', 'Protein', 'papan', 6000, 3],
            ['Tahu', 'Protein', 'buah', 1500, 3], ['Ikan Kembung', 'Protein', 'ekor', 10000, 2],
            ['Bayam', 'Sayur', 'ikat', 4000, 3], ['Kangkung', 'Sayur', 'ikat', 3500, 3],
            ['Wortel', 'Sayur', 'buah', 3000, 14], ['Kentang', 'Sayur', 'buah', 4000, 14],
            ['Buncis', 'Sayur', 'genggam', 5000, 7], ['Kol', 'Sayur', 'buah', 8000, 7],
            ['Tomat', 'Sayur', 'buah', 2500, 7], ['Jagung', 'Sayur', 'buah', 5000, 5],
            ['Bawang Merah', 'Bumbu', 'siung', 800, 30], ['Bawang Putih', 'Bumbu', 'siung', 700, 30],
            ['Cabai Merah', 'Bumbu', 'buah', 600, 7], ['Cabai Rawit', 'Bumbu', 'buah', 400, 7],
            ['Garam', 'Bumbu', 'sdt', 200, 180], ['Gula Pasir', 'Bumbu', 'sdm', 400, 180],
            ['Minyak Goreng', 'Bumbu', 'sdm', 500, 90], ['Kecap Manis', 'Bumbu', 'sdm', 700, 90],
            ['Terasi', 'Bumbu', 'sdt', 1000, 90], ['Lada Bubuk', 'Bumbu', 'sdt', 800, 180],
            ['Tepung Terigu', 'Pokok', 'sdm', 400, 90], ['Mie Kering', 'Pokok', 'keping', 3500, 90],
            ['Santan', 'Bumbu', 'bungkus', 4000, 90], ['Daun Salam', 'Bumbu', 'lembar', 300, 14],
            ['Lengkuas', 'Bumbu', 'ruas', 1500, 14], ['Asam Jawa', 'Bumbu', 'sdm', 1000, 90],
            ['Susu', 'Minuman', 'gelas', 6000, 7], ['Roti Tawar', 'Pokok', 'lembar', 2000, 5],
        ];
        $ingredients = [];
        foreach ($ingredientData as [$name, $category, $unit, $price, $shelfLifeDays]) {
            $ingredients[$name] = Ingredient::updateOrCreate(
                ['name' => $name],
                ['category' => $category, 'default_unit' => $unit, 'estimated_price' => $price, 'shelf_life_days' => $shelfLifeDays]
            );
        }

        // [judul, kategori, menit, porsi, deskripsi, langkah, [[bahan, jumlah, opsional], ...]]
        $recipes = [
            ['Sayur Bening Bayam', 'Sayur', 15, 3, 'Segar dan ringan, penyelamat bayam yang mau layu.',
                "1. Didihkan air, masukkan bawang merah iris dan jagung.\n2. Masukkan bayam, garam, dan gula.\n3. Masak 2 menit, angkat dan sajikan.",
                [['Bayam', 1, 0], ['Jagung', 1, 1], ['Bawang Merah', 3, 0], ['Garam', 1, 0], ['Gula Pasir', 1, 1]]],
            ['Telur Dadar', 'Lauk', 10, 2, 'Lauk andalan anak kos dari bahan yang selalu ada.',
                "1. Kocok telur dengan garam dan bawang.\n2. Panaskan minyak, tuang telur.\n3. Balik sekali, angkat saat matang.",
                [['Telur', 2, 0], ['Bawang Merah', 2, 1], ['Garam', 1, 0], ['Minyak Goreng', 2, 0]]],
            ['Nasi Goreng Rumahan', 'Pokok', 20, 2, 'Menghabiskan nasi sisa jadi menu favorit.',
                "1. Tumis bawang dan cabai.\n2. Masukkan telur, orak-arik.\n3. Masukkan nasi, kecap, garam. Aduk rata.",
                [['Beras', 1, 0], ['Telur', 1, 0], ['Bawang Merah', 3, 0], ['Bawang Putih', 2, 0], ['Kecap Manis', 2, 0], ['Cabai Rawit', 3, 1], ['Minyak Goreng', 2, 0], ['Garam', 1, 0]]],
            ['Tumis Kangkung', 'Sayur', 10, 3, 'Cepat, pedas, dan menghabiskan kangkung segar.',
                "1. Tumis bawang dan cabai.\n2. Masukkan kangkung dan garam.\n3. Masak api besar 2 menit.",
                [['Kangkung', 1, 0], ['Bawang Putih', 2, 0], ['Cabai Merah', 2, 1], ['Garam', 1, 0], ['Minyak Goreng', 1, 0]]],
            ['Sop Ayam Bening', 'Kuah', 40, 4, 'Kuah hangat untuk keluarga dari stok kulkas.',
                "1. Rebus ayam, buang busa.\n2. Masukkan wortel, kentang, bawang.\n3. Bumbui garam dan lada, masak sampai empuk.",
                [['Ayam', 2, 0], ['Wortel', 2, 0], ['Kentang', 2, 0], ['Bawang Putih', 3, 0], ['Garam', 1, 0], ['Lada Bubuk', 1, 1]]],
            ['Mie Goreng Telur', 'Pokok', 15, 2, 'Mie kering dan telur jadi makan malam praktis.',
                "1. Rebus mie, tiriskan.\n2. Tumis bawang, masukkan telur.\n3. Masukkan mie, kecap, garam. Aduk.",
                [['Mie Kering', 1, 0], ['Telur', 1, 0], ['Bawang Putih', 2, 0], ['Kecap Manis', 2, 0], ['Minyak Goreng', 2, 0], ['Garam', 1, 0]]],
            ['Perkedel Kentang', 'Lauk', 30, 4, 'Kentang stok lama berubah jadi lauk gurih.',
                "1. Goreng kentang, haluskan.\n2. Campur telur, bawang, garam, lada.\n3. Bentuk bulat, goreng sampai kecokelatan.",
                [['Kentang', 3, 0], ['Telur', 1, 0], ['Bawang Merah', 3, 1], ['Garam', 1, 0], ['Minyak Goreng', 4, 0]]],
            ['Sambal Terasi', 'Pelengkap', 10, 4, 'Pendamping semua lauk dari cabai stok dapur.',
                "1. Goreng cabai, tomat, bawang, terasi.\n2. Ulek dengan garam dan gula.\n3. Sajikan dengan lauk hangat.",
                [['Cabai Merah', 5, 0], ['Tomat', 1, 0], ['Bawang Merah', 3, 0], ['Terasi', 1, 0], ['Garam', 1, 0], ['Gula Pasir', 1, 1]]],
            ['Ayam Kecap', 'Lauk', 35, 4, 'Manis gurih, disukai semua umur.',
                "1. Tumis bawang, masukkan ayam.\n2. Tuang kecap dan sedikit air.\n3. Masak sampai bumbu meresap.",
                [['Ayam', 3, 0], ['Kecap Manis', 4, 0], ['Bawang Merah', 4, 0], ['Bawang Putih', 3, 0], ['Garam', 1, 0], ['Minyak Goreng', 2, 0]]],
            ['Tempe Orek', 'Lauk', 20, 4, 'Tempe awet diolah manis pedas untuk stok lauk.',
                "1. Goreng tempe iris sampai kering.\n2. Tumis bawang dan cabai, masukkan kecap.\n3. Campur tempe, aduk rata.",
                [['Tempe', 1, 0], ['Kecap Manis', 3, 0], ['Bawang Merah', 3, 0], ['Cabai Merah', 2, 1], ['Gula Pasir', 1, 1], ['Minyak Goreng', 3, 0]]],
            ['Tahu Isi Sayur', 'Camilan', 30, 4, 'Tahu dan sayur sisa jadi camilan renyah.',
                "1. Tumis wortel dan kol iris.\n2. Belah tahu, isi sayur.\n3. Celup adonan tepung, goreng renyah.",
                [['Tahu', 4, 0], ['Wortel', 1, 0], ['Kol', 1, 1], ['Tepung Terigu', 6, 0], ['Bawang Putih', 2, 0], ['Minyak Goreng', 4, 0], ['Garam', 1, 0]]],
            ['Bubur Ayam Sederhana', 'Pokok', 45, 3, 'Beras dan ayam jadi bubur hangat pagi hari.',
                "1. Masak beras dengan air banyak sampai lembut.\n2. Rebus ayam, suwir.\n3. Sajikan bubur dengan ayam dan kecap.",
                [['Beras', 1, 0], ['Ayam', 1, 0], ['Bawang Putih', 2, 1], ['Garam', 1, 0], ['Kecap Manis', 1, 1]]],
            ['Omelet Sayur', 'Lauk', 12, 2, 'Telur plus sayur sisa, sarapan bergizi.',
                "1. Kocok telur, masukkan wortel parut dan kol iris.\n2. Bumbui garam dan lada.\n3. Goreng api kecil sampai matang.",
                [['Telur', 2, 0], ['Wortel', 1, 0], ['Kol', 1, 1], ['Garam', 1, 0], ['Minyak Goreng', 1, 0]]],
            ['Capcay Rumahan', 'Sayur', 20, 4, 'Campuran sayur stok kulkas dalam satu wajan.',
                "1. Tumis bawang putih.\n2. Masukkan wortel, buncis, kol.\n3. Bumbui garam, lada, sedikit air. Masak sebentar.",
                [['Wortel', 2, 0], ['Buncis', 1, 0], ['Kol', 1, 0], ['Bawang Putih', 3, 0], ['Garam', 1, 0], ['Lada Bubuk', 1, 1], ['Minyak Goreng', 2, 0]]],
            ['Bakwan Sayur', 'Camilan', 25, 4, 'Sayur sisa dan tepung jadi gorengan favorit.',
                "1. Campur tepung, air, garam, bawang.\n2. Masukkan wortel dan kol iris.\n3. Goreng sesendok demi sesendok sampai renyah.",
                [['Tepung Terigu', 8, 0], ['Wortel', 1, 0], ['Kol', 1, 0], ['Bawang Merah', 2, 1], ['Garam', 1, 0], ['Minyak Goreng', 5, 0]]],
            ['Sayur Asem', 'Kuah', 30, 4, 'Segar asam, menghabiskan aneka sayur.',
                "1. Didihkan air dengan asam, salam, lengkuas.\n2. Masukkan jagung, buncis, wortel.\n3. Bumbui garam dan gula.",
                [['Jagung', 1, 0], ['Buncis', 1, 0], ['Wortel', 1, 1], ['Asam Jawa', 1, 0], ['Daun Salam', 2, 1], ['Garam', 1, 0], ['Gula Pasir', 1, 1]]],
            ['Ikan Goreng Bumbu', 'Lauk', 25, 3, 'Ikan stok freezer digoreng gurih sederhana.',
                "1. Lumuri ikan dengan garam dan bawang halus.\n2. Diamkan 10 menit.\n3. Goreng sampai kering keemasan.",
                [['Ikan Kembung', 2, 0], ['Bawang Putih', 3, 0], ['Garam', 1, 0], ['Minyak Goreng', 4, 0]]],
            ['Perkedel Jagung', 'Lauk', 20, 4, 'Jagung manis jadi perkedel renyah.',
                "1. Pipil jagung, campur tepung dan telur.\n2. Bumbui bawang dan garam.\n3. Goreng sampai keemasan.",
                [['Jagung', 2, 0], ['Tepung Terigu', 5, 0], ['Telur', 1, 0], ['Bawang Merah', 2, 1], ['Garam', 1, 0], ['Minyak Goreng', 4, 0]]],
            ['Tumis Buncis Wortel', 'Sayur', 15, 3, 'Dua sayur stok jadi tumisan warna-warni.',
                "1. Tumis bawang dan cabai.\n2. Masukkan buncis dan wortel.\n3. Bumbui garam, masak sebentar.",
                [['Buncis', 1, 0], ['Wortel', 1, 0], ['Bawang Putih', 2, 0], ['Cabai Merah', 1, 1], ['Garam', 1, 0], ['Minyak Goreng', 1, 0]]],
            ['Sup Telur Tomat', 'Kuah', 15, 2, 'Kuah cepat dari telur dan tomat yang mau lembek.',
                "1. Tumis bawang, masukkan tomat sampai layu.\n2. Tuang air, didihkan.\n3. Tuang kocokan telur sambil diaduk, bumbui garam.",
                [['Telur', 2, 0], ['Tomat', 2, 0], ['Bawang Putih', 2, 1], ['Garam', 1, 0], ['Minyak Goreng', 1, 0]]],
        ];

        foreach ($recipes as [$title, $category, $minutes, $servings, $description, $instructions, $needs]) {
            $recipe = Recipe::updateOrCreate(
                ['title' => $title],
                ['category' => $category, 'cooking_minutes' => $minutes, 'servings' => $servings,
                 'description' => $description, 'instructions' => $instructions,
                 // Foto lokal di public/images/recipes (Unsplash/Wikimedia Commons, bebas pakai).
                 'image_url' => '/images/recipes/'.Str::slug($title).'.jpg']
            );
            $recipe->ingredients()->delete();
            foreach ($needs as [$name, $qty, $optional]) {
                $ingredient = $ingredients[$name];
                $recipe->ingredients()->create([
                    'ingredient_id' => $ingredient->id,
                    'name' => $name,
                    'quantity' => $qty,
                    'unit' => $ingredient->default_unit,
                    'is_optional' => (bool) $optional,
                ]);
            }
        }

        // Stok demo dengan tanggal relatif agar status selalu masuk akal saat demo.
        if ($user->pantryItems()->count() === 0) {
            $pantry = [
                // [bahan, jumlah, hari sampai kedaluwarsa, lokasi]
                ['Bayam', 1, 1, 'Kulkas'], ['Kangkung', 1, 2, 'Kulkas'],
                ['Telur', 6, 9, 'Kulkas'], ['Ayam', 2, 3, 'Freezer'],
                ['Tempe', 1, 2, 'Kulkas'], ['Tahu', 4, 4, 'Kulkas'],
                ['Wortel', 3, 6, 'Kulkas'], ['Kentang', 4, 12, 'Dapur'],
                ['Beras', 3, 60, 'Dapur'], ['Tomat', 3, 2, 'Kulkas'],
                ['Jagung', 2, 5, 'Kulkas'], ['Buncis', 1, 4, 'Kulkas'],
                ['Bawang Merah', 10, 20, 'Dapur'], ['Bawang Putih', 8, 25, 'Dapur'],
                ['Cabai Merah', 6, 5, 'Kulkas'], ['Cabai Rawit', 10, 5, 'Kulkas'],
                ['Garam', 20, 180, 'Dapur'], ['Gula Pasir', 10, 120, 'Dapur'],
                ['Minyak Goreng', 20, 90, 'Dapur'], ['Kecap Manis', 10, 90, 'Dapur'],
                ['Tepung Terigu', 15, 60, 'Dapur'], ['Susu', 1, -1, 'Kulkas'],
            ];
            foreach ($pantry as [$name, $qty, $days, $location]) {
                $ingredient = $ingredients[$name];
                $user->pantryItems()->create([
                    'ingredient_id' => $ingredient->id,
                    'name' => $name,
                    'quantity' => $qty,
                    'unit' => $ingredient->default_unit,
                    'purchase_date' => now()->subDays(2)->toDateString(),
                    'expiry_date' => now()->addDays($days)->toDateString(),
                    'location' => $location,
                    'estimated_price' => $ingredient->estimated_price * $qty,
                ]);
            }

            $user->shoppingListItems()->create(['name' => 'Santan', 'quantity' => 1, 'unit' => 'bungkus']);
            $user->shoppingListItems()->create(['name' => 'Daun Salam', 'quantity' => 5, 'unit' => 'lembar']);

            $sayurBening = Recipe::where('title', 'Sayur Bening Bayam')->first();
            $telurDadar = Recipe::where('title', 'Telur Dadar')->first();
            $user->cookingLogs()->create([
                'recipe_id' => $sayurBening?->id, 'cooked_at' => now()->subDays(3),
                'saved_estimated_amount' => 9500, 'rescued_items_count' => 2,
            ]);
            $user->cookingLogs()->create([
                'recipe_id' => $telurDadar?->id, 'cooked_at' => now()->subDays(1),
                'saved_estimated_amount' => 7200, 'rescued_items_count' => 1,
            ]);
        }
    }
}
