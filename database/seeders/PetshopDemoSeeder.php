<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PetshopDemoSeeder extends Seeder
{
    /**
     * Mengisi kategori, 30 produk, batch stok, serta contoh transaksi.
     * Tidak menghapus atau mengubah akun users yang sudah ada.
     * Aman dijalankan ulang: kategori/produk/transaksi memakai kunci unik.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            $categories = [
                'Makanan Kucing' => 'makanan-kucing',
                'Makanan Anjing' => 'makanan-anjing',
                'Pasir & Toilet' => 'pasir-toilet',
                'Vitamin & Kesehatan' => 'vitamin-kesehatan',
                'Perawatan Hewan' => 'perawatan-hewan',
                'Aksesori & Mainan' => 'aksesori-mainan',
            ];

            foreach ($categories as $name => $slug) {
                DB::table('categories')->updateOrInsert(
                    ['slug' => $slug],
                    ['name' => $name, 'updated_at' => $now, 'created_at' => $now]
                );
            }

            $categoryIds = DB::table('categories')
                ->whereIn('slug', array_values($categories))
                ->pluck('id', 'slug');

            // category slug, name, price, stock, pet_type, min_age, max_age,
            // size, composition, usage instructions, description
            $products = [
                ['makanan-kucing','Whiskas Adult Tuna 1kg',65000,35,'Kucing',12,null,'1 kg','Ikan tuna, protein, vitamin dan mineral','Berikan sesuai panduan porsi pada kemasan.','Makanan kering untuk kucing dewasa dengan rasa tuna.'],
                ['makanan-kucing','Me-O Adult Seafood 1.2kg',78000,30,'Kucing',12,null,'1,2 kg','Ikan laut, protein, lemak, vitamin','Sajikan kering dan sediakan air minum.','Makanan kucing dewasa rasa seafood.'],
                ['makanan-kucing','Royal Canin Kitten 2kg',230000,18,'Kucing',2,12,'2 kg','Protein unggas, lemak, vitamin dan mineral','Untuk anak kucing usia 2–12 bulan.','Nutrisi khusus untuk pertumbuhan anak kucing.'],
                ['makanan-kucing','Royal Canin Persian Adult 2kg',265000,14,'Kucing',12,null,'2 kg','Protein, serat, vitamin dan mineral','Ikuti takaran berdasarkan berat badan.','Makanan untuk kebutuhan kucing ras Persia dewasa.'],
                ['makanan-kucing','Cat Choize Adult Tuna 1kg',52000,32,'Kucing',12,null,'1 kg','Tuna, protein, vitamin','Berikan bertahap sesuai porsi harian.','Makanan ekonomis untuk kucing dewasa.'],
                ['makanan-kucing','Pro Plan Kitten Chicken 1.5kg',198000,16,'Kucing',2,12,'1,5 kg','Ayam, protein, DHA, vitamin','Sajikan sesuai tabel pemberian pada kemasan.','Makanan anak kucing dengan protein ayam.'],
                ['makanan-kucing','Felibite Adult Salmon 1kg',48000,25,'Kucing',12,null,'1 kg','Salmon, protein, vitamin','Sediakan air bersih setiap saat.','Makanan kering rasa salmon untuk kucing dewasa.'],
                ['makanan-kucing','Canned Cat Food Chicken 400g',22000,40,'Kucing',2,null,'400 g','Daging ayam, kaldu, vitamin','Sajikan secukupnya; simpan sisa dalam lemari pendingin.','Makanan basah rasa ayam.'],
                ['makanan-anjing','Pedigree Adult Beef 1kg',85000,25,'Anjing',12,null,'1 kg','Daging sapi, serealia, vitamin','Sesuaikan porsi dengan ukuran anjing.','Makanan anjing dewasa rasa sapi.'],
                ['makanan-anjing','Dog Food Puppy Chicken 1kg',92000,22,'Anjing',2,12,'1 kg','Ayam, protein, kalsium, vitamin','Untuk anak anjing; ikuti panduan kemasan.','Makanan kering untuk anak anjing.'],
                ['makanan-anjing','SmartHeart Adult 1.5kg',115000,20,'Anjing',12,null,'1,5 kg','Protein hewani, lemak, vitamin','Berikan sesuai berat badan dan aktivitas.','Makanan anjing dewasa untuk kebutuhan harian.'],
                ['makanan-anjing','Dog Treat Beef 100g',28000,30,'Anjing',3,null,'100 g','Daging olahan, protein','Berikan sebagai camilan, bukan makanan utama.','Camilan rasa sapi untuk anjing.'],
                ['pasir-toilet','Pasir Kucing Bentonite 10L',45000,28,'Kucing',2,null,'10 liter','Bentonite','Tuangkan setebal 5–7 cm dan bersihkan gumpalan.','Pasir kucing bentonite yang menggumpal.'],
                ['pasir-toilet','Pasir Kucing Tofu 6L',68000,20,'Kucing',2,null,'6 liter','Serat kedelai','Ganti secara berkala dan ikuti petunjuk pembuangan.','Pasir tofu berbahan serat kedelai.'],
                ['pasir-toilet','Pasir Kucing Zeolit 20kg',55000,18,'Kucing',2,null,'20 kg','Mineral zeolit','Taburkan merata pada litter box.','Pasir zeolit untuk kotak pasir kucing.'],
                ['pasir-toilet','Litter Box Tertutup',185000,12,'Kucing',2,null,'Ukuran besar','Plastik polipropilena','Tempatkan di area tenang dan bersihkan rutin.','Kotak pasir tertutup untuk kucing.'],
                ['pasir-toilet','Sekop Pasir Kucing',12000,45,'Kucing',2,null,'Ukuran standar','Plastik','Gunakan untuk mengambil kotoran dan gumpalan pasir.','Sekop untuk membersihkan litter box.'],
                ['vitamin-kesehatan','Vitamin Kucing Multivitamin 60ml',38000,24,'Kucing',3,null,'60 ml','Multivitamin hewan','Ikuti dosis pada label; konsultasikan bila hewan sakit.','Suplemen multivitamin untuk kucing.'],
                ['vitamin-kesehatan','Minyak Ikan Kucing 60 kapsul',72000,15,'Kucing',3,null,'60 kapsul','Minyak ikan, omega 3','Gunakan sesuai petunjuk pada kemasan.','Suplemen minyak ikan untuk hewan peliharaan.'],
                ['vitamin-kesehatan','Vitamin Anjing 60 tablet',65000,18,'Anjing',3,null,'60 tablet','Vitamin dan mineral','Ikuti dosis label berdasarkan bobot hewan.','Suplemen vitamin untuk anjing.'],
                ['vitamin-kesehatan','Obat Tetes Kutu Kucing 1ml',42000,20,'Kucing',2,null,'1 ml','Formula antiparasit hewan','Gunakan sesuai label dan batas usia; hindari kontak mata.','Produk perawatan antiparasit khusus kucing.'],
                ['vitamin-kesehatan','Shampoo Anti Jamur Hewan 250ml',52000,16,'Kucing/Anjing',3,null,'250 ml','Bahan pembersih khusus hewan','Gunakan sesuai petunjuk; bilas hingga bersih.','Sampo perawatan kulit dan bulu hewan.'],
                ['perawatan-hewan','Shampoo Kucing 250ml',35000,22,'Kucing',2,null,'250 ml','Pembersih khusus hewan','Basahi bulu, gunakan secukupnya, lalu bilas.','Sampo untuk membersihkan bulu kucing.'],
                ['perawatan-hewan','Sisir Grooming Kucing',25000,30,'Kucing',2,null,'Ukuran standar','Gigi sisir stainless dan gagang plastik','Sisir perlahan mengikuti arah bulu.','Sisir untuk membantu merawat bulu kucing.'],
                ['perawatan-hewan','Pet Grooming Brush',39000,18,'Kucing/Anjing',2,null,'Ukuran sedang','Plastik dan pin stainless','Gunakan dengan tekanan ringan.','Sikat grooming untuk kucing dan anjing.'],
                ['perawatan-hewan','Tisu Pembersih Hewan 50',18000,35,'Kucing/Anjing',2,null,'50 lembar','Cairan pembersih khusus hewan','Usap bagian tubuh yang perlu dibersihkan; hindari mata.','Tisu praktis untuk membersihkan hewan.'],
                ['aksesori-mainan','Cat Teaser Wand',15000,40,'Kucing',2,null,'Panjang 40 cm','Plastik, kain dan bulu sintetis','Ajak bermain dengan pengawasan.','Mainan pancing untuk aktivitas kucing.'],
                ['aksesori-mainan','Bola Mainan Kucing 3pcs',18000,35,'Kucing',2,null,'3 buah','Plastik','Gunakan untuk bermain di area aman.','Set bola mainan untuk kucing.'],
                ['aksesori-mainan','Kalung Kucing Adjustable',25000,26,'Kucing',3,null,'Ukuran dapat disesuaikan','Nilon dan pengait logam','Atur agar tidak terlalu ketat.','Kalung kucing dengan ukuran yang dapat disesuaikan.'],
                ['aksesori-mainan','Tempat Makan Hewan Stainless',32000,20,'Kucing/Anjing',2,null,'Diameter 14 cm','Stainless steel','Cuci sebelum dan sesudah digunakan.','Mangkuk makan stainless untuk hewan.'],
            ];

            $productIds = [];
            foreach ($products as $index => $p) {
                [$categorySlug,$name,$price,$stock,$petType,$minAge,$maxAge,$size,$composition,$usage,$description] = $p;
                $slug = Str::slug($name);
                $categoryId = $categoryIds[$categorySlug] ?? null;
                if (!$categoryId) {
                    throw new \RuntimeException("Kategori tidak ditemukan: {$categorySlug}");
                }

                DB::table('products')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'category_id' => $categoryId,
                        'name' => $name,
                        'description' => $description,
                        'price' => $price,
                        'stock' => $stock,
                        'image' => null,
                        'pet_type' => $petType,
                        'min_age_months' => $minAge,
                        'max_age_months' => $maxAge,
                        'size_description' => $size,
                        'composition' => $composition,
                        'usage_instructions' => $usage,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );

                $productId = DB::table('products')->where('slug', $slug)->value('id');
                $productIds[] = ['id' => $productId, 'name' => $name, 'price' => $price, 'stock' => $stock];

                $batchCode = 'DEMO-' . str_pad((string)($index + 1), 3, '0', STR_PAD_LEFT);
                DB::table('product_batches')->updateOrInsert(
                    ['batch_code' => $batchCode],
                    [
                        'product_id' => $productId,
                        'stock_quantity' => $stock,
                        'received_at' => now()->toDateString(),
                        'expired_at' => now()->addMonths(18)->toDateString(),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }

            // Contoh transaksi dibuat hanya bila akun customer tersedia.
            // Akun customer yang sudah ada tidak disentuh.
            $customerIds = DB::table('users')->where('role', 'customer')->orderBy('id')->pluck('id')->all();

            if (count($customerIds) > 0) {
                $orderSamples = [
                    ['status' => 'completed', 'method' => 'bank_transfer', 'items' => [0 => 2, 12 => 1]],
                    ['status' => 'shipped',   'method' => 'cod',      'items' => [1 => 1, 26 => 1]],
                    ['status' => 'pending',   'method' => 'bank_transfer', 'items' => [2 => 1, 22 => 1]],
                    ['status' => 'completed', 'method' => 'cod',      'items' => [8 => 1, 23 => 1]],
                    ['status' => 'packed','method' => 'bank_transfer', 'items' => [5 => 1, 18 => 1]],
                    ['status' => 'completed', 'method' => 'bank_transfer', 'items' => [13 => 2, 16 => 1]],
                ];

                foreach ($orderSamples as $i => $sample) {
                    $orderNumber = 'DEMO-ORD-' . now()->format('Ymd') . '-' . str_pad((string)($i + 1), 3, '0', STR_PAD_LEFT);
                    $existingOrder = DB::table('orders')->where('order_number', $orderNumber)->first();
                    if ($existingOrder) {
                        continue;
                    }

                    $total = 0;
                    $chosen = [];
                    foreach ($sample['items'] as $productIndex => $qty) {
                        $product = $productIds[$productIndex];
                        $chosen[] = ['product' => $product, 'quantity' => $qty];
                        $total += $product['price'] * $qty;
                    }

                    $customerId = $customerIds[$i % count($customerIds)];
                    $orderId = DB::table('orders')->insertGetId([
                        'user_id' => $customerId,
                        'courier_id' => null,
                        'order_number' => $orderNumber,
                        'total_price' => $total,
                        'status' => $sample['status'],
                        'recipient_name' => DB::table('users')->where('id', $customerId)->value('name') ?? 'Pelanggan Demo',
                        'phone' => '081234567890',
                        'address' => 'Alamat demo untuk pengujian transaksi, Pekanbaru, Riau.',
                        'notes' => 'Transaksi demo dari PetshopDemoSeeder.',
                        'courier_name' => null,
                        'tracking_number' => null,
                        'created_at' => $now->copy()->subDays($i + 1),
                        'updated_at' => $now,
                    ]);

                    foreach ($chosen as $line) {
                        DB::table('order_items')->insert([
                            'order_id' => $orderId,
                            'product_id' => $line['product']['id'],
                            'product_name' => $line['product']['name'],
                            'price' => $line['product']['price'],
                            'quantity' => $line['quantity'],
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    $paid = in_array($sample['status'], ['completed', 'shipped'], true);
                    $paymentStatus = $paid ? 'paid' : ($sample['method'] === 'bank_transfer' ? 'waiting_verification' : 'pending');
                    DB::table('payments')->updateOrInsert(
                        ['transaction_reference' => 'DEMO-PAY-' . $orderNumber],
                        [
                            'order_id' => $orderId,
                            'payment_method' => $sample['method'],
                            'payment_status' => $paymentStatus,
                            'amount' => $total,
                            'currency' => 'IDR',
                            'provider' => $sample['method'] === 'bank_transfer' ? 'Bank Transfer' : 'COD',
                            'transaction_reference' => 'DEMO-PAY-' . $orderNumber,
                            'proof_path' => null,
                            'paid_at' => $paid ? $now : null,
                            'expires_at' => null,
                            'notes' => 'Pembayaran contoh untuk pengujian.',
                            'metadata' => null,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                }
            }
        });
    }
}
