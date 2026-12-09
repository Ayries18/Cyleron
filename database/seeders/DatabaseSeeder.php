<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\PromoType;
use App\Enums\UserRole;
use App\Models\Address;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Promo;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        CyleronVisualGenerator::ensurePlaceholder();
        CyleronVisualGenerator::generateBanners();

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@cyleron.id'],
            [
                'name' => 'Aris Cyleron (Admin)',
                'phone' => '081234567890',
                'password' => Hash::make('AdminCyleron123!'),
                'email_verified_at' => now(),
            ]
        );
        $admin->forceFill(['role' => UserRole::Admin])->save();

        $customer = User::query()->updateOrCreate(
            ['email' => 'aris@cyleron.id'],
            [
                'name' => 'Bima Pratama',
                'phone' => '081298765432',
                'password' => Hash::make('Customer123!'),
                'email_verified_at' => now(),
            ]
        );
        $customer->forceFill(['role' => UserRole::Customer])->save();

        $customer2 = User::query()->updateOrCreate(
            ['email' => 'nadia@cyleron.id'],
            [
                'name' => 'Nadia Kusuma',
                'phone' => '081355667788',
                'password' => Hash::make('Customer123!'),
                'email_verified_at' => now(),
            ]
        );
        $customer2->forceFill(['role' => UserRole::Customer])->save();

        Address::query()->updateOrCreate(
            ['user_id' => $customer->id, 'label' => 'Rumah'],
            [
                'recipient_name' => 'Bima Pratama',
                'phone' => '081298765432',
                'address_line' => 'Jl. Tebet Timur Dalam No. 18, RT 04/RW 05',
                'province_id' => 6,
                'province_name' => 'DKI Jakarta',
                'city_id' => 153,
                'city_name' => 'Kota Jakarta Selatan',
                'postal_code' => '12820',
                'is_default' => true,
            ]
        );

        Address::query()->updateOrCreate(
            ['user_id' => $customer->id, 'label' => 'Kampus / Kos'],
            [
                'recipient_name' => 'Bima Pratama',
                'phone' => '081298765432',
                'address_line' => 'Jl. Ganesha No. 10, Coblong',
                'province_id' => 9,
                'province_name' => 'Jawa Barat',
                'city_id' => 23,
                'city_name' => 'Kota Bandung',
                'postal_code' => '40132',
                'is_default' => false,
            ]
        );

        // 5 Categories from PRD
        $categoriesData = [
            ['name' => 'Kaos', 'slug' => 'kaos', 'description' => 'Kaos boxy & oversized cotton combed 240 GSM dengan jahitan rantai rapi.', 'sort_order' => 1],
            ['name' => 'Hoodie', 'slug' => 'hoodie', 'description' => 'Hoodie fleece 330 GSM hangat, jatuh tebal, dan nyaman dipakai harian.', 'sort_order' => 2],
            ['name' => 'Kemeja', 'slug' => 'kemeja', 'description' => 'Kemeja kerja & cuban collar kasual untuk tampilan streetwear rapi.', 'sort_order' => 3],
            ['name' => 'Celana', 'slug' => 'celana', 'description' => 'Cargo parachute dan carpenter denim potongan relaxed modern.', 'sort_order' => 4],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'description' => 'Topi ripstop, tas selempang, dan pelengkap gaya harian Cyleron.', 'sort_order' => 5],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                $cat + ['is_active' => true]
            );
        }

        // Banners
        Banner::query()->updateOrCreate(
            ['title' => 'WEAR YOUR MOVE — DROP 04'],
            [
                'subtitle' => 'Koleksi streetwear kasual 240-330 GSM. Potongan boxy modern, kirim cepat ke seluruh Indonesia & bisa COD.',
                'badge' => 'KOLEKSI TERBARU',
                'image_path' => 'images/hero-cyleron.jpg',
                'cta_text' => 'Belanja Sekarang',
                'cta_url' => '/katalog',
                'position' => 'hero',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        Banner::query()->updateOrCreate(
            ['title' => 'BELI 2 GRATIS 1 + GRATIS ONGKIR'],
            [
                'subtitle' => 'Gunakan kode BELI2GRATIS1 atau CYLERON15 saat checkout untuk potongan ekstra.',
                'badge' => 'PROMO MINGGU INI',
                'image_path' => 'images/studio/tailor-s-shop-werkstatt-2-1920.jpg',
                'cta_text' => 'Lihat Katalog Promo',
                'cta_url' => '/katalog?sort=terlaris',
                'position' => 'promo',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        $defaultSizeChart = [
            ['size' => 'S', 'chest' => '52 cm', 'length' => '68 cm'],
            ['size' => 'M', 'chest' => '55 cm', 'length' => '70 cm'],
            ['size' => 'L', 'chest' => '58 cm', 'length' => '72 cm'],
            ['size' => 'XL', 'chest' => '61 cm', 'length' => '74 cm'],
            ['size' => 'XXL', 'chest' => '64 cm', 'length' => '76 cm'],
        ];

        $pantsSizeChart = [
            ['size' => 'S', 'waist' => '74-78 cm', 'length' => '98 cm'],
            ['size' => 'M', 'waist' => '79-83 cm', 'length' => '100 cm'],
            ['size' => 'L', 'waist' => '84-88 cm', 'length' => '102 cm'],
            ['size' => 'XL', 'waist' => '89-93 cm', 'length' => '104 cm'],
            ['size' => 'XXL', 'waist' => '94-98 cm', 'length' => '105 cm'],
        ];

        // 15 Products across all 5 categories
        $productsData = [
            [
                'category' => 'kaos',
                'name' => 'Cyleron Heavyweight Boxy Tee 240GSM',
                'slug' => 'cyleron-heavyweight-boxy-tee-240gsm',
                'description' => 'Kaos boxy fit andalan Cyleron berbahan Cotton Combed 20s 240 GSM yang tebal, adem, dan tidak menerawang. Cocok dipadukan dengan celana cargo atau denim.',
                'material' => '100% Cotton Combed 20s Heavyweight 240 GSM',
                'care_instructions' => 'Cuci dengan air dingin, balik kaos saat mencuci & menyetrika, hindari pemutih.',
                'price' => 149000,
                'discount_price' => 119000,
                'weight_grams' => 280,
                'is_featured' => true,
                'sold_count' => 184,
                'colors' => [
                    ['name' => 'Hitam Charcoal', 'hex' => '#1F2937'],
                    ['name' => 'Putih Tulang', 'hex' => '#F3F4F6'],
                    ['name' => 'Oranye Burnt', 'hex' => '#EA580C'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'zero_variant' => ['size' => 'XXL', 'color' => 'Oranye Burnt'],
                'images' => [
                    ['path' => 'images/products/boxy-tee-charcoal.jpg', 'label' => 'Hitam Charcoal — Tampak Depan', 'color' => 'Hitam Charcoal'],
                    ['path' => 'images/products/boxy-tee-bone.jpg', 'label' => 'Putih Tulang — Tampak Depan', 'color' => 'Putih Tulang'],
                    ['path' => 'images/products/boxy-tee-orange.jpg', 'label' => 'Oranye Burnt — Tampak Depan', 'color' => 'Oranye Burnt'],
                    ['path' => 'images/products/detail-cotton.jpg', 'label' => 'Detail Kain Cotton Combed 240 GSM', 'color' => null],
                ],
            ],
            [
                'category' => 'kaos',
                'name' => 'Cyleron Graphic Tee "Move" Edition',
                'slug' => 'cyleron-graphic-tee-move-edition',
                'description' => 'Kaos streetwear dengan sablon plastisol high-density bertema "Wear Your Move" di bagian punggung. Kerah rib 3cm yang kokoh dan tidak mudah melar.',
                'material' => 'Cotton Combed 24s 210 GSM + Plastisol Ink',
                'care_instructions' => 'Jangan setrika langsung di atas area sablon.',
                'price' => 159000,
                'discount_price' => null,
                'weight_grams' => 260,
                'is_featured' => true,
                'sold_count' => 142,
                'colors' => [
                    ['name' => 'Jet Black', 'hex' => '#111827'],
                    ['name' => 'Abu Mist', 'hex' => '#6B7280'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'images' => [
                    ['path' => 'images/products/graphic-tee-black.jpg', 'label' => 'Jet Black — Tampak Depan', 'color' => 'Jet Black'],
                    ['path' => 'images/products/tee-mist-gray.jpg', 'label' => 'Abu Mist — Tampak Depan', 'color' => 'Abu Mist'],
                    ['path' => 'images/products/cut-tee.jpg', 'label' => 'Detail Kerah Rib & Bahu', 'color' => null],
                    ['path' => 'images/products/detail-cotton.jpg', 'label' => 'Detail Kain Cotton 24s', 'color' => null],
                ],
            ],
            [
                'category' => 'kaos',
                'name' => 'Cyleron Stripe Raglan Longsleeve',
                'slug' => 'cyleron-stripe-raglan-longsleeve',
                'description' => 'Kaos lengan panjang potongan raglan dengan detail jahitan kontras oranye di bagian bahu. Memberikan siluet atletis modern.',
                'material' => 'Cotton Combed 24s Soft-Washed',
                'care_instructions' => 'Cuci mesin mode lembut, jemur di tempat teduh.',
                'price' => 179000,
                'discount_price' => 149000,
                'weight_grams' => 320,
                'is_featured' => false,
                'sold_count' => 67,
                'colors' => [
                    ['name' => 'Navy Gelap', 'hex' => '#1E3A8A'],
                    ['name' => 'Charcoal', 'hex' => '#1F2937'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'images' => [
                    ['path' => 'images/products/raglan-longsleeve-navy.jpg', 'label' => 'Navy Gelap — Tampak Depan', 'color' => 'Navy Gelap'],
                    ['path' => 'images/products/boxy-tee-charcoal.jpg', 'label' => 'Charcoal — Tampak Depan', 'color' => 'Charcoal'],
                    ['path' => 'images/products/cut-tee.jpg', 'label' => 'Detail Jahitan Raglan', 'color' => null],
                ],
            ],
            [
                'category' => 'kaos',
                'name' => 'Cyleron Archival Washed Tee (Batch 01)',
                'slug' => 'cyleron-archival-washed-tee-batch-01',
                'description' => 'Edisi terbatas acid-washed tee dari Drop 01 Cyleron. Stok saat ini sedang habis dan menunggu restock.',
                'material' => 'Cotton Heavy 250 GSM Enzyme Wash',
                'care_instructions' => 'Cuci terpisah pada pencucian pertama.',
                'price' => 169000,
                'discount_price' => null,
                'weight_grams' => 290,
                'is_featured' => false,
                'sold_count' => 210,
                'colors' => [
                    ['name' => 'Washed Charcoal', 'hex' => '#374151'],
                ],
                'sizes' => ['M', 'L', 'XL'],
                'sold_out_all' => true,
                'images' => [
                    ['path' => 'images/products/washed-tee-charcoal.jpg', 'label' => 'Washed Charcoal — Tampak Depan', 'color' => 'Washed Charcoal'],
                    ['path' => 'images/products/cut-tee.jpg', 'label' => 'Detail Kerah & Bahu', 'color' => null],
                    ['path' => 'images/products/detail-cotton.jpg', 'label' => 'Detail Kain Enzyme Wash', 'color' => null],
                ],
            ],
            [
                'category' => 'hoodie',
                'name' => 'Cyleron Core Fleece Hoodie 330GSM',
                'slug' => 'cyleron-core-fleece-hoodie-330gsm',
                'description' => 'Hoodie boxy cropped berbahan Cotton Fleece 330 GSM dengan double-layered hood tanpa tali agar tampak bersih dan terstruktur.',
                'material' => 'Cotton Fleece Heavyweight 330 GSM',
                'care_instructions' => 'Cuci terbalik tanpa pengering panas tinggi.',
                'price' => 349000,
                'discount_price' => 299000,
                'weight_grams' => 650,
                'is_featured' => true,
                'sold_count' => 158,
                'colors' => [
                    ['name' => 'Hitam Pekat', 'hex' => '#111827'],
                    ['name' => 'Abu Heather', 'hex' => '#9CA3AF'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'zero_variant' => ['size' => 'S', 'color' => 'Abu Heather'],
                'images' => [
                    ['path' => 'images/products/core-hoodie-black.jpg', 'label' => 'Hitam Pekat — Tampak Depan', 'color' => 'Hitam Pekat'],
                    ['path' => 'images/products/core-hoodie-heather.jpg', 'label' => 'Abu Heather — Tampak Depan', 'color' => 'Abu Heather'],
                    ['path' => 'images/products/cut-hoodie.jpg', 'label' => 'Detail Tudung Double-Layer', 'color' => null],
                    ['path' => 'images/products/detail-fleece.jpg', 'label' => 'Detail Kain Fleece 330 GSM', 'color' => null],
                ],
            ],
            [
                'category' => 'hoodie',
                'name' => 'Cyleron Zip-Up Utility Hoodie',
                'slug' => 'cyleron-zip-up-utility-hoodie',
                'description' => 'Jaket hoodie resleting dua arah (two-way YKK zipper) dengan saku kangguru dalam dan bordir logo Cyleron di dada kiri.',
                'material' => 'Cotton Terry Premium 310 GSM',
                'care_instructions' => 'Tutup resleting sebelum dicuci.',
                'price' => 369000,
                'discount_price' => null,
                'weight_grams' => 620,
                'is_featured' => true,
                'sold_count' => 94,
                'colors' => [
                    ['name' => 'Olive Army', 'hex' => '#3F6212'],
                    ['name' => 'Charcoal', 'hex' => '#1F2937'],
                ],
                'sizes' => ['M', 'L', 'XL', 'XXL'],
                'images' => [
                    ['path' => 'images/products/zip-hoodie-olive.jpg', 'label' => 'Olive Army — Tampak Depan', 'color' => 'Olive Army'],
                    ['path' => 'images/products/zip-hoodie-charcoal.jpg', 'label' => 'Charcoal — Tampak Depan', 'color' => 'Charcoal'],
                    ['path' => 'images/products/detail-fleece.jpg', 'label' => 'Detail Cotton Terry 310 GSM', 'color' => null],
                ],
            ],
            [
                'category' => 'hoodie',
                'name' => 'Cyleron Half-Zip Track Pullover',
                'slug' => 'cyleron-half-zip-track-pullover',
                'description' => 'Pullover kerah tinggi setengah resleting dengan aksen piping oranye untuk gaya sporty-casual.',
                'material' => 'Baby Terry 280 GSM Breathable',
                'care_instructions' => 'Cuci lembut, setrika suhu sedang.',
                'price' => 319000,
                'discount_price' => 279000,
                'weight_grams' => 540,
                'is_featured' => false,
                'sold_count' => 73,
                'colors' => [
                    ['name' => 'Putih Tulang', 'hex' => '#F3F4F6'],
                    ['name' => 'Hitam Charcoal', 'hex' => '#1F2937'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'images' => [
                    ['path' => 'images/products/halfzip-pullover-bone.jpg', 'label' => 'Putih Tulang — Tampak Depan', 'color' => 'Putih Tulang'],
                    ['path' => 'images/products/halfzip-pullover-charcoal.jpg', 'label' => 'Hitam Charcoal — Tampak Depan', 'color' => 'Hitam Charcoal'],
                    ['path' => 'images/products/detail-fleece.jpg', 'label' => 'Detail Bahan Baby Terry', 'color' => null],
                ],
            ],
            [
                'category' => 'kemeja',
                'name' => 'Cyleron Ripstop Work Shirt',
                'slug' => 'cyleron-ripstop-work-shirt',
                'description' => 'Kemeja utilitas lengan pendek dengan dua saku dada berpenutup dan bahan katun ripstop anti-sobek.',
                'material' => 'Cotton Ripstop 190 GSM',
                'care_instructions' => 'Setrika suhu sedang dengan uap ringan.',
                'price' => 249000,
                'discount_price' => 215000,
                'weight_grams' => 350,
                'is_featured' => true,
                'sold_count' => 112,
                'colors' => [
                    ['name' => 'Khaki Pasir', 'hex' => '#A8A29E'],
                    ['name' => 'Charcoal', 'hex' => '#1F2937'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'images' => [
                    ['path' => 'images/products/ripstop-shirt-khaki.jpg', 'label' => 'Khaki Pasir — Tampak Depan', 'color' => 'Khaki Pasir'],
                    ['path' => 'images/products/ripstop-shirt-charcoal.jpg', 'label' => 'Charcoal — Tampak Depan', 'color' => 'Charcoal'],
                    ['path' => 'images/products/cut-shirt.jpg', 'label' => 'Detail Kerah & Saku Dada', 'color' => null],
                    ['path' => 'images/products/detail-ripstop.jpg', 'label' => 'Detail Tenun Ripstop 190 GSM', 'color' => null],
                ],
            ],
            [
                'category' => 'kemeja',
                'name' => 'Cyleron Cuban Camp Collar Shirt',
                'slug' => 'cyleron-cuban-camp-collar-shirt',
                'description' => 'Kemeja kerah terbuka (camp collar) yang jatuh rapi dan adem dipakai siang hari. Pas untuk nongkrong maupun semi-formal.',
                'material' => 'Cotton Rayon Twill',
                'care_instructions' => 'Cuci tangan atau mesin mode delicate.',
                'price' => 229000,
                'discount_price' => null,
                'weight_grams' => 310,
                'is_featured' => false,
                'sold_count' => 88,
                'colors' => [
                    ['name' => 'Terracotta', 'hex' => '#C2410C'],
                    ['name' => 'Jet Black', 'hex' => '#111827'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'images' => [
                    ['path' => 'images/products/cuban-shirt-terracotta.jpg', 'label' => 'Terracotta — Tampak Depan', 'color' => 'Terracotta'],
                    ['path' => 'images/products/cuban-shirt-black.jpg', 'label' => 'Jet Black — Tampak Depan', 'color' => 'Jet Black'],
                    ['path' => 'images/products/cut-shirt.jpg', 'label' => 'Detail Jahitan Kerah', 'color' => null],
                ],
            ],
            [
                'category' => 'kemeja',
                'name' => 'Cyleron Oxford Overshirt Jacket',
                'slug' => 'cyleron-oxford-overshirt-jacket',
                'description' => 'Overshirt tebal yang berfungsi sebagai outer kasual di atas kaos polos. Dilengkapi kancing snap logam matte.',
                'material' => 'Heavy Oxford Cotton 260 GSM',
                'care_instructions' => 'Cuci dingin dan gantung saat menjemur.',
                'price' => 289000,
                'discount_price' => null,
                'weight_grams' => 450,
                'is_featured' => false,
                'sold_count' => 54,
                'colors' => [
                    ['name' => 'Slate Blue', 'hex' => '#334155'],
                    ['name' => 'Charcoal', 'hex' => '#1F2937'],
                ],
                'sizes' => ['M', 'L', 'XL'],
                'images' => [
                    ['path' => 'images/products/oxford-overshirt-slate.jpg', 'label' => 'Slate Blue — Tampak Depan', 'color' => 'Slate Blue'],
                    ['path' => 'images/products/oxford-overshirt-charcoal.jpg', 'label' => 'Charcoal — Tampak Depan', 'color' => 'Charcoal'],
                    ['path' => 'images/products/detail-studio-weave.jpg', 'label' => 'Detail Kain Oxford 260 GSM', 'color' => null],
                ],
            ],
            [
                'category' => 'celana',
                'name' => 'Cyleron Parachute Cargo Pants',
                'slug' => 'cyleron-parachute-cargo-pants',
                'description' => 'Celana cargo berpotongan lebar dengan stopper tali di pergelangan kaki sehingga bisa diatur baggy atau tapered.',
                'material' => 'Nylon Crinkle Water-Repellent',
                'care_instructions' => 'Jangan disetrika suhu panas, cukup diangin-anginkan.',
                'size_chart' => $pantsSizeChart,
                'price' => 299000,
                'discount_price' => 259000,
                'weight_grams' => 420,
                'is_featured' => true,
                'sold_count' => 136,
                'colors' => [
                    ['name' => 'Olive Gelap', 'hex' => '#365314'],
                    ['name' => 'Hitam Charcoal', 'hex' => '#1F2937'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'images' => [
                    ['path' => 'images/products/cargo-pants-olive.jpg', 'label' => 'Olive Gelap — Tampak Depan', 'color' => 'Olive Gelap'],
                    ['path' => 'images/products/cargo-pants-charcoal.jpg', 'label' => 'Hitam Charcoal — Tampak Depan', 'color' => 'Hitam Charcoal'],
                    ['path' => 'images/products/cut-cargo.jpg', 'label' => 'Detail Saku Cargo Utilitas', 'color' => null],
                    ['path' => 'images/products/detail-ripstop.jpg', 'label' => 'Detail Kain Nylon Crinkle', 'color' => null],
                ],
            ],
            [
                'category' => 'celana',
                'name' => 'Cyleron Relaxed Carpenter Denim',
                'slug' => 'cyleron-relaxed-carpenter-denim',
                'description' => 'Celana denim 13oz potongan relaxed dengan detail double-knee dan utility loop khas workwear modern.',
                'material' => 'Non-Stretch Denim 13 Oz',
                'care_instructions' => 'Jarang dicuci agar warna tetap awet, balik saat mencuci.',
                'size_chart' => $pantsSizeChart,
                'price' => 339000,
                'discount_price' => null,
                'weight_grams' => 580,
                'is_featured' => false,
                'sold_count' => 79,
                'colors' => [
                    ['name' => 'Black Wash', 'hex' => '#18181B'],
                    ['name' => 'Indigo Raw', 'hex' => '#1E3A8A'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'images' => [
                    ['path' => 'images/products/carpenter-denim-black.jpg', 'label' => 'Black Wash — Tampak Depan', 'color' => 'Black Wash'],
                    ['path' => 'images/products/carpenter-denim-indigo.jpg', 'label' => 'Indigo Raw — Tampak Depan', 'color' => 'Indigo Raw'],
                    ['path' => 'images/products/detail-denim.jpg', 'label' => 'Detail Tenun Denim 13 Oz', 'color' => null],
                ],
            ],
            [
                'category' => 'celana',
                'name' => 'Cyleron Everyday Sweatshorts',
                'slug' => 'cyleron-everyday-sweatshorts',
                'description' => 'Celana pendek di atas lutut berbahan fleece lembut dengan saku resleting belakang agar dompet/HP aman.',
                'material' => 'Cotton Fleece 300 GSM',
                'care_instructions' => 'Cuci mesin normal, jangan pakai pemutih.',
                'size_chart' => $pantsSizeChart,
                'price' => 169000,
                'discount_price' => 139000,
                'weight_grams' => 320,
                'is_featured' => false,
                'sold_count' => 104,
                'colors' => [
                    ['name' => 'Abu Mist', 'hex' => '#9CA3AF'],
                    ['name' => 'Charcoal', 'hex' => '#1F2937'],
                ],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'images' => [
                    ['path' => 'images/products/sweatshorts-heather.jpg', 'label' => 'Abu Mist — Tampak Depan', 'color' => 'Abu Mist'],
                    ['path' => 'images/products/sweatshorts-charcoal.jpg', 'label' => 'Charcoal — Tampak Depan', 'color' => 'Charcoal'],
                    ['path' => 'images/products/detail-fleece.jpg', 'label' => 'Detail Kain Fleece 300 GSM', 'color' => null],
                ],
            ],
            [
                'category' => 'aksesoris',
                'name' => 'Cyleron Nylon Ripstop 6-Panel Cap',
                'slug' => 'cyleron-nylon-ripstop-6-panel-cap',
                'description' => 'Topi 6-panel ringan berbahan nylon ripstop cepat kering dengan strap adjustable di belakang dan patch woven Cyleron.',
                'material' => 'Nylon Ripstop Quick-Dry',
                'care_instructions' => 'Bersihkan dengan lap basah dan sabun lembut.',
                'price' => 119000,
                'discount_price' => 99000,
                'weight_grams' => 150,
                'is_featured' => true,
                'sold_count' => 128,
                'colors' => [
                    ['name' => 'Oranye Aksen', 'hex' => '#F97316'],
                    ['name' => 'Hitam Charcoal', 'hex' => '#1F2937'],
                ],
                'sizes' => ['All Size'],
                'images' => [
                    ['path' => 'images/products/ripstop-cap-orange.jpg', 'label' => 'Oranye Aksen — Tampak Depan', 'color' => 'Oranye Aksen'],
                    ['path' => 'images/products/ripstop-cap-charcoal.jpg', 'label' => 'Hitam Charcoal — Tampak Depan', 'color' => 'Hitam Charcoal'],
                    ['path' => 'images/products/detail-ripstop.jpg', 'label' => 'Detail Nylon Ripstop Quick-Dry', 'color' => null],
                ],
            ],
            [
                'category' => 'aksesoris',
                'name' => 'Cyleron Tactical Crossbody Sling',
                'slug' => 'cyleron-tactical-crossbody-sling',
                'description' => 'Tas selempang ringkas berkapasitas 3.5L dengan material Cordura anti-percikan air dan kompartemen HP khusus.',
                'material' => 'Cordura 1000D Water-Resistant',
                'care_instructions' => 'Lap dengan kain lembap, jangan direndam.',
                'price' => 189000,
                'discount_price' => null,
                'weight_grams' => 280,
                'is_featured' => false,
                'sold_count' => 91,
                'colors' => [
                    ['name' => 'Olive Cordura', 'hex' => '#4B5320'],
                    ['name' => 'Jet Black', 'hex' => '#111827'],
                ],
                'sizes' => ['All Size'],
                'images' => [
                    ['path' => 'images/products/tactical-sling-olive.jpg', 'label' => 'Olive Cordura — Tampak Depan', 'color' => 'Olive Cordura'],
                    ['path' => 'images/products/tactical-sling-charcoal.jpg', 'label' => 'Jet Black — Tampak Depan', 'color' => 'Jet Black'],
                    ['path' => 'images/products/detail-ripstop.jpg', 'label' => 'Detail Kain Cordura 1000D', 'color' => null],
                ],
            ],
        ];

        $seededProducts = [];
        foreach ($productsData as $item) {
            $category = $categories[$item['category']];
            $product = Product::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'material' => $item['material'],
                    'care_instructions' => $item['care_instructions'],
                    'size_chart' => $item['size_chart'] ?? $defaultSizeChart,
                    'price' => $item['price'],
                    'discount_price' => $item['discount_price'],
                    'weight_grams' => $item['weight_grams'],
                    'is_active' => true,
                    'is_featured' => $item['is_featured'],
                    'sold_count' => $item['sold_count'],
                ]
            );

            $seededProducts[$item['slug']] = $product;

            $product->images()->delete();
            foreach ($item['images'] as $idx => $img) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $img['path'],
                    'label' => $img['label'],
                    'color' => $img['color'] ?? null,
                    'sort_order' => $idx + 1,
                ]);
            }

            foreach ($item['colors'] as $cIdx => $color) {
                foreach ($item['sizes'] as $sIdx => $size) {
                    $isSoldOutAll = (bool) ($item['sold_out_all'] ?? false);
                    $isZeroVariant = isset($item['zero_variant'])
                        && $item['zero_variant']['size'] === $size
                        && $item['zero_variant']['color'] === $color['name'];

                    $stock = ($isSoldOutAll || $isZeroVariant) ? 0 : (($sIdx + $cIdx) % 3 === 0 ? 4 : 18);
                    $sku = strtoupper(substr($item['category'], 0, 3)).'-'.$product->id.'-'.strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $color['name']) ?: 'CLR', 0, 3)).'-'.strtoupper(str_replace(' ', '', $size));

                    ProductVariant::query()->updateOrCreate(
                        ['product_id' => $product->id, 'size' => $size, 'color' => $color['name']],
                        [
                            'sku' => $sku,
                            'color_hex' => $color['hex'],
                            'stock' => $stock,
                            'additional_price' => $size === 'XXL' ? 10000 : 0,
                        ]
                    );
                }
            }
        }

        // 4 Promos matching PRD
        $promos = [
            [
                'code' => 'CYLERON15',
                'description' => 'Diskon 15% untuk minimal belanja Rp150.000 (maksimal Rp50.000).',
                'type' => PromoType::Percentage,
                'value' => 15,
                'min_purchase' => 150000,
                'max_discount' => 50000,
                'usage_limit' => 200,
                'used_count' => 18,
            ],
            [
                'code' => 'HEMAT30K',
                'description' => 'Potongan langsung Rp30.000 untuk minimal belanja Rp200.000.',
                'type' => PromoType::Fixed,
                'value' => 30000,
                'min_purchase' => 200000,
                'max_discount' => null,
                'usage_limit' => 100,
                'used_count' => 11,
            ],
            [
                'code' => 'ONGKIRFREE',
                'description' => 'Gratis ongkir hingga Rp25.000 untuk minimal belanja Rp150.000.',
                'type' => PromoType::FreeShipping,
                'value' => 25000,
                'min_purchase' => 150000,
                'max_discount' => null,
                'usage_limit' => 150,
                'used_count' => 24,
            ],
            [
                'code' => 'BELI2GRATIS1',
                'description' => 'Beli 2 Gratis 1 (masukkan minimal 3 produk, item termurah gratis).',
                'type' => PromoType::BuyTwoGetOne,
                'value' => 0,
                'min_purchase' => 100000,
                'max_discount' => null,
                'usage_limit' => 80,
                'used_count' => 5,
            ],
        ];

        foreach ($promos as $promoData) {
            Promo::query()->updateOrCreate(
                ['code' => $promoData['code']],
                $promoData + [
                    'starts_at' => now()->subDays(10),
                    'ends_at' => now()->addMonths(6),
                    'is_active' => true,
                ]
            );
        }

        // Seed sample completed & active orders + verified reviews
        if (Order::count() === 0) {
            $boxyTee = $seededProducts['cyleron-heavyweight-boxy-tee-240gsm'];
            $hoodie = $seededProducts['cyleron-core-fleece-hoodie-330gsm'];
            $cargo = $seededProducts['cyleron-parachute-cargo-pants'];

            $addressSnapshot = [
                'recipient_name' => 'Bima Pratama',
                'phone' => '081298765432',
                'address_line' => 'Jl. Tebet Timur Dalam No. 18, RT 04/RW 05',
                'province_id' => 6,
                'province_name' => 'DKI Jakarta',
                'city_id' => 153,
                'city_name' => 'Kota Jakarta Selatan',
                'postal_code' => '12820',
            ];

            $order1 = Order::create([
                'user_id' => $customer->id,
                'order_number' => 'CYL-20261201-A101',
                'shipping_address_snapshot' => $addressSnapshot,
                'courier' => 'jne',
                'courier_service' => 'REG',
                'courier_etd' => '1-2 hari',
                'shipping_cost' => 10000,
                'cod_fee' => 0,
                'subtotal' => 418000,
                'discount_amount' => 50000,
                'total_amount' => 378000,
                'payment_method' => PaymentMethod::Midtrans,
                'payment_status' => PaymentStatus::Paid,
                'order_status' => OrderStatus::Completed,
                'tracking_number' => 'JNE0091827364',
                'paid_at' => now()->subDays(6),
                'shipped_at' => now()->subDays(5),
                'completed_at' => now()->subDays(3),
                'created_at' => now()->subDays(6),
            ]);

            $v1 = $boxyTee->variants()->first();
            $v2 = $hoodie->variants()->first();

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $boxyTee->id,
                'variant_id' => $v1->id,
                'product_name' => $boxyTee->name,
                'size' => $v1->size,
                'color' => $v1->color,
                'unit_price' => 119000,
                'weight_grams' => $boxyTee->weight_grams,
                'quantity' => 1,
                'subtotal' => 119000,
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $hoodie->id,
                'variant_id' => $v2->id,
                'product_name' => $hoodie->name,
                'size' => $v2->size,
                'color' => $v2->color,
                'unit_price' => 299000,
                'weight_grams' => $hoodie->weight_grams,
                'quantity' => 1,
                'subtotal' => 299000,
            ]);

            Payment::create([
                'order_id' => $order1->id,
                'gateway' => 'midtrans',
                'method' => 'qris',
                'external_id' => 'MID-9981726',
                'status' => PaymentStatus::Paid,
                'paid_at' => now()->subDays(6),
            ]);

            Review::create([
                'user_id' => $customer->id,
                'product_id' => $boxyTee->id,
                'order_id' => $order1->id,
                'rating' => 5,
                'comment' => 'Bahannya beneran tebal 240 GSM tapi tetap adem buat dipakai seharian. Potongan boxy-nya pas banget!',
                'admin_reply' => 'Terima kasih Kak Bima! Senang banget potongan boxy-nya pas. Ditunggu order berikutnya ya!',
                'replied_at' => now()->subDays(2),
            ]);

            Review::create([
                'user_id' => $customer->id,
                'product_id' => $hoodie->id,
                'order_id' => $order1->id,
                'rating' => 5,
                'comment' => 'Hoodie-nya jatuh dan tebal, bagian tudungnya kokoh gak letoy. Pengiriman juga cepat.',
                'admin_reply' => null,
            ]);

            // Second completed order from Nadia (COD)
            $order2 = Order::create([
                'user_id' => $customer2->id,
                'order_number' => 'CYL-20261204-B202',
                'shipping_address_snapshot' => [
                    'recipient_name' => 'Nadia Kusuma',
                    'phone' => '081355667788',
                    'address_line' => 'Jl. Setiabudi No. 45',
                    'province_id' => 9,
                    'province_name' => 'Jawa Barat',
                    'city_id' => 23,
                    'city_name' => 'Kota Bandung',
                    'postal_code' => '40154',
                ],
                'courier' => 'sicepat',
                'courier_service' => 'REG',
                'courier_etd' => '1-2 hari',
                'shipping_cost' => 11500,
                'cod_fee' => 5000,
                'subtotal' => 259000,
                'discount_amount' => 0,
                'total_amount' => 275500,
                'payment_method' => PaymentMethod::Cod,
                'payment_status' => PaymentStatus::Paid,
                'order_status' => OrderStatus::Completed,
                'tracking_number' => 'SC008819283',
                'paid_at' => now()->subDays(2),
                'shipped_at' => now()->subDays(3),
                'completed_at' => now()->subDays(2),
                'created_at' => now()->subDays(4),
            ]);

            $v3 = $cargo->variants()->first();
            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $cargo->id,
                'variant_id' => $v3->id,
                'product_name' => $cargo->name,
                'size' => $v3->size,
                'color' => $v3->color,
                'unit_price' => 259000,
                'weight_grams' => $cargo->weight_grams,
                'quantity' => 1,
                'subtotal' => 259000,
            ]);

            Payment::create([
                'order_id' => $order2->id,
                'gateway' => 'cod',
                'method' => 'cod',
                'status' => PaymentStatus::Paid,
                'paid_at' => now()->subDays(2),
            ]);

            Review::create([
                'user_id' => $customer2->id,
                'product_id' => $cargo->id,
                'order_id' => $order2->id,
                'rating' => 5,
                'comment' => 'Bisa COD dan nyampenya cepat ke Bandung. Bahan nylon crinkle-nya ringan dan gak gampang kusut.',
                'admin_reply' => 'Mantap Kak Nadia, terima kasih sudah berbelanja di Cyleron!',
                'replied_at' => now()->subDay(),
            ]);

            // Active Shipped order for Bima so tracking UI can be tested right away
            $order3 = Order::create([
                'user_id' => $customer->id,
                'order_number' => 'CYL-20261207-C303',
                'shipping_address_snapshot' => $addressSnapshot,
                'courier' => 'jnt',
                'courier_service' => 'EZ',
                'courier_etd' => '1-2 hari',
                'shipping_cost' => 10500,
                'cod_fee' => 5000,
                'subtotal' => 215000,
                'discount_amount' => 0,
                'total_amount' => 230500,
                'payment_method' => PaymentMethod::Cod,
                'payment_status' => PaymentStatus::Unpaid,
                'order_status' => OrderStatus::Shipped,
                'tracking_number' => 'JP9918273645',
                'shipped_at' => now()->subDay(),
                'created_at' => now()->subDay(),
            ]);

            $workShirt = $seededProducts['cyleron-ripstop-work-shirt'];
            $v4 = $workShirt->variants()->first();
            OrderItem::create([
                'order_id' => $order3->id,
                'product_id' => $workShirt->id,
                'variant_id' => $v4->id,
                'product_name' => $workShirt->name,
                'size' => $v4->size,
                'color' => $v4->color,
                'unit_price' => 215000,
                'weight_grams' => $workShirt->weight_grams,
                'quantity' => 1,
                'subtotal' => 215000,
            ]);

            Payment::create([
                'order_id' => $order3->id,
                'gateway' => 'cod',
                'method' => 'cod',
                'status' => PaymentStatus::Unpaid,
            ]);
        }
    }
}
