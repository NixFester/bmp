<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\DistributionReport;
use App\Models\Donation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $totalDonasi = (int) Donation::where('user_id', $user->id)
            ->settled()
            ->sum('amount');

        $donasiCount = Donation::where('user_id', $user->id)
            ->settled()
            ->count();

        $supportedProgramsCount = Donation::where('user_id', $user->id)
            ->settled()
            ->distinct('campaign_id')
            ->count('campaign_id');

        $programAktifCount = Campaign::where('status', 'Aktif')->count();

        $programTerbaru = Campaign::withSum(['donations' => function ($q): void {
            $q->settled();
        }], 'amount')
            ->whereIn('status', ['Aktif', 'Berjalan'])
            ->orderByRaw("CASE category WHEN 'Kesehatan' THEN 1 WHEN 'Pendidikan' THEN 2 WHEN 'Sosial & Kemanusiaan' THEN 3 WHEN 'Lingkungan' THEN 4 ELSE 5 END")
            ->latest()
            ->take(12)
            ->get();

        $donasiTerakhir = Donation::with('campaign')
            ->where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        $latestReport = DistributionReport::published()
            ->with('campaign')
            ->orderByDesc('report_date')
            ->first();

        return view('dashboard', compact(
            'totalDonasi',
            'donasiCount',
            'supportedProgramsCount',
            'programAktifCount',
            'programTerbaru',
            'donasiTerakhir',
            'latestReport'
        ));
    }
}
