<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Promo;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PrinceBumiSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */
        $admin = User::firstOrCreate(
            ['email' => 'admin@princebumi.my'],
            [
                'name' => 'PrinceBumi Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $vendorUser = User::firstOrCreate(
            ['email' => 'vendor@princebumi.my'],
            [
                'name' => 'Demo Vendor',
                'password' => Hash::make('password'),
                'role' => 'vendor',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */
        $categories = [
            ['name' => 'Nasi Lemak', 'emoji' => '🍚', 'slug' => 'nasi-lemak'],
            ['name' => 'Satay', 'emoji' => '🍢', 'slug' => 'satay'],
            ['name' => 'Laksa', 'emoji' => '🍜', 'slug' => 'laksa'],
            ['name' => 'Mee Kari', 'emoji' => '🍛', 'slug' => 'mee-kari'],
            ['name' => 'Kuih Melayu', 'emoji' => '🍮', 'slug' => 'kuih-melayu'],
            ['name' => 'Ayam Gepuk', 'emoji' => '🍗', 'slug' => 'ayam-gepuk'],
            ['name' => 'Burger Melayu', 'emoji' => '🍔', 'slug' => 'burger-melayu'],
            ['name' => 'Western Lokal', 'emoji' => '🥩', 'slug' => 'western-lokal'],
            ['name' => 'Minuman', 'emoji' => '🥤', 'slug' => 'minuman'],
            ['name' => 'Dessert', 'emoji' => '🍰', 'slug' => 'dessert'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Promos - 12 seasonal promotions
        |--------------------------------------------------------------------------
        */
        $promos = [
            [
                'title' => 'Promo Ramadhan',
                'emoji' => '🌙',
                'description' => 'Promosi makanan berbuka puasa dan sahur.',
                'season' => 'Ramadhan',
            ],
            [
                'title' => 'Promo Raya Aidilfitri',
                'emoji' => '🕌',
                'description' => 'Promosi juadah raya, kuih raya dan set keluarga.',
                'season' => 'Raya',
            ],
            [
                'title' => 'Promo Raya Haji',
                'emoji' => '🐄',
                'description' => 'Promosi makanan kenduri dan hidangan keluarga.',
                'season' => 'Raya Haji',
            ],
            [
                'title' => 'Promo Merdeka',
                'emoji' => '🇲🇾',
                'description' => 'Promosi makanan lokal sempena Hari Kebangsaan.',
                'season' => 'Merdeka',
            ],
            [
                'title' => 'Promo Hari Malaysia',
                'emoji' => '🎉',
                'description' => 'Promosi makanan Malaysia daripada pelbagai negeri.',
                'season' => 'Hari Malaysia',
            ],
            [
                'title' => 'Promo Cuti Sekolah',
                'emoji' => '🏖️',
                'description' => 'Promosi makanan keluarga sempena cuti sekolah.',
                'season' => 'Cuti Sekolah',
            ],
            [
                'title' => 'Promo Tahun Baru',
                'emoji' => '🎆',
                'description' => 'Promosi tahun baru untuk pelanggan baru dan tetap.',
                'season' => 'Tahun Baru',
            ],
            [
                'title' => 'Promo Deepavali',
                'emoji' => '🪔',
                'description' => 'Promosi makanan musim perayaan Deepavali.',
                'season' => 'Deepavali',
            ],
            [
                'title' => 'Promo Krismas',
                'emoji' => '🎄',
                'description' => 'Promosi hidangan keluarga sempena Krismas.',
                'season' => 'Krismas',
            ],
            [
                'title' => 'Promo Chinese New Year',
                'emoji' => '🧧',
                'description' => 'Promosi makanan musim Tahun Baru Cina.',
                'season' => 'Chinese New Year',
            ],
            [
                'title' => 'Promo Gaji Masuk',
                'emoji' => '💸',
                'description' => 'Promosi khas hujung bulan dan awal bulan.',
                'season' => 'Gaji Masuk',
            ],
            [
                'title' => 'Promo Weekend',
                'emoji' => '🍽️',
                'description' => 'Promosi makan-makan hujung minggu.',
                'season' => 'Weekend',
            ],
        ];

        foreach ($promos as $promo) {
            Promo::firstOrCreate(
                ['season' => $promo['season']],
                $promo
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Vendors
        |--------------------------------------------------------------------------
        */
        $vendors = [
            [
                'name' => 'Nasi Lemak Mak Cun',
                'description' => 'Nasi lemak sambal padu dengan ayam goreng berempah, paru crispy dan telur mata.',
                'state' => 'Selangor',
                'city' => 'Puchong',
                'address' => 'Puchong New Village, Selangor',
                'phone' => '0123456789',
                'whatsapp' => '0123456789',
                'instagram' => '@nasilemakmakcun',
                'price_range' => 'RM5 - RM15',
                'plan' => 'premium',
                'categories' => ['nasi-lemak'],
            ],
            [
                'name' => 'Satay Warisan Abah',
                'description' => 'Satay ayam dan daging bakar arang dengan kuah kacang pekat.',
                'state' => 'Kuala Lumpur',
                'city' => 'Bukit Jalil',
                'address' => 'Bukit Jalil, Kuala Lumpur',
                'phone' => '0132223344',
                'whatsapp' => '0132223344',
                'instagram' => '@sataywarisanabah',
                'price_range' => 'RM10 - RM30',
                'plan' => 'featured',
                'categories' => ['satay'],
            ],
            [
                'name' => 'Laksa Utara Kak Yah',
                'description' => 'Laksa utara kuah pekat, masam pedas dan ikan segar.',
                'state' => 'Kedah',
                'city' => 'Alor Setar',
                'address' => 'Alor Setar, Kedah',
                'phone' => '0145556677',
                'whatsapp' => '0145556677',
                'instagram' => '@laksakakyah',
                'price_range' => 'RM6 - RM12',
                'plan' => 'free',
                'categories' => ['laksa'],
            ],
            [
                'name' => 'Kuih Tradisi Tok Ma',
                'description' => 'Kuih tradisional Melayu seperti seri muka, ketayap, onde-onde dan talam.',
                'state' => 'Terengganu',
                'city' => 'Kuala Terengganu',
                'address' => 'Kuala Terengganu, Terengganu',
                'phone' => '0119988776',
                'whatsapp' => '0119988776',
                'instagram' => '@kuihtokma',
                'price_range' => 'RM1 - RM20',
                'plan' => 'premium',
                'categories' => ['kuih-melayu'],
            ],
            [
                'name' => 'Ayam Gepuk Power',
                'description' => 'Ayam gepuk sambal pedas level 1 hingga 10.',
                'state' => 'Johor',
                'city' => 'Johor Bahru',
                'address' => 'Johor Bahru, Johor',
                'phone' => '0198877665',
                'whatsapp' => '0198877665',
                'instagram' => '@ayamgepukpower',
                'price_range' => 'RM9 - RM18',
                'plan' => 'featured',
                'categories' => ['ayam-gepuk'],
            ],
        ];

        foreach ($vendors as $vendorData) {
            $categorySlugs = $vendorData['categories'];
            unset($vendorData['categories']);

            $vendor = Vendor::firstOrCreate(
                ['slug' => Str::slug($vendorData['name'])],
                array_merge($vendorData, [
                    'user_id' => $vendorUser->id,
                    'slug' => Str::slug($vendorData['name']),
                    'lat' => null,
                    'lng' => null,
                    'featured_until' => in_array($vendorData['plan'], ['featured', 'premium'])
                        ? now()->addMonth()
                        : null,
                ])
            );

            $categoryIds = Category::whereIn('slug', $categorySlugs)->pluck('id');
            $vendor->categories()->sync($categoryIds);

            VendorImage::firstOrCreate(
                [
                    'vendor_id' => $vendor->id,
                    'is_cover' => true,
                ],
                [
                    'url' => 'https://placehold.co/800x500?text=' . urlencode($vendor->name),
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Coupons
        |--------------------------------------------------------------------------
        */
        $couponSamples = [
            [
                'vendor' => 'Nasi Lemak Mak Cun',
                'code' => 'RAYA20MAKCUN',
                'title' => 'Raya Set Nasi Lemak',
                'discount' => 'Diskaun 20%',
                'promo_type' => 'Raya',
            ],
            [
                'vendor' => 'Satay Warisan Abah',
                'code' => 'SATAYMERDEKA',
                'title' => 'Promo Satay Merdeka',
                'discount' => 'Beli 30 cucuk percuma 5 cucuk',
                'promo_type' => 'Merdeka',
            ],
            [
                'vendor' => 'Laksa Utara Kak Yah',
                'code' => 'LAKSARAMADHAN',
                'title' => 'Set Berbuka Laksa',
                'discount' => 'Diskaun RM3',
                'promo_type' => 'Ramadhan',
            ],
            [
                'vendor' => 'Kuih Tradisi Tok Ma',
                'code' => 'KUIHRAYA',
                'title' => 'Combo Kuih Raya',
                'discount' => 'Diskaun 15%',
                'promo_type' => 'Raya',
            ],
            [
                'vendor' => 'Ayam Gepuk Power',
                'code' => 'GEPUKWEEKEND',
                'title' => 'Weekend Gepuk Deal',
                'discount' => 'Free drink untuk setiap set',
                'promo_type' => 'Weekend',
            ],
        ];

        foreach ($couponSamples as $item) {
            $vendor = Vendor::where('name', $item['vendor'])->first();

            if ($vendor) {
                Coupon::firstOrCreate(
                    ['code' => $item['code']],
                    [
                        'vendor_id' => $vendor->id,
                        'title' => $item['title'],
                        'discount' => $item['discount'],
                        'promo_type' => $item['promo_type'],
                        'expires_at' => now()->addMonths(3),
                    ]
                );
            }
        }
    }
}