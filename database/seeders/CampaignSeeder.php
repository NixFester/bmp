<?php

namespace Database\Seeders;

use App\Models\Campaign;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    /**
     * Seed the 5 canonical programs from the .make design with matching assets.
     */
    public function run(): void
    {
        $programs = [
            [
                'slug' => 'terapi-medis-gratis',
                'legacy_slug' => 'bakti-kesehatan',
                'name' => 'Terapi Medis Gratis (Listrik & Laser) & Pengobatan Pasien Bawaan',
                'location' => 'Cipete Selatan Jakarta Selatan, Kebumen & Purworejo',
                'nominal' => 250000000,
                'rfm_score' => 'A+',
                'status' => 'Aktif',
                'category' => 'Kesehatan',
                'image' => 'assets/program-kesehatan.png',
                'description' => 'Memfasilitasi terapi gratis bagi lansia, terapi laser dan elektro-medis bagi penderita pasca-stroke, kelumpuhan, serta balita penyakit bawaan.',
                'label' => 'Darurat Medis',
                'volunteer_target' => 15,
                'activity_date' => '2026-07-18',
            ],
            [
                'slug' => 'dukungan-guru-honor',
                'legacy_slug' => 'bakti-pendidikan',
                'name' => 'Dukungan Insentif Guru Honor & Bantuan Operasional Sekolah Terpencil',
                'location' => 'Rumpin Bogor & Timor Tengah Selatan NTT',
                'nominal' => 180000000,
                'rfm_score' => 'A+',
                'status' => 'Aktif',
                'category' => 'Pendidikan',
                'image' => 'images/program-guru.webp',
                'description' => 'Apresiasi pahlawan tanpa tanda jasa dan pemenuhan sarana belajar bagi 200 murid di wilayah pelosok Indonesia Timur dan daerah tertinggal.',
                'label' => 'Pendidikan Bersama',
                'volunteer_target' => 12,
                'activity_date' => '2026-07-10',
            ],
            [
                'slug' => 'tanggap-sosial-kemanusiaan',
                'legacy_slug' => 'bakti-bencana',
                'name' => 'Berbagi Takjil Gratis, Dapur Umum Bencana & Santunan Lansia-Duafa',
                'location' => 'Jakarta Selatan, Sigi & Palu',
                'nominal' => 320000000,
                'rfm_score' => 'A',
                'status' => 'Aktif',
                'category' => 'Sosial & Kemanusiaan',
                'image' => 'assets/kegiatan-takjil-1.jpg',
                'description' => 'Distribusi makanan siap saji, aksi berbagi takjil gratis di Jalan Raya Fatmawati, kebutuhan pokok lansia, serta dapur darurat korban bencana.',
                'label' => 'Tanggap Darurat',
                'volunteer_target' => 25,
                'activity_date' => '2026-06-25',
            ],
            [
                'slug' => 'sumur-bor-air-bersih',
                'legacy_slug' => 'bakti-lingkungan',
                'name' => 'Sumur Bor & Instalasi Air Bersih untuk Daerah Rawan Kekeringan',
                'location' => 'Kabupaten Bekasi & Nusa Tenggara Timur',
                'nominal' => 150000000,
                'rfm_score' => 'A',
                'status' => 'Aktif',
                'category' => 'Lingkungan',
                'image' => 'assets/program-air-bersih.jpg',
                'description' => 'Penyediaan alat penyaring air minum layak konsumsi dan sistem pemipaan air bersih untuk warga di wilayah rawan kekeringan dan krisis air.',
                'label' => 'Infrastruktur Air',
                'volunteer_target' => 10,
                'activity_date' => '2026-05-28',
            ],
            [
                'slug' => 'karpet-sajadah-musala',
                'legacy_slug' => 'bakti-fasilitas',
                'name' => 'Pengadaan Karpet & Sajadah Musala Terkurasi Non-Komersial',
                'location' => 'Pedesaan Indonesia',
                'nominal' => 90000000,
                'rfm_score' => 'A',
                'status' => 'Aktif',
                'category' => 'Fasilitas Ibadah',
                'image' => 'assets/kegiatan-sosial-lapangan.jpg',
                'description' => 'Penyediaan karpet dan sajadah berkualitas untuk musala pedesaan yang membutuhkan, dikurasi secara akuntabel tanpa komersialisasi.',
                'label' => 'Terkurasi Amanah',
                'volunteer_target' => 8,
                'activity_date' => '2026-07-15',
            ],
        ];

        foreach ($programs as $item) {
            $slug = $item['slug'];
            $legacySlug = $item['legacy_slug'];
            unset($item['legacy_slug']);

            $existing = Campaign::whereIn('slug', [$slug, $legacySlug])->first();

            if ($existing) {
                $existing->update($item);
            } else {
                Campaign::create($item);
            }
        }
    }
}
