<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiksi', 'icon' => '📚'],
            ['name' => 'Anak', 'icon' => '🧸'],
            ['name' => 'Teknologi', 'icon' => '💻'],
            ['name' => 'Kuliner', 'icon' => '🍳'],
            ['name' => 'Pengembangan Diri', 'icon' => '🌱'],
            ['name' => 'Sejarah', 'icon' => '🏛️'],
            ['name' => 'Bisnis', 'icon' => '💼'],
        ];

        $catIds = [];
        foreach ($categories as $cat) {
            $created = Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'icon' => $cat['icon'],
            ]);
            $catIds[$cat['name']] = $created->id;
        }

        $books = [
            [
                'category' => 'Pengembangan Diri',
                'title' => 'Kebun Atap Kota',
                'author' => 'Wulan Sekar',
                'description' => 'Panduan praktis berkebun di lahan sempit perkotaan dengan konsep hidroponik dan tabulampot.',
                'price' => 68000,
                'stock' => 15,
                'rating' => 4.8,
                'cover' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=400&q=80',
                'is_best_seller' => false,
            ],
            [
                'category' => 'Bisnis',
                'title' => 'Akuntansi untuk Pemula',
                'author' => 'Rina Maharani',
                'description' => 'Belajar dasar-dasar pembukuan, laporan laba rugi, dan neraca keuangan dengan bahasa yang mudah dipahami.',
                'price' => 90000,
                'stock' => 12,
                'rating' => 4.7,
                'cover' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=400&q=80',
                'is_best_seller' => false,
            ],
            [
                'category' => 'Teknologi',
                'title' => 'Algoritma Tanpa Drama',
                'author' => 'Bagas Prakoso',
                'description' => 'Memahami struktur data dan logika pemrograman secara visual tanpa rumus yang membingungkan.',
                'price' => 98000,
                'stock' => 20,
                'rating' => 4.9,
                'cover' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=400&q=80',
                'is_best_seller' => true,
            ],
            [
                'category' => 'Fiksi',
                'title' => 'Hujan di Kota Tua',
                'author' => 'Laras Pamungkas',
                'description' => 'Kisah pertemuan dua insan di sudut kota tua yang menyimpan rahasia masa lalu.',
                'price' => 85000,
                'stock' => 10,
                'rating' => 4.9,
                'cover' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=400&q=80',
                'is_best_seller' => true,
            ],
            [
                'category' => 'Teknologi',
                'title' => 'Pemrograman Web Dasar',
                'author' => 'Bagas Prakoso',
                'description' => 'Langkah demi langkah membangun website modern dari nol menggunakan HTML, CSS, JavaScript, dan PHP.',
                'price' => 105000,
                'stock' => 18,
                'rating' => 4.8,
                'cover' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=400&q=80',
                'is_best_seller' => true,
            ],
            [
                'category' => 'Kuliner',
                'title' => 'Dapur Nusantara',
                'author' => 'Wulan Sekar',
                'description' => 'Kumpulan resep warisan kuliner khas daerah Indonesia lengkap dengan rahasia bumbu rempahnya.',
                'price' => 120000,
                'stock' => 8,
                'rating' => 4.9,
                'cover' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80',
                'is_best_seller' => false,
            ],
            [
                'category' => 'Pengembangan Diri',
                'title' => 'Rumus Pagi',
                'author' => 'Dimas Aryo',
                'description' => 'Membangun rutinitas pagi yang produktif untuk meningkatkan fokus dan ketenangan pikiran sepanjang hari.',
                'price' => 72000,
                'stock' => 14,
                'rating' => 4.6,
                'cover' => 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&w=400&q=80',
                'is_best_seller' => false,
            ],
            [
                'category' => 'Fiksi',
                'title' => 'Surat untuk Januari',
                'author' => 'Laras Pamungkas',
                'description' => 'Antologi surat dan catatan perjalanan tentang harapan baru di awal tahun.',
                'price' => 79000,
                'stock' => 9,
                'rating' => 4.8,
                'cover' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=400&q=80',
                'is_best_seller' => true,
            ],
            [
                'category' => 'Anak',
                'title' => 'Peta Bintang Kecil',
                'author' => 'Nirmala Dewi',
                'description' => 'Petualangan seru mengenal rasi bintang dan tata surya bersama karakter ilustrasi yang menggemaskan.',
                'price' => 55000,
                'stock' => 25,
                'rating' => 4.9,
                'cover' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=400&q=80',
                'is_best_seller' => false,
            ],
            [
                'category' => 'Sejarah',
                'title' => 'Sejarah Pasar Rempah',
                'author' => 'Hendra Kusuma',
                'description' => 'Menelusuri jejak perdagangan rempah Nusantara yang mengubah peta pelayaran dunia.',
                'price' => 110000,
                'stock' => 0, // Stok habis sesuai Figma!
                'rating' => 4.9,
                'cover' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=400&q=80',
                'is_best_seller' => false,
            ],
        ];

        foreach ($books as $book) {
            Book::create([
                'category_id' => $catIds[$book['category']],
                'title' => $book['title'],
                'slug' => Str::slug($book['title']),
                'author' => $book['author'],
                'description' => $book['description'],
                'price' => $book['price'],
                'stock' => $book['stock'],
                'rating' => $book['rating'],
                'cover' => $book['cover'],
                'is_best_seller' => $book['is_best_seller'],
            ]);
        }
    }
}