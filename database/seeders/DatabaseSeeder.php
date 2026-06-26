<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::factory()->create([
            'name' => 'Admin Irdvalshop',
            'email' => 'admin@irdvalshop.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create Customer
        User::factory()->create([
            'name' => 'Noval',
            'email' => 'customer@irdvalshop.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        // === CATEGORIES ===
        $actionFigures = Category::create(['name' => 'Action Figure', 'slug' => 'action-figure']);
        $roomSetup     = Category::create(['name' => 'Anime Room Setup', 'slug' => 'anime-room-setup']);
        $keyboards     = Category::create(['name' => 'Keyboard & Mouse', 'slug' => 'keyboard-mouse']);
        $audio         = Category::create(['name' => 'Headset & Audio', 'slug' => 'headset-audio']);

        // === ACTION FIGURES ===
        // Menggunakan URL gambar dari picsum.photos yang selalu tersedia
        $actionFigureProducts = [
            [
                'name' => 'Action Figure Naruto Sage Mode - Bandai Figuarts',
                'desc' => 'Action figure Naruto Uzumaki dalam mode Sage yang sangat detail. Dilengkapi efek Rasengan dan Rasenshuriken. Tinggi 15cm, bahan PVC premium.',
                'price' => 585000,
                'stock' => 20,
                'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Figure Demon Slayer Tanjiro Kamado Hinokami',
                'desc' => 'Figur Tanjiro Kamado menampilkan teknik Hinokami Kagura dengan efek api merah yang memukau. Skala 1/8, tinggi 22cm.',
                'price' => 899000,
                'stock' => 15,
                'image' => 'https://images.unsplash.com/photo-1560169897-fc0cdbdfa4d5?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Action Figure Goku Ultra Instinct - Dragon Ball Super',
                'desc' => 'Son Goku dalam transformasi Ultra Instinct dengan efek aura putih yang dramatis. Detail tinggi, cocok untuk display.',
                'price' => 750000,
                'stock' => 12,
                'image' => 'https://images.unsplash.com/photo-1577741314755-048d8525d31e?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Figure Itachi Uchiha Akatsuki Ver. - Naruto Shippuden',
                'desc' => 'Itachi Uchiha dengan jubah Akatsuki ikonik dan genjutsu Tsukuyomi. Material PVC berkualitas tinggi, tinggi 20cm.',
                'price' => 675000,
                'stock' => 18,
                'image' => 'https://images.unsplash.com/photo-1578632292335-df3abbb0d586?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Figure Levi Ackerman Battle Ver. - Attack on Titan',
                'desc' => 'Kapten Levi dalam pose pertempuran dengan blade ODM Gear. Sangat detail hingga ekspresi wajah. Skala 1/7.',
                'price' => 820000,
                'stock' => 10,
                'image' => 'https://images.unsplash.com/photo-1583913836387-6a3acbf7c5a2?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Action Figure Zenitsu Agatsuma Thunder Breathing',
                'desc' => 'Zenitsu Agatsuma dalam pose Thunder Breathing dengan efek kilat kuning. Ekspresi serius yang langka dari karakter ini.',
                'price' => 545000,
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1534361960057-19f4434a884d?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Figure Monkey D Luffy Gear 5 - One Piece',
                'desc' => 'Luffy dalam transformasi Gear 5 paling epik! Efek awan putih dan tawa khasnya. Limited edition, wajib koleksi.',
                'price' => 950000,
                'stock' => 8,
                'image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Figure Mikasa Ackerman Dual Blade - Attack on Titan',
                'desc' => 'Mikasa Ackerman dengan dua bilah ODM Gear siap menyerang. Pose dinamis yang memukau, tinggi 18cm.',
                'price' => 695000,
                'stock' => 14,
                'image' => 'https://images.unsplash.com/photo-1601662528567-526cd06f6582?w=600&fit=crop&q=80',
            ],
        ];

        foreach ($actionFigureProducts as $p) {
            Product::create([
                'category_id' => $actionFigures->id,
                'name'        => $p['name'],
                'slug'        => Str::slug($p['name']),
                'description' => $p['desc'],
                'price'       => $p['price'],
                'stock'       => $p['stock'],
                'image_path'  => $p['image'],
            ]);
        }

        // === ANIME ROOM SETUP ===
        $roomProducts = [
            [
                'name' => 'Panel LED Hexagon RGB - 6 Pack Smart Lighting',
                'desc' => 'Panel hexagon LED pintar yang bisa dikontrol via aplikasi smartphone. Sempurna untuk background gaming atau setup kamar anime. 16 juta warna.',
                'price' => 850000,
                'stock' => 40,
                'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Neon Sign Custom Anime - Dekorasi Kamar Gaming',
                'desc' => 'Neon sign estetik custom bertema anime. Warna neon yang terang, cocok untuk hiasan dinding kamar gamer/anime lover.',
                'price' => 450000,
                'stock' => 30,
                'image' => 'https://images.unsplash.com/photo-1563240619-44ce0ceeb3a4?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Display Case Akrilik RGB untuk Action Figure',
                'desc' => 'Lemari display akrilik transparan dengan lampu LED RGB terintegrasi. Lindungi dan pamerkan koleksi figure anime Anda dengan gaya.',
                'price' => 680000,
                'stock' => 20,
                'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Deskmat Anime XL 900x400mm Anti-slip',
                'desc' => 'Mousepad besar bermotif anime. Permukaan halus untuk kontrol mouse presisi, dasar karet anti-slip. Ukuran XL cocok untuk full setup.',
                'price' => 195000,
                'stock' => 80,
                'image' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c3d17?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'LED Strip RGB 5 Meter - Gaming Room Ambiance',
                'desc' => 'Lampu LED strip 5 meter dengan ribuan efek warna. Mudah dipasang di belakang meja, TV, atau dinding. Remote control & app support.',
                'price' => 120000,
                'stock' => 100,
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Poster Anime Premium A2 - Demon Slayer Edition',
                'desc' => 'Poster premium ukuran A2 (42x59cm) dengan kualitas cetak tinggi. Pilihan karakter: Tanjiro, Nezuko, Zenitsu, atau Inosuke.',
                'price' => 85000,
                'stock' => 150,
                'image' => 'https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe?w=600&fit=crop&q=80',
            ],
        ];

        foreach ($roomProducts as $p) {
            Product::create([
                'category_id' => $roomSetup->id,
                'name'        => $p['name'],
                'slug'        => Str::slug($p['name']),
                'description' => $p['desc'],
                'price'       => $p['price'],
                'stock'       => $p['stock'],
                'image_path'  => $p['image'],
            ]);
        }

        // === KEYBOARD & MOUSE ===
        $keyboardProducts = [
            [
                'name' => 'Keyboard Mekanikal Anime Theme - Akko 3087',
                'desc' => 'Keyboard mekanikal 87-key dengan desain anime custom. Switch Akko CS Blue yang taktil, keycap PBT double-shot. Plug & Play.',
                'price' => 890000,
                'stock' => 20,
                'image' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Mouse Gaming Wireless RGB - 16000 DPI',
                'desc' => 'Mouse gaming wireless dengan sensor optik presisi 16000 DPI. Baterai tahan 70 jam, RGB 16 juta warna. Cocok untuk gaming dan kerja.',
                'price' => 450000,
                'stock' => 35,
                'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'Combo Keyboard + Mouse Gaming LED Anime',
                'desc' => 'Paket hemat keyboard membrane + mouse gaming dengan LED RGB. Desain anime aesthetic, plug and play tanpa driver. Cocok untuk pemula.',
                'price' => 285000,
                'stock' => 50,
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=600&fit=crop&q=80',
            ],
        ];

        foreach ($keyboardProducts as $p) {
            Product::create([
                'category_id' => $keyboards->id,
                'name'        => $p['name'],
                'slug'        => Str::slug($p['name']),
                'description' => $p['desc'],
                'price'       => $p['price'],
                'stock'       => $p['stock'],
                'image_path'  => $p['image'],
            ]);
        }

        // === HEADSET & AUDIO ===
        $audioProducts = [
            [
                'name' => 'Headset Gaming Anime Edition - Virtual 7.1 Surround',
                'desc' => 'Headset gaming dengan suara surround 7.1 virtual. Desain terinspirasi anime dengan LED RGB. Mikrofon noise-cancelling, cocok untuk gaming dan streaming.',
                'price' => 380000,
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&fit=crop&q=80',
            ],
            [
                'name' => 'TWS Earphone Gaming Low Latency - Anime Style',
                'desc' => 'True Wireless Stereo dengan latensi gaming 45ms. Driver 10mm, bass kuat untuk BGM anime. Baterai total 30 jam dengan case.',
                'price' => 220000,
                'stock' => 45,
                'image' => 'https://images.unsplash.com/photo-1606220588913-b3aacb4d2f46?w=600&fit=crop&q=80',
            ],
        ];

        foreach ($audioProducts as $p) {
            Product::create([
                'category_id' => $audio->id,
                'name'        => $p['name'],
                'slug'        => Str::slug($p['name']),
                'description' => $p['desc'],
                'price'       => $p['price'],
                'stock'       => $p['stock'],
                'image_path'  => $p['image'],
            ]);
        }
    }
}
