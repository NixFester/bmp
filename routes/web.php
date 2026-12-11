<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NewsletterSubscriberController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\VolunteerController;
use App\Models\Campaign;
use App\Models\Gallery;
use App\Models\Volunteer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register.page');
});

Route::get('/admin-login', function () {
    return view('auth.admin-login');
})->name('admin.login');

Route::post('/newsletter/subscribe', [NewsletterSubscriberController::class, 'subscribe'])
    ->middleware('throttle:public-forms')
    ->name('newsletter.subscribe');

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:register')
    ->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/explore', [ExploreController::class, 'index'])->name('explore');

    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::post('/account/verification', [AccountController::class, 'requestVerification'])
        ->middleware('throttle:public-forms')
        ->name('account.verification.request');
    Route::get('/users/{user}/verification-document', [AccountController::class, 'verificationDocument'])
        ->name('users.verification-document');

    Route::get('/history', [HistoryController::class, 'index'])->name('history');
    Route::post('/history/{donation}/confirm-payment', [DonationController::class, 'confirmPayment'])
        ->middleware('throttle:donations')
        ->name('donations.confirm-payment');
    Route::get('/donations/{donation}/proof', [DonationController::class, 'proof'])
        ->name('donations.proof');
    Route::get('/history/{donation}/receipt', [DonationController::class, 'receipt'])->name('donations.receipt');

    Route::get('/sertifikat/download', function () {
        $pdf = Pdf::loadView('sertifikat');

        return $pdf->download('Sertifikat_Kebaikan_'.auth()->user()->name.'.pdf');
    })->name('sertifikat.download');

    Route::get('/user/relawan', function () {
        $volunteers = Volunteer::where('email', auth()->user()->email)->with('campaign')->orderBy('created_at', 'desc')->paginate(10);

        return view('user_relawan', compact('volunteers'));
    })->name('user.relawan');

    Route::post('/user/relawan/{id}/konfirmasi', [VolunteerController::class, 'konfirmasi'])->name('user.relawan.konfirmasi');
    Route::get('/pembayaran', [DonationController::class, 'checkout'])->name('pembayaran');
    Route::post('/pembayaran/process', [DonationController::class, 'process'])
        ->middleware('throttle:donations')
        ->name('pembayaran.process');
});

Route::get('/donate', function () {
    return view('donate');
})->name('donate');

Route::get('/reward', function () {
    return view('reward');
})->name('reward');

Route::get('/dampak', function () {
    return view('dampak');
})->name('dampak');

Route::get('/darurat', function () {
    $campaigns = Campaign::with('donations')
        ->where('label', 'like', '%Darurat%')
        ->orWhere('category', 'Kebencanaan')
        ->orWhere('category', 'Sosial & Kemanusiaan')
        ->paginate(9);

    return view('darurat', compact('campaigns'));
})->name('darurat');

Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang-kami');

Route::get('/program', function () {
    return view('program');
})->name('program');

Route::get('/program/bakti-guru', function () {
    return view('program.bakti-guru');
})->name('program.bakti-guru');

Route::get('/program/bakti-pendidikan', function () {
    return view('program.bakti-pendidikan');
})->name('program.bakti-pendidikan');

Route::get('/program/bakti-lingkungan', function () {
    return view('program.bakti-lingkungan');
})->name('program.bakti-lingkungan');

Route::get('/program/bakti-kesehatan', function () {
    return view('program.bakti-kesehatan');
})->name('program.bakti-kesehatan');

Route::get('/program/bakti-pangan-gizi', function () {
    return view('program.bakti-pangan-gizi');
})->name('program.bakti-pangan-gizi');

Route::get('/program/bakti-bencana', function () {
    return view('program.bakti-bencana');
})->name('program.bakti-bencana');

Route::get('/donasi', function () {
    $campaigns = Campaign::with('donations')->where('status', 'Aktif')->latest()->take(3)->get();

    return view('donasi', compact('campaigns'));
})->name('donasi');

Route::get('/laporan', [ReportController::class, 'index'])->name('laporan');

Route::get('/laporan/download/{year}', [ReportController::class, 'download'])->name('laporan.download');

Route::get('/artikel', [ArticleController::class, 'index'])->name('artikel');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('artikel.show');

// Berita statis
Route::get('/berita/beasiswa-ntt', function () {
    return view('berita.beasiswa-ntt');
})->name('berita.beasiswa-ntt');

Route::get('/berita/gerakan-pohon', function () {
    return view('berita.gerakan-pohon');
})->name('berita.gerakan-pohon');

Route::get('/berita/relawan-banjir', function () {
    return view('berita.relawan-banjir');
})->name('berita.relawan-banjir');

Route::get('/galeri', function () {
    $galleries = Gallery::orderByDesc('created_at')->orderByDesc('id')->paginate(12);

    return view('galeri', compact('galleries'));
})->name('galeri');

Route::get('/relawan', function () {
    $campaigns = Campaign::where('volunteer_target', '>', 0)->with('volunteers')->orderBy('created_at', 'desc')->take(4)->get();

    return view('relawan', compact('campaigns'));
})->name('relawan');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

Route::post('/kontak/send', [ContactController::class, 'sendMessage'])
    ->middleware('throttle:public-forms')
    ->name('kontak.send');

Route::get('/privasi', function () {
    return view('privasi');
})->name('privasi');

// Relawan Pages
Route::middleware('auth')->group(function () {
    Route::get('/relawan/daftar', function () {
        $campaigns = Campaign::where('volunteer_target', '>', 0)->get();

        return view('relawan_pages.daftar', compact('campaigns'));
    })->name('relawan.daftar');
    Route::post('/relawan/daftar', [VolunteerController::class, 'store']);
});
Route::get('/relawan/video', function () {
    return view('relawan_pages.video');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');
    Route::get('/admin/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('/admin/kegiatan', [AdminController::class, 'kegiatan'])->name('admin.kegiatan');
    Route::get('/admin/kegiatan/{id}', [AdminController::class, 'showKegiatan'])->name('admin.kegiatan.show');
    Route::post('/admin/kegiatan', [AdminController::class, 'storeKegiatan'])->name('admin.kegiatan.store');
    Route::put('/admin/kegiatan/{id}', [AdminController::class, 'updateKegiatan'])->name('admin.kegiatan.update');
    Route::delete('/admin/kegiatan/{id}', [AdminController::class, 'destroyKegiatan'])->name('admin.kegiatan.destroy');
    Route::get('/admin/donatur', [AdminController::class, 'donatur'])->name('admin.donatur');
    Route::post('/admin/donatur', [AdminController::class, 'storeDonatur'])->name('admin.donatur.store');
    Route::put('/admin/donatur/{user}', [AdminController::class, 'updateDonatur'])->name('admin.donatur.update');

    Route::get('/admin/transaksi', [AdminController::class, 'transaksi'])->name('admin.transaksi');
    Route::post('/admin/transaksi', [AdminController::class, 'storeTransaksi'])->name('admin.transaksi.store');
    Route::patch('/admin/transaksi/{donation}/settlement', [AdminController::class, 'updateTransaksiSettlement'])->name('admin.transaksi.settlement');

    Route::get('/admin/reports/export', [AdminController::class, 'exportFinancialReport'])->name('admin.reports.export');

    // Legalitas & Transparansi Admin Routes
    Route::get('/admin/legalitas', [AdminController::class, 'legalitas'])->name('admin.legalitas');
    Route::post('/admin/legalitas', [AdminController::class, 'storeLegalitas'])->name('admin.legalitas.store');
    Route::put('/admin/legalitas/{legalDocument}', [AdminController::class, 'updateLegalitas'])->name('admin.legalitas.update');
    Route::delete('/admin/legalitas/{legalDocument}', [AdminController::class, 'destroyLegalitas'])->name('admin.legalitas.destroy');

    // Dokumentasi Lapangan Admin Routes
    Route::get('/admin/dokumentasi', [AdminController::class, 'dokumentasi'])->name('admin.dokumentasi');
    Route::post('/admin/dokumentasi', [AdminController::class, 'storeDokumentasi'])->name('admin.dokumentasi.store');
    Route::delete('/admin/dokumentasi/{documentation}', [AdminController::class, 'destroyDokumentasi'])->name('admin.dokumentasi.destroy');

    // Laporan Penyaluran Admin Routes
    Route::get('/admin/penyaluran', [AdminController::class, 'penyaluran'])->name('admin.penyaluran');
    Route::post('/admin/penyaluran', [AdminController::class, 'storePenyaluran'])->name('admin.penyaluran.store');
    Route::delete('/admin/penyaluran/{report}', [AdminController::class, 'destroyPenyaluran'])->name('admin.penyaluran.destroy');

    // Relawan Admin Routes

    Route::put('/admin/relawan/{id}', [AdminController::class, 'updateRelawan'])->name('admin.relawan.update');
    Route::delete('/admin/relawan/{id}', [AdminController::class, 'destroyRelawan'])->name('admin.relawan.destroy');

    // Galeri Admin Routes
    Route::get('/admin/galeri', [AdminController::class, 'galeri'])->name('admin.galeri');
    Route::post('/admin/galeri', [AdminController::class, 'storeGaleri'])->name('admin.galeri.store');
    Route::put('/admin/galeri/{id}', [AdminController::class, 'updateGaleri'])->name('admin.galeri.update');
    Route::delete('/admin/galeri/{id}', [AdminController::class, 'destroyGaleri'])->name('admin.galeri.destroy');

    // Artikel Admin Routes
    Route::get('/admin/artikel', [AdminController::class, 'artikel'])->name('admin.artikel');
    Route::post('/admin/artikel', [AdminController::class, 'storeArtikel'])->name('admin.artikel.store');
    Route::put('/admin/artikel/{id}', [AdminController::class, 'updateArtikel'])->name('admin.artikel.update');
    Route::delete('/admin/artikel/{id}', [AdminController::class, 'destroyArtikel'])->name('admin.artikel.destroy');
});
