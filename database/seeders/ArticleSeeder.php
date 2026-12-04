<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Seed baseline public articles using canonical .make assets idempotently.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Pentingnya Pendidikan bagi Anak di Pelosok Negeri',
                'slug' => 'pentingnya-pendidikan-bagi-anak-di-pelosok-negeri',
                'content' => '<p>Pendidikan adalah hak dasar setiap anak, namun kenyataannya masih banyak anak-anak di pelosok negeri yang belum mendapatkan akses pendidikan yang layak. Kendala geografis, kurangnya infrastruktur, dan minimnya tenaga pengajar seringkali menjadi penghalang utama bagi mereka untuk bersekolah dan menggapai cita-cita.</p><p>Tanpa pendidikan, rantai kemiskinan akan terus berlanjut dari generasi ke generasi. Oleh karena itu, investasi pada pendidikan di daerah terpencil bukan hanya soal memberikan ilmu, melainkan tentang membangun fondasi kesejahteraan bagi masyarakat setempat.</p>',
                'image' => 'assets/program-pendidikan.png',
                'status' => 'published',
                'published_at' => '2026-06-12 08:00:00',
            ],
            [
                'title' => 'Bantuan Medis & Terapi Gratis untuk Masyarakat Pelosok',
                'slug' => 'bantuan-medis-untuk-daerah-terdampak-bencana-alam',
                'content' => '<p>Akses terhadap layanan kesehatan dan terapi medis merupakan kebutuhan mendesak bagi masyarakat prasejahtera dan penyintas bencana. Keterbatasan fasilitas medis sering kali membuat pasien pasca-stroke dan balita dengan penyakit bawaan kesulitan mendapatkan penanganan.</p><p>Melalui layanan terapi medis gratis Bakti Merah Putih, tim relawan kesehatan hadir langsung mendampingi penerima manfaat tanpa biaya.</p>',
                'image' => 'assets/program-kesehatan.png',
                'status' => 'published',
                'published_at' => '2026-06-18 08:00:00',
            ],
            [
                'title' => 'Bagaimana Donasi Anda Mengubah Hidup Seseorang',
                'slug' => 'bagaimana-donasi-anda-mengubah-hidup-seseorang',
                'content' => '<p>Setiap rupiah yang didonasikan memiliki kekuatan untuk mengubah jalan hidup seseorang yang sedang berada di titik terendahnya. Transparansi dan ketepatan sasaran selalu menjadi komitmen utama Yayasan Bakti Merah Putih dalam menyalurkan amanah publik.</p>',
                'image' => 'assets/program-sosial.jpeg',
                'status' => 'published',
                'published_at' => '2026-06-25 08:00:00',
            ],
            [
                'title' => 'Peran Air Bersih dan Sanitasi untuk Kesehatan Keluarga',
                'slug' => 'peran-air-bersih-dalam-mencegah-stunting-pada-balita',
                'content' => '<p>Penyediaan infrastruktur air bersih seperti sumur bor dan sistem filtrasi menjadi bagian penting dalam menjaga kesehatan keluarga dan mencegah risiko penyakit bawaan air di wilayah rawan kekeringan.</p>',
                'image' => 'assets/program-kesehatan.png',
                'status' => 'published',
                'published_at' => '2026-05-28 08:00:00',
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
