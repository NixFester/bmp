<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\DistributionReport;
use App\Models\Donation;
use App\Models\Gallery;
use App\Models\LegalDocument;
use App\Models\ProgramDocumentation;
use App\Models\User;
use App\Services\PublicHomeCache;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductionDataSeeder extends Seeder
{
    /**
     * Seed every .make collection idempotently using canonical .make data and assets.
     */
    public function run(): void
    {
        $programs = Campaign::all()->keyBy('slug');

        // 1. Verified Donors matching .make Donors collection
        $donorsSeed = [
            [
                'email' => 'nabila.arimbi@email.com',
                'name' => 'Nabila Arimbi',
                'phone' => '+62 812 3456 7890',
                'verification_status' => 'verified',
                'total_donation' => 1250000,
                'rfm_score' => 'A+',
                'preferred_payment_method' => 'VA_BCA',
                'created_at' => '2025-08-17 09:00:00',
            ],
            [
                'email' => 'budi.santoso@email.com',
                'name' => 'Budi Santoso',
                'phone' => '+62 813 2211 9087',
                'verification_status' => 'verified',
                'total_donation' => 750000,
                'rfm_score' => 'A',
                'preferred_payment_method' => 'QRIS',
                'created_at' => '2026-01-12 10:30:00',
            ],
            [
                'email' => 'rahmawati@email.com',
                'name' => 'Ibu Rahmawati',
                'phone' => '+62 811 9034 1122',
                'verification_status' => 'verified',
                'total_donation' => 1000000,
                'rfm_score' => 'A',
                'preferred_payment_method' => 'TRANSFER_BANK',
                'created_at' => '2026-03-09 08:15:00',
            ],
            [
                'email' => 'hendra.wijaya@email.com',
                'name' => 'Dr. Hendra Wijaya',
                'phone' => '+62 815 7788 2211',
                'verification_status' => 'verified',
                'total_donation' => 2500000,
                'rfm_score' => 'A+',
                'preferred_payment_method' => 'TRANSFER_BANK',
                'created_at' => '2025-11-20 13:45:00',
            ],
        ];

        $donorsByEmail = [];
        foreach ($donorsSeed as $donorData) {
            $donor = User::where('email', $donorData['email'])->first();
            if (! $donor) {
                $donor = new User;
                $donor->email = $donorData['email'];
                $donor->password = Hash::make('donor12345');
            }
            $donor->name = $donorData['name'];
            $donor->phone = $donorData['phone'];
            $donor->verification_status = $donorData['verification_status'];
            $donor->total_donation = $donorData['total_donation'];
            $donor->rfm_score = $donorData['rfm_score'];
            $donor->preferred_payment_method = $donorData['preferred_payment_method'];
            $donor->notifications_enabled = true;
            $donor->is_admin = false;
            $donor->save();

            $donorsByEmail[$donor->email] = $donor;
        }

        // 2. Donations matching .make Donations collection (TRX-8801..TRX-8806)
        $donationsSeed = [
            [
                'transaction_id' => 'TRX-8801',
                'donor_email' => null,
                'donor_name' => 'Hamba Allah',
                'program_slug' => 'terapi-medis-gratis',
                'amount' => 1500000,
                'payment_method' => 'QRIS',
                'donation_type' => 'umum',
                'package_label' => null,
                'receipt_number' => 'BMP-2026-8801',
                'donated_at' => '2026-07-21 09:12:00',
            ],
            [
                'transaction_id' => 'TRX-8802',
                'donor_email' => 'nabila.arimbi@email.com',
                'donor_name' => 'Nabila Arimbi',
                'program_slug' => 'dukungan-guru-honor',
                'amount' => 500000,
                'payment_method' => 'VA_BCA',
                'donation_type' => 'umum',
                'package_label' => null,
                'receipt_number' => 'BMP-2026-8802',
                'donated_at' => '2026-07-21 08:45:00',
            ],
            [
                'transaction_id' => 'TRX-8803',
                'donor_email' => null,
                'donor_name' => 'PT Surya Mulia Kencana',
                'program_slug' => 'sumur-bor-air-bersih',
                'amount' => 15000000,
                'payment_method' => 'TRANSFER_BANK',
                'donation_type' => 'umum',
                'package_label' => null,
                'receipt_number' => 'BMP-2026-8803',
                'donated_at' => '2026-07-20 14:20:00',
            ],
            [
                'transaction_id' => 'TRX-8804',
                'donor_email' => 'budi.santoso@email.com',
                'donor_name' => 'Budi Santoso',
                'program_slug' => 'tanggap-sosial-kemanusiaan',
                'amount' => 250000,
                'payment_method' => 'QRIS',
                'donation_type' => 'umum',
                'package_label' => null,
                'receipt_number' => 'BMP-2026-8804',
                'donated_at' => '2026-07-19 17:05:00',
            ],
            [
                'transaction_id' => 'TRX-8805',
                'donor_email' => 'rahmawati@email.com',
                'donor_name' => 'Ibu Rahmawati',
                'program_slug' => 'karpet-sajadah-musala',
                'amount' => 1000000,
                'payment_method' => 'TRANSFER_BANK',
                'donation_type' => 'paket',
                'package_label' => 'Paket Karpet & Sajadah Musala',
                'receipt_number' => 'BMP-2026-8805',
                'donated_at' => '2026-07-18 11:30:00',
            ],
            [
                'transaction_id' => 'TRX-8806',
                'donor_email' => 'hendra.wijaya@email.com',
                'donor_name' => 'Dr. Hendra Wijaya',
                'program_slug' => 'terapi-medis-gratis',
                'amount' => 2500000,
                'payment_method' => 'TRANSFER_BANK',
                'donation_type' => 'umum',
                'package_label' => null,
                'receipt_number' => 'BMP-2026-8806',
                'donated_at' => '2026-06-15 10:00:00',
            ],
        ];

        foreach ($donationsSeed as $row) {
            $campaign = $programs->get($row['program_slug']) ?? $programs->first();
            if (! $campaign) {
                continue;
            }

            $donorId = $row['donor_email'] ? ($donorsByEmail[$row['donor_email']]?->id ?? null) : null;

            Donation::updateOrCreate(
                ['transaction_id' => $row['transaction_id']],
                [
                    'user_id' => $donorId,
                    'donor_name' => $row['donor_name'],
                    'campaign_id' => $campaign->id,
                    'amount' => $row['amount'],
                    'payment_method' => $row['payment_method'],
                    'donation_type' => $row['donation_type'],
                    'package_label' => $row['package_label'],
                    'status' => 'Berhasil',
                    'settlement_status' => 'settled',
                    'receipt_number' => $row['receipt_number'],
                    'donated_at' => $row['donated_at'],
                ]
            );
        }

        // 3. Legal Documents (Dokumen resmi menyusul via Portal Pengelola)
        $legalDocsSeed = [
            [
                'document_type' => 'akta',
                'title' => 'Akta Pendirian & SK Kemenkumham',
                'description' => 'Dokumen pendirian badan hukum Yayasan Bakti Merah Putih sebagai lembaga sosial non-pemerintah yang independen. Berkas resmi segera diunggah melalui portal pengelola.',
                'document_number' => null,
                'status' => 'published',
                'sort_order' => 1,
            ],
            [
                'document_type' => 'npwp',
                'title' => 'NPWP Yayasan',
                'description' => 'Dokumen identitas perpajakan yayasan sebagai bagian dari tata kelola organisasi. Nomor resmi tidak ditampilkan sebelum berkas publik dikonfirmasi.',
                'document_number' => null,
                'status' => 'published',
                'sort_order' => 2,
            ],
            [
                'document_type' => 'nib',
                'title' => 'Nomor Induk Berusaha (NIB)',
                'description' => 'Dokumen administrasi kelembagaan untuk mendukung akuntabilitas operasional yayasan non-pemerintah. Berkas resmi segera tersedia setelah unggahan admin.',
                'document_number' => null,
                'status' => 'published',
                'sort_order' => 3,
            ],
            [
                'document_type' => 'pub',
                'title' => 'Izin PUB Dinas Sosial',
                'description' => 'Informasi perizinan pengumpulan uang atau barang melalui instansi sosial terkait. Berkas dapat ditambahkan oleh pengelola setelah siap dipublikasikan.',
                'document_number' => null,
                'status' => 'published',
                'sort_order' => 4,
            ],
        ];

        foreach ($legalDocsSeed as $docData) {
            LegalDocument::updateOrCreate(
                ['document_type' => $docData['document_type']],
                $docData
            );
        }

        // 4. Program Documentations matched to real BMP activity photos
        $docsSeed = [
            [
                'title' => 'Dokumentasi layanan terapi gratis',
                'program_slug' => 'terapi-medis-gratis',
                'image_path' => 'assets/program-kesehatan.png',
                'caption' => 'Pelayanan terapi gratis bagi warga lanjut usia di RPTRA Taman Gajah, Cipete Selatan.',
                'activity_date' => '2026-06-18',
                'location' => 'RPTRA Taman Gajah, Jakarta Selatan',
                'status' => 'published',
                'sort_order' => 1,
            ],
            [
                'title' => 'Pendampingan sesi terapi kesehatan lansia',
                'program_slug' => 'terapi-medis-gratis',
                'image_path' => 'assets/kegiatan-terapi-lansia-2.jpg',
                'caption' => 'Tim Bakti Merah Putih mendampingi warga lansia mengikuti sesi terapi kesehatan gratis.',
                'activity_date' => '2026-06-20',
                'location' => 'Cipete Selatan, Jakarta Selatan',
                'status' => 'published',
                'sort_order' => 2,
            ],
            [
                'title' => 'Dokumentasi dukungan pendidikan',
                'program_slug' => 'dukungan-guru-honor',
                'image_path' => 'assets/kegiatan-pendidikan-guru.jpg',
                'caption' => 'Kunjungan dan apresiasi Bakti untuk Pendidikan bagi para guru yang berjuang di lapangan.',
                'activity_date' => '2026-06-12',
                'location' => 'Rumpin, Kabupaten Bogor',
                'status' => 'published',
                'sort_order' => 3,
            ],
            [
                'title' => 'Apresiasi pelajar dan kegiatan pembinaan',
                'program_slug' => 'dukungan-guru-honor',
                'image_path' => 'assets/program-pendidikan.png',
                'caption' => 'Penyerahan paket dukungan pendidikan bersama mitra komunitas dan tenaga pengajar.',
                'activity_date' => '2026-06-14',
                'location' => 'Indonesia',
                'status' => 'published',
                'sort_order' => 4,
            ],
            [
                'title' => 'Dokumentasi berbagi dan bantuan kemanusiaan',
                'program_slug' => 'tanggap-sosial-kemanusiaan',
                'image_path' => 'assets/kegiatan-takjil-1.jpg',
                'caption' => 'Pembagian takjil gratis bersama relawan Bakti Merah Putih di Jl. Raya Fatmawati.',
                'activity_date' => '2026-06-05',
                'location' => 'Jl. Raya Fatmawati, Jakarta Selatan',
                'status' => 'published',
                'sort_order' => 5,
            ],
            [
                'title' => 'Distribusi paket berbuka puasa untuk warga',
                'program_slug' => 'tanggap-sosial-kemanusiaan',
                'image_path' => 'assets/kegiatan-takjil-2.jpg',
                'caption' => 'Relawan Bakti Merah Putih menyalurkan paket makanan berbuka bagi pekerja jalanan dan warga.',
                'activity_date' => '2026-06-06',
                'location' => 'Cipete, Jakarta Selatan',
                'status' => 'published',
                'sort_order' => 6,
            ],
            [
                'title' => 'Dokumentasi persiapan program air bersih',
                'program_slug' => 'sumur-bor-air-bersih',
                'image_path' => 'assets/program-air-bersih.jpg',
                'caption' => 'Program Air Bersih Bakti Merah Putih — menghadirkan akses air minum layak bagi warga.',
                'activity_date' => '2026-05-28',
                'location' => 'Kabupaten Bekasi & NTT',
                'status' => 'published',
                'sort_order' => 7,
            ],
        ];

        foreach ($docsSeed as $docItem) {
            $campaign = $programs->get($docItem['program_slug']) ?? $programs->first();
            if (! $campaign) {
                continue;
            }

            ProgramDocumentation::updateOrCreate(
                ['title' => $docItem['title']],
                [
                    'campaign_id' => $campaign->id,
                    'image_path' => $docItem['image_path'],
                    'caption' => $docItem['caption'],
                    'activity_date' => $docItem['activity_date'],
                    'location' => $docItem['location'],
                    'status' => $docItem['status'],
                    'sort_order' => $docItem['sort_order'],
                ]
            );
        }

        // 5. Distribution Reports matched to real BMP activity photos
        $reportsSeed = [
            [
                'title' => 'Penyaluran Layanan Terapi Medis Gratis Juli 2026',
                'program_slug' => 'terapi-medis-gratis',
                'summary' => 'Tim medis dan relawan menyelenggarakan sesi terapi gratis bagi lansia serta terapi laser medis untuk penderita pasca-stroke dan kelumpuhan.',
                'distributed_amount' => 185400000,
                'beneficiaries' => '340 pasien terapi dan 28 balita',
                'location' => 'Cipete Selatan Jakarta Selatan, Kebumen & Purworejo',
                'report_date' => '2026-07-18',
                'documentation_image' => 'assets/kegiatan-terapi-lansia-1.jpg',
                'status' => 'published',
            ],
            [
                'title' => 'Apresiasi Guru Honorer dan Paket Belajar Pelosok',
                'program_slug' => 'dukungan-guru-honor',
                'summary' => 'Penyaluran dukungan operasional dan insentif kesejahteraan bagi guru honorer di wilayah pelosok disertai paket belajar baru.',
                'distributed_amount' => 135000000,
                'beneficiaries' => '45 guru honorer dan 310 siswa',
                'location' => 'Rumpin Bogor & Timor Tengah Selatan NTT',
                'report_date' => '2026-07-10',
                'documentation_image' => 'assets/kegiatan-pendidikan-guru.jpg',
                'status' => 'published',
            ],
            [
                'title' => 'Berbagi Takjil, Dapur Umum & Santunan Lansia-Duafa',
                'program_slug' => 'tanggap-sosial-kemanusiaan',
                'summary' => 'Aksi kemanusiaan terpadu mencakup pembagian takjil gratis, dapur umum lapangan, dan sembako bagi lansia duafa.',
                'distributed_amount' => 280000000,
                'beneficiaries' => '5.200 jiwa penerima bantuan',
                'location' => 'Jakarta Selatan, Sigi & Palu',
                'report_date' => '2026-06-25',
                'documentation_image' => 'assets/kegiatan-takjil-1.jpg',
                'status' => 'published',
            ],
        ];

        foreach ($reportsSeed as $rep) {
            $campaign = $programs->get($rep['program_slug']) ?? $programs->first();
            if (! $campaign) {
                continue;
            }

            DistributionReport::updateOrCreate(
                ['title' => $rep['title']],
                [
                    'campaign_id' => $campaign->id,
                    'summary' => $rep['summary'],
                    'distributed_amount' => $rep['distributed_amount'],
                    'beneficiaries' => $rep['beneficiaries'],
                    'location' => $rep['location'],
                    'report_date' => $rep['report_date'],
                    'documentation_image' => $rep['documentation_image'],
                    'status' => $rep['status'],
                ]
            );
        }

        // 6. Gallery records: real BMP photos + official @yayasanbaktimerahputih YouTube videos
        $galleriesSeed = [
            [
                'title' => 'Layanan Terapi Medis & Kesehatan Gratis',
                'category' => 'Kesehatan',
                'media_type' => 'photo',
                'youtube_url' => null,
                'image' => '/assets/program-kesehatan.png',
                'description' => 'Pelayanan terapi gratis bagi warga lanjut usia di RPTRA Taman Gajah, Cipete Selatan.',
            ],
            [
                'title' => 'Pendampingan Terapi Kesehatan Warga Cipete Selatan',
                'category' => 'Kesehatan',
                'media_type' => 'photo',
                'youtube_url' => null,
                'image' => '/assets/kegiatan-terapi-lansia-2.jpg',
                'description' => 'Tim relawan mendampingi warga lansia menggunakan alat terapi kesehatan ringan secara gratis.',
            ],
            [
                'title' => 'Berbagi Takjil Gratis di Jl. Raya Fatmawati',
                'category' => 'Sosial & Kemanusiaan',
                'media_type' => 'photo',
                'youtube_url' => null,
                'image' => '/assets/kegiatan-takjil-1.jpg',
                'description' => 'Pembina dan relawan Bakti Merah Putih membagikan paket takjil kepada pengendara dan warga sekitar.',
            ],
            [
                'title' => 'Distribusi Paket Berbuka bersama Relawan BMP',
                'category' => 'Sosial & Kemanusiaan',
                'media_type' => 'photo',
                'youtube_url' => null,
                'image' => '/assets/kegiatan-takjil-2.jpg',
                'description' => 'Persiapan ratusan paket berbuka puasa di depan sekretariat Gedung Al Barkat, Fatmawati.',
            ],
            [
                'title' => 'Dukungan Pendidikan & Guru Honorer',
                'category' => 'Pendidikan',
                'media_type' => 'photo',
                'youtube_url' => null,
                'image' => '/assets/program-pendidikan.png',
                'description' => 'Apresiasi dan dukungan sarana belajar untuk generasi muda dan komunitas pembinaan.',
            ],
            [
                'title' => 'Aksi Sosial & Relawan Kemanusiaan',
                'category' => 'Sosial & Kemanusiaan',
                'media_type' => 'photo',
                'youtube_url' => null,
                'image' => '/assets/program-sosial.jpeg',
                'description' => 'Kebersamaan pembina Yayasan Bakti Merah Putih bersama anak-anak penerima manfaat.',
            ],
            [
                'title' => 'Inilah Bakti Merah Putih Berikut Program-Programnya',
                'category' => 'Sosial & Kemanusiaan',
                'media_type' => 'video',
                'youtube_url' => 'https://www.youtube.com/watch?v=-WIMvjdgp5E',
                'image' => 'https://i.ytimg.com/vi/-WIMvjdgp5E/hqdefault.jpg',
                'description' => 'Video profil resmi gerakan dan program kemanusiaan Yayasan Bakti Merah Putih — Mengabdi dengan Hati, Berbagi dengan Nurani.',
            ],
            [
                'title' => 'Bakti Untuk Kesehatan — Mengabdi dengan Hati',
                'category' => 'Kesehatan',
                'media_type' => 'video',
                'youtube_url' => 'https://www.youtube.com/watch?v=P1oOZxtYCFY',
                'image' => 'https://i.ytimg.com/vi/P1oOZxtYCFY/hqdefault.jpg',
                'description' => 'Dokumentasi aksi nyata layanan kesehatan dan terapi gratis Bakti Merah Putih bagi masyarakat.',
            ],
            [
                'title' => 'Bakti Untuk Pendidikan & Guru Pelosok',
                'category' => 'Pendidikan',
                'media_type' => 'video',
                'youtube_url' => 'https://www.youtube.com/watch?v=cSuwNXlkn3Q',
                'image' => 'https://i.ytimg.com/vi/cSuwNXlkn3Q/hqdefault.jpg',
                'description' => 'Kunjungan dan apresiasi kepada para guru yang terus mengabdi mendidik generasi penerus bangsa.',
            ],
            [
                'title' => 'Program Air Bersih — Satu Langkah, Sejuta Manfaat',
                'category' => 'Lingkungan',
                'media_type' => 'video',
                'youtube_url' => 'https://www.youtube.com/watch?v=jedBVuzTriQ',
                'image' => 'https://i.ytimg.com/vi/jedBVuzTriQ/hqdefault.jpg',
                'description' => 'Penyediaan akses air bersih layak minum untuk warga yang membutuhkan melalui Program Air Bersih BMP.',
            ],
            [
                'title' => 'Bakti Untuk Pejuang Pena — Mereka Menulis, Kita Terinspirasi',
                'category' => 'Pendidikan',
                'media_type' => 'video',
                'youtube_url' => 'https://www.youtube.com/watch?v=5NQ7zlgtN6Y',
                'image' => 'https://i.ytimg.com/vi/5NQ7zlgtN6Y/hqdefault.jpg',
                'description' => 'Apresiasi Bakti Merah Putih atas dedikasi para jurnalis dan penulis yang menyampaikan informasi ke masyarakat.',
            ],
            [
                'title' => 'Semarak HUT RI bersama Al-Barkat & Bakti Merah Putih',
                'category' => 'Sosial & Kemanusiaan',
                'media_type' => 'video',
                'youtube_url' => 'https://www.youtube.com/shorts/CQDJNH0an4o',
                'image' => 'https://i.ytimg.com/vi/CQDJNH0an4o/hqdefault.jpg',
                'description' => 'Kebersamaan relawan dan warga dalam perayaan Hari Kemerdekaan bersama Bakti Merah Putih.',
            ],
        ];

        foreach ($galleriesSeed as $galleryData) {
            Gallery::updateOrCreate(
                ['title' => $galleryData['title']],
                [
                    'category' => $galleryData['category'],
                    'media_type' => $galleryData['media_type'],
                    'youtube_url' => $galleryData['youtube_url'],
                    'image' => $galleryData['image'],
                    'description' => $galleryData['description'],
                ]
            );
        }

        PublicHomeCache::flush();
    }
}
