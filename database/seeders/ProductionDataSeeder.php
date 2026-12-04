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

        // 3. Legal Documents matching .make LegalDocuments collection
        $legalDocsSeed = [
            [
                'document_type' => 'npwp',
                'title' => 'NPWP Yayasan',
                'description' => 'Dokumen identitas perpajakan yayasan sebagai bagian dari tata kelola organisasi. Nomor resmi tidak ditampilkan sebelum berkas publik dikonfirmasi.',
                'document_number' => null,
                'status' => 'published',
                'sort_order' => 1,
            ],
            [
                'document_type' => 'nib',
                'title' => 'Nomor Induk Berusaha (NIB)',
                'description' => 'Dokumen administrasi kelembagaan untuk mendukung akuntabilitas operasional. Nomor resmi tidak ditampilkan sebelum berkas publik dikonfirmasi.',
                'document_number' => null,
                'status' => 'published',
                'sort_order' => 2,
            ],
            [
                'document_type' => 'pub',
                'title' => 'Izin PUB Dinas Sosial',
                'description' => 'Informasi perizinan pengumpulan uang atau barang melalui instansi sosial terkait. Berkas dapat ditambahkan oleh pengelola setelah siap dipublikasikan.',
                'document_number' => null,
                'status' => 'published',
                'sort_order' => 3,
            ],
        ];

        foreach ($legalDocsSeed as $docData) {
            LegalDocument::updateOrCreate(
                ['document_type' => $docData['document_type']],
                $docData
            );
        }

        // 4. Program Documentations matching .make ProgramDocumentation collection
        $docsSeed = [
            [
                'title' => 'Dokumentasi layanan terapi gratis',
                'program_slug' => 'terapi-medis-gratis',
                'image_path' => 'assets/program-kesehatan.png',
                'caption' => 'Dokumentasi lapangan layanan kesehatan dan terapi gratis bagi penerima manfaat.',
                'activity_date' => '2026-06-18',
                'location' => 'Indonesia',
                'status' => 'published',
                'sort_order' => 1,
            ],
            [
                'title' => 'Dokumentasi dukungan pendidikan',
                'program_slug' => 'dukungan-guru-honor',
                'image_path' => 'assets/program-pendidikan.png',
                'caption' => 'Dokumentasi penyaluran dukungan pendidikan untuk kegiatan belajar dan tenaga pengajar.',
                'activity_date' => '2026-06-12',
                'location' => 'Indonesia',
                'status' => 'published',
                'sort_order' => 2,
            ],
            [
                'title' => 'Dokumentasi berbagi dan bantuan kemanusiaan',
                'program_slug' => 'tanggap-sosial-kemanusiaan',
                'image_path' => 'assets/program-sosial.jpeg',
                'caption' => 'Dokumentasi kegiatan berbagi makanan dan bantuan sosial untuk masyarakat yang membutuhkan.',
                'activity_date' => '2026-06-05',
                'location' => 'Indonesia',
                'status' => 'published',
                'sort_order' => 3,
            ],
            [
                'title' => 'Dokumentasi persiapan program air bersih',
                'program_slug' => 'sumur-bor-air-bersih',
                'image_path' => 'assets/program-kesehatan.png',
                'caption' => 'Dokumentasi tim lapangan dalam persiapan layanan dasar bagi masyarakat penerima manfaat.',
                'activity_date' => '2026-05-28',
                'location' => 'Indonesia',
                'status' => 'published',
                'sort_order' => 4,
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

        // 5. Distribution Reports matching .make DistributionReports collection
        $reportsSeed = [
            [
                'title' => 'Penyaluran Layanan Terapi Medis Gratis Juli 2026',
                'program_slug' => 'terapi-medis-gratis',
                'summary' => 'Tim medis menyelenggarakan 12 sesi terapi listrik dan laser medis secara cuma-cuma untuk penderita pasca-stroke dan kelumpuhan.',
                'distributed_amount' => 185400000,
                'beneficiaries' => '340 pasien terapi dan 28 balita',
                'location' => 'Kebumen dan Purworejo, Jawa Tengah',
                'report_date' => '2026-07-18',
                'documentation_image' => 'assets/program-kesehatan.png',
                'status' => 'published',
            ],
            [
                'title' => 'Apresiasi Guru Honorer dan Paket Belajar NTT',
                'program_slug' => 'dukungan-guru-honor',
                'summary' => 'Penyaluran dukungan operasional dan insentif kesejahteraan bagi guru honorer di wilayah 3T disertai paket belajar baru.',
                'distributed_amount' => 135000000,
                'beneficiaries' => '45 guru honorer dan 310 siswa',
                'location' => 'Timor Tengah Selatan, Nusa Tenggara Timur',
                'report_date' => '2026-07-10',
                'documentation_image' => 'assets/program-pendidikan.png',
                'status' => 'published',
            ],
            [
                'title' => 'Dapur Umum Bencana dan Santunan Lansia-Duafa',
                'program_slug' => 'tanggap-sosial-kemanusiaan',
                'summary' => 'Aksi kemanusiaan terpadu mencakup distribusi makanan bergizi, dapur umum lapangan, dan sembako bagi lansia duafa.',
                'distributed_amount' => 280000000,
                'beneficiaries' => '5.200 jiwa penerima bantuan',
                'location' => 'Sigi, Palu, dan Jakarta Utara',
                'report_date' => '2026-06-25',
                'documentation_image' => 'assets/program-sosial.jpeg',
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

        // 6. Gallery records synced to .make assets
        $galleriesSeed = [
            [
                'title' => 'Layanan Terapi Medis & Kesehatan Gratis',
                'category' => 'Kesehatan',
                'image' => '/assets/program-kesehatan.png',
            ],
            [
                'title' => 'Dukungan Pendidikan & Guru Honorer',
                'category' => 'Pendidikan',
                'image' => '/assets/program-pendidikan.png',
            ],
            [
                'title' => 'Aksi Sosial & Relawan Kemanusiaan',
                'category' => 'Sosial & Kemanusiaan',
                'image' => '/assets/program-sosial.jpeg',
            ],
        ];

        foreach ($galleriesSeed as $galleryData) {
            Gallery::updateOrCreate(
                ['title' => $galleryData['title']],
                [
                    'category' => $galleryData['category'],
                    'image' => $galleryData['image'],
                ]
            );
        }

        PublicHomeCache::flush();
    }
}
