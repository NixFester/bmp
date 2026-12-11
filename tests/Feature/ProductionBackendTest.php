<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\DistributionReport;
use App\Models\Donation;
use App\Models\Gallery;
use App\Models\LegalDocument;
use App\Models\ProgramDocumentation;
use App\Models\User;
use App\Services\PublicHomeCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionBackendTest extends TestCase
{
    use RefreshDatabase;

    private function createCampaign(array $overrides = []): Campaign
    {
        return Campaign::create(array_merge([
            'name' => 'Beasiswa Pelosok Nusantara',
            'location' => 'NTT',
            'nominal' => 100000000,
            'rfm_score' => 'A+',
            'status' => 'Aktif',
            'category' => 'Pendidikan',
            'image' => 'assets/program-pendidikan.png',
            'description' => 'Program pendidikan terverifikasi.',
            'label' => 'Program Utama',
            'slug' => 'beasiswa-'.uniqid(),
            'volunteer_target' => 10,
        ], $overrides));
    }

    public function test_public_home_loads_cached_data_and_invalidates_on_changes(): void
    {
        $campaign = $this->createCampaign();

        ProgramDocumentation::create([
            'campaign_id' => $campaign->id,
            'title' => 'Distribusi Buku',
            'image_path' => 'assets/program-pendidikan.png',
            'caption' => 'Penyaluran buku di NTT.',
            'activity_date' => now()->toDateString(),
            'location' => 'NTT',
            'status' => 'published',
            'sort_order' => 1,
        ]);

        LegalDocument::create([
            'title' => 'NPWP Resmi Yayasan',
            'document_type' => 'npwp',
            'description' => 'Terdaftar resmi.',
            'document_number' => '01.234.567.8-901.000',
            'status' => 'published',
            'sort_order' => 1,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Beasiswa Pelosok Nusantara');
        $response->assertSee('NPWP Resmi Yayasan');
        $this->assertTrue(Cache::has(PublicHomeCache::HOME_KEY));

        LegalDocument::create([
            'title' => 'Izin PUB Kemensos',
            'document_type' => 'pub',
            'description' => 'Izin pengumpulan uang dan barang.',
            'status' => 'published',
            'sort_order' => 2,
        ]);

        $this->assertFalse(Cache::has(PublicHomeCache::HOME_KEY));

        $updatedResponse = $this->get('/');
        $updatedResponse->assertStatus(200);
        $updatedResponse->assertSee('Izin PUB Kemensos');
    }

    public function test_guest_checkout_redirects_to_login_and_returns_to_intended_checkout(): void
    {
        $campaign = $this->createCampaign();
        $donor = User::factory()->create([
            'password' => Hash::make('secret123'),
        ]);

        $checkoutUri = '/pembayaran?campaign_id='.$campaign->id.'&category=Pendidikan&donation_type=paket&nominal=50000&package_label=Paket%20Peduli&payment=QRIS&title=Paket%20Peduli';

        $this->get($checkoutUri)->assertRedirect('/login');

        $loginResponse = $this->post('/login', [
            'email' => $donor->email,
            'password' => 'secret123',
        ]);

        $loginResponse->assertRedirect(url($checkoutUri));
    }

    public function test_authenticated_donor_processes_donation_and_downloads_pdf_receipt(): void
    {
        Storage::fake('local');

        $campaign = $this->createCampaign();
        $donor = User::factory()->create(['total_donation' => 0]);
        $otherUser = User::factory()->create();
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        $response = $this->actingAs($donor)->post('/pembayaran/process', [
            'campaign_id' => $campaign->id,
            'nominal' => 100000,
            'payment' => 'QRIS',
            'donation_type' => 'paket',
            'package_label' => 'Paket Pengadaan Sajadah',
        ]);

        $response->assertRedirect(route('history'));
        $response->assertSessionHas('success');

        $donation = Donation::firstOrFail();
        $this->assertSame($donor->id, $donation->user_id);
        $this->assertSame($donor->name, $donation->donor_name);
        $this->assertSame('paket', $donation->donation_type);
        $this->assertSame('Paket Pengadaan Sajadah', $donation->package_label);
        $this->assertSame('unsettled', $donation->settlement_status);
        $this->assertSame('Menunggu', $donation->status);
        $this->assertNotEmpty($donation->transaction_id);
        $this->assertNotEmpty($donation->receipt_number);
        $this->assertSame(0, $donor->fresh()->total_donation);

        // Donor confirms payment with proof upload
        $confirmResponse = $this->actingAs($donor)->post(route('donations.confirm-payment', $donation), [
            'payment_reference' => 'REF-QRIS-9988',
            'payment_proof' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ]);
        $confirmResponse->assertRedirect();
        $confirmResponse->assertSessionHas('success');

        $donation->refresh();
        $this->assertSame('REF-QRIS-9988', $donation->payment_reference);
        $this->assertNotNull($donation->payment_confirmed_at);
        $this->assertNotNull($donation->payment_proof_path);
        Storage::disk('local')->assertExists($donation->payment_proof_path);

        // Proof download authorization: owner and admin allowed, other donor blocked
        $this->actingAs($donor)->get(route('donations.proof', $donation))->assertStatus(200);
        $this->actingAs($admin)->get(route('donations.proof', $donation))->assertStatus(200);
        $this->actingAs($otherUser)->get(route('donations.proof', $donation))->assertStatus(403);

        // Admin settles payment
        $this->actingAs($admin)->patch(route('admin.transaksi.settlement', $donation), [
            'settlement_status' => 'settled',
        ])->assertRedirect();

        $donation->refresh();
        $this->assertSame('settled', $donation->settlement_status);
        $this->assertSame('Berhasil', $donation->status);
        $this->assertSame($admin->id, $donation->verified_by);
        $this->assertNotNull($donation->verified_at);
        $this->assertSame(100000, $donor->fresh()->total_donation);

        $receiptResponse = $this->actingAs($donor)->get(route('donations.receipt', $donation));
        $receiptResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $receiptResponse->headers->get('content-type'));

        $this->actingAs($otherUser)
            ->get(route('donations.receipt', $donation))
            ->assertStatus(403);
    }

    public function test_donor_can_update_profile_and_cannot_mass_assign_is_admin(): void
    {
        $donor = User::factory()->create([
            'name' => 'Donatur Lama',
            'total_donation' => 0,
            'verification_status' => 'pending',
        ]);

        $donor->fill(['is_admin' => true]);
        $this->assertFalse((bool) $donor->is_admin);

        $response = $this->actingAs($donor)->put(route('account.profile.update'), [
            'name' => 'Donatur Baru',
            'phone' => '+62 812 9999 0000',
            'preferred_payment_method' => 'VA_BCA',
            'notifications_enabled' => '1',
            'verification_status' => 'verified',
            'is_admin' => true,
        ]);

        $response->assertRedirect();
        $fresh = $donor->fresh();
        $this->assertSame('Donatur Baru', $fresh->name);
        $this->assertSame('+62 812 9999 0000', $fresh->phone);
        $this->assertSame('VA_BCA', $fresh->preferred_payment_method);
        $this->assertTrue($fresh->notifications_enabled);
        $this->assertSame('pending', $fresh->verification_status);
        $this->assertFalse($fresh->is_admin);
    }

    public function test_non_admin_is_blocked_from_admin_routes(): void
    {
        $campaign = $this->createCampaign();
        $donor = User::factory()->create();
        $donation = Donation::create([
            'transaction_id' => 'BMP-TEST-0001',
            'user_id' => $donor->id,
            'donor_name' => $donor->name,
            'campaign_id' => $campaign->id,
            'amount' => 50000,
            'payment_method' => 'QRIS',
            'donation_type' => 'umum',
            'status' => 'Menunggu',
            'settlement_status' => 'unsettled',
            'donated_at' => now(),
        ]);

        $this->actingAs($donor)->get('/admin')->assertRedirect('/dashboard');
        $this->actingAs($donor)->get(route('admin.reports.export'))->assertRedirect('/dashboard');
        $this->actingAs($donor)->get(route('admin.legalitas'))->assertRedirect('/dashboard');
        $this->actingAs($donor)->get(route('admin.dokumentasi'))->assertRedirect('/dashboard');
        $this->actingAs($donor)->get(route('admin.penyaluran'))->assertRedirect('/dashboard');
        $this->actingAs($donor)->patch(route('admin.transaksi.settlement', $donation))->assertRedirect('/dashboard');
    }

    public function test_admin_can_manage_transactions_legal_docs_documentation_reports_and_exports(): void
    {
        Storage::fake('public');

        $campaign = $this->createCampaign();
        $donor = User::factory()->create(['total_donation' => 0]);
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        // Record manual unsettled donation
        $this->actingAs($admin)->post(route('admin.transaksi.store'), [
            'campaign_id' => $campaign->id,
            'user_id' => $donor->id,
            'donor_name' => $donor->name,
            'amount' => 75000,
            'payment_method' => 'VA_BCA',
            'donation_type' => 'umum',
            'settlement_status' => 'unsettled',
        ])->assertRedirect();

        $donation = Donation::firstOrFail();
        $this->assertSame('unsettled', $donation->settlement_status);
        $this->assertSame(0, $donor->fresh()->total_donation);

        // Toggle settlement to settled
        $this->actingAs($admin)->patch(route('admin.transaksi.settlement', $donation), [
            'settlement_status' => 'settled',
        ])->assertRedirect();

        $this->assertSame('settled', $donation->fresh()->settlement_status);
        $this->assertSame('Berhasil', $donation->fresh()->status);
        $this->assertSame(75000, $donor->fresh()->total_donation);

        // Create Legal Document with upload
        $this->actingAs($admin)->post(route('admin.legalitas.store'), [
            'title' => 'Akta Pendirian Resmi',
            'document_type' => 'akta',
            'description' => 'Akta notaris resmi.',
            'document_number' => 'AHU-0012345',
            'status' => 'published',
            'file' => UploadedFile::fake()->create('akta.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $legal = LegalDocument::firstOrFail();
        $this->assertNotNull($legal->file_path);
        Storage::disk('public')->assertExists($legal->file_path);

        // Create Program Documentation with image upload
        $this->actingAs($admin)->post(route('admin.dokumentasi.store'), [
            'campaign_id' => $campaign->id,
            'title' => 'Dokumentasi Lapangan Baru',
            'caption' => 'Penyaluran paket pendidikan.',
            'activity_date' => now()->toDateString(),
            'location' => 'Kupang',
            'status' => 'published',
            'image' => UploadedFile::fake()->image('field.jpg'),
        ])->assertRedirect();

        $doc = ProgramDocumentation::firstOrFail();
        Storage::disk('public')->assertExists($doc->image_path);

        // Create Distribution Report
        $this->actingAs($admin)->post(route('admin.penyaluran.store'), [
            'campaign_id' => $campaign->id,
            'title' => 'Penyaluran Tahap 1',
            'summary' => 'Penyaluran dana pendidikan selesai.',
            'distributed_amount' => 5000000,
            'beneficiaries' => '50 siswa',
            'location' => 'Kupang',
            'report_date' => now()->toDateString(),
            'status' => 'published',
        ])->assertRedirect();

        $this->assertSame(1, DistributionReport::count());

        // Export PDF and CSV/Excel reports
        $pdfExport = $this->actingAs($admin)->get(route('admin.reports.export', [
            'format' => 'pdf',
            'period' => 'bulanan',
        ]));
        $pdfExport->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfExport->headers->get('content-type'));

        $csvExport = $this->actingAs($admin)->get(route('admin.reports.export', [
            'format' => 'excel',
            'period' => 'bulanan',
        ]));
        $csvExport->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvExport->headers->get('content-type'));
    }

    public function test_all_admin_views_share_unified_layout_and_show_zero_donation_donors(): void
    {
        $campaign = $this->createCampaign();
        $zeroDonationDonor = User::factory()->create([
            'name' => 'Donatur Tanpa Transaksi',
            'verification_status' => 'verified',
        ]);
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        $adminRoutes = [
            route('admin'),
            route('admin.kegiatan'),
            route('admin.kegiatan.show', $campaign->id),
            route('admin.donatur'),
            route('admin.transaksi'),
            route('admin.laporan'),
            route('admin.penyaluran'),
            route('admin.dokumentasi'),
            route('admin.legalitas'),
            route('admin.galeri'),
            route('admin.artikel'),
        ];

        foreach ($adminRoutes as $url) {
            $response = $this->actingAs($admin)->get($url);
            $response->assertStatus(200);
            $response->assertSee('Navigasi Admin');
            $response->assertSee('Control Center');
            $response->assertDontSee('ui-avatars.com');
        }

        $this->actingAs($admin)
            ->get(route('admin.donatur'))
            ->assertStatus(200)
            ->assertSee('Donatur Tanpa Transaksi');
    }

    public function test_donor_portal_views_render_make_assets_and_unified_shell_without_htmx_or_fake_wallet(): void
    {
        $campaign = $this->createCampaign([
            'image' => 'assets/program-kesehatan.png',
        ]);
        $donor = User::factory()->create([
            'verification_status' => 'verified',
        ]);

        $donorRoutes = [
            route('dashboard'),
            route('explore'),
            route('history'),
            route('account'),
            route('user.relawan'),
            route('relawan.daftar'),
            route('pembayaran', [
                'campaign_id' => $campaign->id,
                'nominal' => 50000,
                'payment' => 'QRIS',
                'category' => 'Kesehatan',
                'title' => $campaign->name,
            ]),
        ];

        foreach ($donorRoutes as $url) {
            $response = $this->actingAs($donor)->get($url);
            $response->assertStatus(200);
            $response->assertSee('Portal Donatur');
            $response->assertDontSee('hx-swap="outerHTML"', false);
        }

        $dashboard = $this->actingAs($donor)->get(route('dashboard'));
        $dashboard->assertSee('assets/program-kesehatan.png');
        $dashboard->assertDontSee('/storage/assets/');

        $explore = $this->actingAs($donor)->get(route('explore'));
        $explore->assertSee('assets/program-kesehatan.png');
        $explore->assertDontSee('/storage/assets/');

        $pembayaran = $this->actingAs($donor)->get(route('pembayaran', [
            'campaign_id' => $campaign->id,
            'nominal' => 50000,
            'payment' => 'QRIS',
        ]));
        $pembayaran->assertDontSee('Saldo Kebaikan');
        $pembayaran->assertDontSee('0812****990');
    }

    public function test_donor_can_upload_avatar_and_submit_verification_for_admin_approval(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $otherUser = User::factory()->create();
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        // Self-registered user starts pending
        $this->post('/register', [
            'name' => 'Donatur Baru Daftar',
            'email' => 'donatur.baru@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $donor = User::where('email', 'donatur.baru@example.com')->firstOrFail();
        $this->assertSame('pending', $donor->verification_status);

        // Upload profile picture
        $this->actingAs($donor)->put(route('account.profile.update'), [
            'name' => 'Donatur Baru Daftar',
            'phone' => '+62 812 0000 1111',
            'preferred_payment_method' => 'QRIS',
            'notifications_enabled' => '1',
            'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ])->assertRedirect();

        $donor->refresh();
        $this->assertNotNull($donor->avatar_path);
        $this->assertStringContainsString('/media/', (string) $donor->avatarUrl());
        Storage::disk('public')->assertExists($donor->avatar_path);
        $oldAvatarPath = $donor->avatar_path;

        // Remove profile picture
        $this->actingAs($donor)->put(route('account.profile.update'), [
            'name' => 'Donatur Baru Daftar',
            'phone' => '+62 812 0000 1111',
            'preferred_payment_method' => 'QRIS',
            'remove_avatar' => '1',
        ])->assertRedirect();

        $donor->refresh();
        $this->assertNull($donor->avatar_path);
        $this->assertNull($donor->avatarUrl());
        Storage::disk('public')->assertMissing($oldAvatarPath);

        // Submit verification document
        $this->actingAs($donor)->post(route('account.verification.request'), [
            'phone' => '+62 812 3333 4444',
            'verification_document' => UploadedFile::fake()->create('ktp.pdf', 150, 'application/pdf'),
            'verification_note' => 'KTP Asli',
        ])->assertRedirect();

        $donor->refresh();
        $this->assertSame('pending', $donor->verification_status);
        $this->assertSame('+62 812 3333 4444', $donor->phone);
        $this->assertNotNull($donor->verification_document_path);
        $this->assertNotNull($donor->verification_requested_at);
        Storage::disk('local')->assertExists($donor->verification_document_path);

        // Private verification document access checks
        $this->actingAs($donor)->get(route('users.verification-document', $donor))->assertStatus(200);
        $this->actingAs($admin)->get(route('users.verification-document', $donor))->assertStatus(200);
        $this->actingAs($otherUser)->get(route('users.verification-document', $donor))->assertStatus(403);

        // Admin verifies the donor without wiping phone/notes
        $this->actingAs($admin)->put(route('admin.donatur.update', $donor), [
            'verification_status' => 'verified',
        ])->assertRedirect();

        $donor->refresh();
        $this->assertSame('verified', $donor->verification_status);
        $this->assertSame('+62 812 3333 4444', $donor->phone);
        $this->assertNotNull($donor->verified_at);
        $this->assertNotNull($donor->email_verified_at);
    }

    public function test_public_pages_show_structure_legality_youtube_gallery_collaboration_and_red_theme(): void
    {
        LegalDocument::create([
            'title' => 'Akta Pendirian & SK Kemenkumham',
            'document_type' => 'akta',
            'description' => 'Badan hukum yayasan non-pemerintah.',
            'status' => 'published',
            'sort_order' => 1,
        ]);

        Gallery::create([
            'title' => 'Berbagi Takjil Gratis di Jl. Raya Fatmawati',
            'category' => 'Sosial & Kemanusiaan',
            'media_type' => 'photo',
            'image' => '/assets/kegiatan-takjil-1.jpg',
            'description' => 'Pembagian takjil gratis bersama relawan BMP.',
        ]);

        Gallery::create([
            'title' => 'Inilah Bakti Merah Putih Berikut Program-Programnya',
            'category' => 'Sosial & Kemanusiaan',
            'media_type' => 'video',
            'youtube_url' => 'https://www.youtube.com/watch?v=-WIMvjdgp5E',
            'image' => 'https://i.ytimg.com/vi/-WIMvjdgp5E/hqdefault.jpg',
            'description' => 'Video profil resmi Yayasan Bakti Merah Putih.',
        ]);

        PublicHomeCache::flush();

        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Struktur Yayasan');
        $home->assertSee('Atta Ul Karim');
        $home->assertSee('Rifai Akif');
        $home->assertSee('Non-Pemerintah');
        $home->assertSee('Akta Pendirian');
        $home->assertSee('Legalitas &amp; Transparansi', false);
        $home->assertSee('-WIMvjdgp5E');
        $home->assertSee('adminbaktimerahputih@gmail.com');
        $home->assertSee('0856-104-2026');
        $home->assertSee('Persyaratan Kolaborasi');
        $home->assertDontSee('#F0B64B');
        $home->assertDontSee('#FFF5DE');
        $home->assertDontSee('#E4B759');

        $galeri = $this->get(route('galeri'));
        $galeri->assertStatus(200);
        $galeri->assertSee('https://www.youtube-nocookie.com/embed/-WIMvjdgp5E?rel=0', false);
        $galeri->assertSee('/assets/kegiatan-takjil-1.jpg', false);

        $kontak = $this->get(route('kontak'));
        $kontak->assertStatus(200);
        $kontak->assertSee('Kolaborasi Hubungi Kemana?');
        $kontak->assertSee('Persyaratan Kolaborasi');
        $kontak->assertDontSee('+62 811 1234 5678');

        $tentang = $this->get(route('tentang-kami'));
        $tentang->assertStatus(200);
        $tentang->assertSee('Struktur Yayasan Bakti Merah Putih');
        $tentang->assertSee('Non-Pemerintah');
    }

    public function test_admin_can_store_youtube_video_gallery_item_without_image_upload(): void
    {
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        Cache::put(PublicHomeCache::HOME_KEY, ['cached' => true], 600);

        $response = $this->actingAs($admin)->post(route('admin.galeri.store'), [
            'media_type' => 'video',
            'title' => 'Program Air Bersih BMP',
            'category' => 'Lingkungan',
            'youtube_url' => 'https://www.youtube.com/watch?v=jedBVuzTriQ',
            'description' => 'Dokumentasi penyediaan air bersih layak minum.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $gallery = Gallery::where('title', 'Program Air Bersih BMP')->firstOrFail();
        $this->assertTrue($gallery->isVideo());
        $this->assertSame('jedBVuzTriQ', $gallery->youtubeId());
        $this->assertSame('https://i.ytimg.com/vi/jedBVuzTriQ/hqdefault.jpg', $gallery->thumbnailUrl());
        $this->assertFalse(Cache::has(PublicHomeCache::HOME_KEY));
    }
}
