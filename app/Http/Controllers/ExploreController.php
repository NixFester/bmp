<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Volunteer;
use Illuminate\View\View;

class ExploreController extends Controller
{
    public function index(): View
    {
        $campaigns = Campaign::withSum(['donations' => function ($query): void {
            $query->settled();
        }], 'amount')
            ->withCount('volunteers')
            ->whereIn('status', ['Aktif', 'Berjalan'])
            ->orderByRaw("CASE category WHEN 'Kesehatan' THEN 1 WHEN 'Pendidikan' THEN 2 WHEN 'Sosial & Kemanusiaan' THEN 3 WHEN 'Lingkungan' THEN 4 ELSE 5 END")
            ->paginate(12);

        $registeredCampaignIds = [];
        if (auth()->check()) {
            $registeredCampaignIds = Volunteer::where('email', auth()->user()->email)
                ->pluck('campaign_id')
                ->toArray();
        }

        return view('explore', compact('campaigns', 'registeredCampaignIds'));
    }
}
