<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $totalDonation = (int) $user->donations()->settled()->sum('amount');
        $totalTransactions = $user->donations()->count();
        $supportedPrograms = $user->donations()->settled()->distinct('campaign_id')->count('campaign_id');

        return view('account', compact('user', 'totalDonation', 'totalTransactions', 'supportedPrograms'));
    }

    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'preferred_payment_method' => $validated['preferred_payment_method'],
            'notifications_enabled' => $request->boolean('notifications_enabled'),
        ]);

        return back()->with('success', 'Profil dan preferensi berhasil diperbarui.');
    }
}
