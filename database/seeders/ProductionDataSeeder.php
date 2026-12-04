<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\DistributionReport;
use App\Models\LegalDocument;
use App\Models\ProgramDocumentation;
use Illuminate\Database\Seeder;

class ProductionDataSeeder extends Seeder
{
    /**
     * Run the production baseline seeders idempotently.
     */
    public function run(): void
    {
        if (LegalDocument::count() === 0) {
            LegalDocument::create([
                'title' => 'Akta & Pengesahan Kemenkumham',
                'document_type' => 'akta',
                'description' => 'Legalitas pendirian Yayasan Bakti Merah Putih yang terdaftar resmi sesuai peraturan perundang-undangan.',
                'document_number' => null,
                'status' => 'published',
                'sort_order' => 1,
            ]);

            LegalDocument::create([
                'title' => 'NPWP & NIB Yayasan',
                'document_type' => 'npwp',
                'description' => 'Identitas perpajakan dan perizinan berusaha lembaga sosial non-profit untuk akuntabilitas penuh.',
                'document_number' => null,
                'status' => 'published',
                'sort_order' => 2,
            ]);

            LegalDocument::create([
                'title' => 'Laporan Transparansi & PUB',
                'document_type' => 'pub',
                'description' => 'Rekap penyaluran dana dan dokumentasi berkala yang dapat ditinjau oleh seluruh donatur.',
                'document_number' => null,
                'status' => 'published',
                'sort_order' => 3,
            ]);
        }

        $campaigns = Campaign::orderBy('id')->get();
        if ($campaigns->isNotEmpty() && DistributionReport::count() === 0) {
            $primary = $campaigns->first();
            DistributionReport::create([
                'campaign_id' => $primary->id,
                'title' => 'Laporan Penyaluran Terbaru Telah Terbit',
                'summary' => 'Terapi medis gratis dan penyaluran bantuan sosial telah menjangkau ratusan penerima manfaat baru. Klik untuk meninjau pencatatan keuangan & laporan lengkap.',
                'distributed_amount' => 45000000,
                'beneficiaries' => '145 penerima manfaat',
                'location' => $primary->location ?: 'Jawa Tengah',
                'report_date' => now()->toDateString(),
                'status' => 'published',
            ]);
        }

        if ($campaigns->isNotEmpty() && ProgramDocumentation::count() === 0) {
            foreach ($campaigns->take(4) as $index => $campaign) {
                $imagePath = $campaign->image ?: 'assets/program-sosial.jpeg';
                ProgramDocumentation::create([
                    'campaign_id' => $campaign->id,
                    'title' => 'Dokumentasi Lapangan — '.$campaign->name,
                    'image_path' => $imagePath,
                    'caption' => 'Penyaluran langsung bersama tim lapangan dan relawan Bakti Merah Putih di '.($campaign->location ?: 'Indonesia').'.',
                    'activity_date' => now()->subDays($index + 1)->toDateString(),
                    'location' => $campaign->location ?: 'Indonesia',
                    'status' => 'published',
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
