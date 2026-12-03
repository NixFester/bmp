<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\Campaign;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $totalDonasi = Donation::where('user_id', $user->id)
            ->where('status', 'Berhasil')
            ->sum('amount');
            
        $donasiCount = Donation::where('user_id', $user->id)
            ->where('status', 'Berhasil')
            ->count();

        $supportedProgramsCount = Donation::where('user_id', $user->id)
            ->where('status', 'Berhasil')
            ->distinct('campaign_id')
            ->count('campaign_id');

        $programAktifCount = Campaign::where('status', 'Aktif')->count();

        $programTerbaru = Campaign::withSum(['donations' => function ($q) {
            $q->where('status', 'Berhasil');
        }], 'amount')->whereIn('status', ['Aktif', 'Berjalan'])->latest()->take(12)->get();

        $donasiTerakhir = Donation::with('campaign')
            ->where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'totalDonasi',
            'donasiCount',
            'supportedProgramsCount',
            'programAktifCount',
            'programTerbaru',
            'donasiTerakhir'
        ));
    }
}
