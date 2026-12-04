<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestVerificationRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

        $avatarPath = $user->avatar_path;

        if ($request->boolean('remove_avatar')) {
            if ($avatarPath && ! Str::startsWith($avatarPath, ['http://', 'https://', 'assets/', 'images/'])) {
                Storage::disk('public')->delete($avatarPath);
            }
            $avatarPath = null;
        }

        if ($request->hasFile('avatar')) {
            if ($avatarPath && ! Str::startsWith($avatarPath, ['http://', 'https://', 'assets/', 'images/'])) {
                Storage::disk('public')->delete($avatarPath);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'preferred_payment_method' => $validated['preferred_payment_method'],
            'notifications_enabled' => $request->boolean('notifications_enabled'),
            'avatar_path' => $avatarPath,
        ]);

        return back()->with('success', 'Profil dan preferensi berhasil diperbarui.');
    }

    public function requestVerification(RequestVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isVerified()) {
            return back()->with('success', 'Akun Anda sudah terverifikasi.');
        }

        $validated = $request->validated();

        if ($user->verification_document_path) {
            Storage::disk('local')->delete($user->verification_document_path);
        }

        $documentPath = $request->file('verification_document')->store('verifications', 'local');

        $user->update([
            'phone' => $validated['phone'],
            'verification_document_path' => $documentPath,
            'verification_note' => $validated['verification_note'] ?? null,
            'verification_status' => 'pending',
            'verification_requested_at' => now(),
            'verified_at' => null,
        ]);

        return back()->with('success', 'Permintaan verifikasi akun telah dikirim dan sedang ditinjau oleh admin.');
    }

    public function verificationDocument(User $user): StreamedResponse
    {
        $authUser = auth()->user();
        abort_unless($authUser && ($authUser->id === $user->id || $authUser->is_admin), 403);

        if (empty($user->verification_document_path) || ! Storage::disk('local')->exists($user->verification_document_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($user->verification_document_path);
    }
}
