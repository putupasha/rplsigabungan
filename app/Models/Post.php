<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // Nonaktifkan timestamps jika Anda tidak menggunakan kolom created_at/updated_at di database
    public $timestamps = false;

    /**
     * Mengambil semua data Franchise untuk halaman Home.
     * @return array
     */
    public static function getAllFranchiseData()
    {
        return [
            [
                'title' => 'Special Sambal',
                'image' => 'images/3.jpg', // Path ke public/images
                'description' => 'Restoran Khas Sambal. Waroeng Spesial Sambal SS berdiri pada tanggal 20 Agustus 2002 dan kini memiliki 100 cabang yang tersebar dari Jawa - Bali hingga Asia.',
                'color' => 'bg-info bg-opacity-25' // Kelas Bootstrap untuk styling
            ],
            [
                'title' => 'Sate Pak Pong',
                'image' => 'images/sate_pak_pong.jpg',
                'description' => 'Cari Satay di Jogja. Menu masakan yang berbahan dasar Daging kambing. Olahan Sate klatak merupakan menu makanan khas Kabupaten Bantul.',
                'color' => 'bg-warning bg-opacity-25'
            ],
            [
                'title' => 'Gudeg Sagan',
                'image' => 'images/gudeg_sagan.jpg',
                'description' => 'Authentic Jogja Food. Gudeg adalah makanan khas Yogyakarta dan Jawa Tengah yang terbuat dari nangka muda yang dimasak berjam-jam dengan santan, gula merah, dan rempah-rempah.',
                'color' => 'bg-danger bg-opacity-25'
            ],
            [
                'title' => 'Sushi Cerita',
                'image' => 'images/sushi_cerita.jpg',
                'description' => 'Sushi Untuk Mahasiswa. Restoran di Sleman dan Mlati, Yogyakarta yang menawarkan masakan Jepang modern dengan menu beragam, seperti sushi, takoyaki, dan ramen.',
                'color' => 'bg-secondary bg-opacity-25'
            ],
            [
                'title' => 'Mie Ayam Tumini',
                'image' => 'images/mie_ayam.jpg',
                'description' => 'Mie Ayam Tumini adalah mie ayam legendaris di Jogja dengan kuah kental manis gurih dan porsi besar.',
                'color' => 'bg-primary bg-opacity-25'
            ],
            [
                'title' => 'Angkringan Kopi Joss',
                'image' => 'images/kopi_joss.jpg',
                'description' => 'Tempat nongkrong khas Jogja yang terkenal dengan menu nasi kucing dan Kopi Joss (kopi yang dicelup arang panas).',
                'color' => 'bg-success bg-opacity-25'
            ],
        ];
    }

    /**
     * Mengambil data Programmer untuk halaman About Us.
     * @return array
     */
    public static function getProgrammerData()
    {
        return [
            'Programmer 1' => [
                'nama' => 'PUTU GUNADHI PASHA', // Ganti dengan data Anda
                'nim' => '24010600004', // Ganti dengan data Anda
                'role' => 'Programmer 1 alias Head of Programmer.',
                'image' => 'images/Pasha.jpg',
                'background_color' => 'bg-info bg-opacity-10'
            ],
            'Programmer 2' => [
                'nama' => 'M. ALVIN AL BARRI', // Ganti dengan data Anda
                'nim' => '2201060014', // Ganti dengan data Anda
                'role' => 'Programmer 2 partner assistant.',
                'image' => 'images/Alvin.jpg',
                'background_color' => 'bg-success bg-opacity-10'
            ],
        ];
    }
}
