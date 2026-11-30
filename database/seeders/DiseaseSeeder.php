<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Disease;

class DiseaseSeeder extends Seeder
{
    public function run(): void
    {
        Disease::insert([
            [
                'name' => 'Cercospora',
                'description' => 'Penyakit bercak daun kopi yang disebabkan oleh jamur Cercospora coffeicola.',
                'symptoms' => 'Muncul bercak berbentuk bulat pada daun, umumnya berwarna cokelat dengan bagian tengah lebih terang.',
                'treatment' => 'Lakukan sanitasi tanaman, perbaiki kondisi pertumbuhan dan pemeliharaan tanaman, serta gunakan pengendalian penyakit sesuai rekomendasi ahli pertanian.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Rust',
                'description' => 'Penyakit karat daun kopi yang dikenal sebagai coffee leaf rust dan disebabkan oleh jamur Hemileia vastatrix.',
                'symptoms' => 'Muncul bercak berwarna kuning hingga jingga pada permukaan daun, disertai serbuk berwarna jingga pada bagian bawah daun.',
                'treatment' => 'Lakukan pemantauan tanaman, sanitasi kebun, pemangkasan untuk memperbaiki sirkulasi udara, serta pengendalian sesuai rekomendasi ahli pertanian.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Phoma',
                'description' => 'Penyakit tanaman kopi yang berkaitan dengan infeksi jamur dari kelompok Phoma.',
                'symptoms' => 'Gejala dapat berupa bercak atau kerusakan jaringan pada daun dan bagian tanaman lainnya.',
                'treatment' => 'Lakukan sanitasi tanaman, pangkas bagian yang terserang, dan perbaiki kondisi lingkungan tumbuh. Pengendalian lebih lanjut disesuaikan dengan identifikasi penyakit.',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
