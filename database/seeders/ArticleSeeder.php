<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\User;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil akun admin sebagai penulis artikel
        $admin = User::where('role', 'admin')->firstOrFail();

        $articles = [
            [
                'title' => 'Mengenal dan Mencegah Penyakit pada Daun Kopi',
                'content' => implode("\n\n", [
                    'Daun merupakan salah satu bagian penting pada tanaman kopi karena berperan dalam proses fotosintesis dan mendukung pertumbuhan tanaman. Kondisi daun dapat menjadi salah satu indikator kesehatan tanaman. Oleh karena itu, pemeriksaan daun secara rutin perlu dilakukan agar gejala gangguan dapat diketahui sejak dini.',

                    'Beberapa penyakit yang dapat menyerang daun kopi antara lain Cercospora, Rust (karat daun), dan Phoma. Penyakit Cercospora umumnya ditandai dengan munculnya bercak pada permukaan daun. Karat daun dapat dikenali melalui bercak berwarna kekuningan hingga jingga yang biasanya disertai serbuk pada bagian bawah daun. Sementara itu, Phoma dapat menimbulkan bercak dan kerusakan jaringan pada bagian tanaman yang terserang.',

                    'Untuk membantu mencegah penyebaran penyakit, lakukan pemeriksaan tanaman secara berkala. Perhatikan perubahan warna daun, bentuk bercak, serta kondisi permukaan daun. Hindari membiarkan bagian tanaman yang terserang menumpuk di sekitar kebun, terutama apabila berpotensi menjadi sumber penyebaran penyakit.',

                    'Pemeliharaan kebun juga perlu diperhatikan. Jaga kebersihan area tanam, lakukan pemangkasan sesuai kebutuhan, dan pastikan kondisi kebun memiliki sirkulasi udara yang baik. Pengelolaan lingkungan kebun yang tepat dapat membantu mengurangi kondisi yang mendukung perkembangan penyakit.',

                    'Apabila ditemukan gejala yang mencurigakan, pisahkan pengamatan tanaman yang terserang dan dokumentasikan kondisi daunnya. Gunakan fitur ScanKopi untuk membantu mengidentifikasi kemungkinan penyakit berdasarkan gambar daun. Hasil identifikasi sebaiknya digunakan sebagai informasi awal dan tetap perlu disesuaikan dengan kondisi tanaman di lapangan.'
                ]),
                'image_url' => null,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Pentingnya Sanitasi Kebun Kopi',
                'content' => implode("\n\n", [
                    'Sanitasi kebun merupakan kegiatan menjaga kebersihan lingkungan perkebunan agar tanaman kopi dapat tumbuh dalam kondisi yang lebih sehat. Kegiatan ini menjadi salah satu bagian penting dalam pemeliharaan tanaman karena lingkungan kebun yang tidak terawat dapat mendukung munculnya berbagai gangguan tanaman.',

                    'Salah satu langkah sanitasi adalah membersihkan daun, ranting, dan bagian tanaman yang telah gugur atau terinfeksi. Sisa tanaman yang terserang sebaiknya tidak dibiarkan menumpuk di sekitar tanaman. Penanganannya perlu dilakukan secara tepat agar bagian yang berpotensi menjadi sumber penyebaran penyakit tidak terus berada di lingkungan kebun.',

                    'Selain membersihkan sisa tanaman, lakukan pemangkasan pada bagian yang kering, rusak, atau terserang sesuai kebutuhan. Pemangkasan juga dapat membantu memperbaiki sirkulasi udara dan masuknya cahaya matahari ke area tanaman. Gunakan peralatan yang bersih dan rawat peralatan setelah digunakan.',

                    'Perhatikan pula kondisi lingkungan kebun, seperti kelembapan, drainase, dan keberadaan gulma. Pastikan air tidak menggenang terlalu lama di sekitar tanaman. Gulma yang tumbuh berlebihan juga perlu dikendalikan agar tidak mengganggu pertumbuhan tanaman kopi.',

                    'Sanitasi sebaiknya dilakukan secara rutin, bukan hanya ketika penyakit sudah terlihat. Dengan menjaga kebersihan kebun dan melakukan pemeriksaan secara berkala, kondisi tanaman dapat lebih mudah dipantau dan potensi penyebaran gangguan tanaman dapat ditekan.'
                ]),
                'image_url' => null,
                'created_by' => $admin->id,
            ],
            [
                'title' => 'Tips Memantau Kesehatan Tanaman Kopi',
                'content' => implode("\n\n", [
                    'Pemantauan kesehatan tanaman kopi merupakan kegiatan penting untuk mengetahui perkembangan dan kondisi tanaman dari waktu ke waktu. Pemeriksaan yang dilakukan secara teratur dapat membantu pekerja mengenali perubahan kondisi tanaman sebelum kerusakan menjadi lebih parah.',

                    'Mulailah pemeriksaan dengan mengamati kondisi daun. Perhatikan apakah terdapat perubahan warna, bercak, lubang, bagian yang mengering, atau kerusakan jaringan. Amati juga bagian bawah daun karena beberapa gejala penyakit dapat terlihat lebih jelas pada permukaan tersebut.',

                    'Selain daun, periksa batang, cabang, dan kondisi tanaman secara keseluruhan. Perhatikan apakah terdapat bagian yang layu, mengering, atau menunjukkan perubahan yang tidak biasa. Kondisi tanah dan lingkungan sekitar tanaman juga perlu diperhatikan, termasuk kelembapan serta kemungkinan adanya genangan air.',

                    'Dokumentasikan hasil pemeriksaan dengan mengambil foto dan mencatat tanggal pengamatan. Jika memungkinkan, gunakan sudut pengambilan gambar dan kondisi pencahayaan yang cukup konsisten agar perubahan tanaman lebih mudah dibandingkan dari waktu ke waktu.',

                    'ScanKopi dapat membantu proses pemeriksaan dengan mengidentifikasi kemungkinan penyakit berdasarkan gambar daun kopi. Pekerja dapat mengunggah gambar daun untuk memperoleh hasil analisis awal. Perlu diingat bahwa hasil sistem merupakan bantuan identifikasi, sehingga pemeriksaan langsung tetap diperlukan sebelum menentukan tindakan penanganan.',

                    'Lakukan pemantauan secara konsisten dan catat setiap perubahan yang ditemukan. Informasi tersebut dapat membantu pekerja mengetahui kondisi tanaman, mengevaluasi pemeliharaan kebun, serta menentukan kapan diperlukan pemeriksaan atau penanganan lebih lanjut.'
                ]),
                'image_url' => null,
                'created_by' => $admin->id,
            ],
        ];

        foreach ($articles as $articleData) {
            Article::updateOrCreate(
                ['title' => $articleData['title']],
                $articleData
            );
        }
    }
}
