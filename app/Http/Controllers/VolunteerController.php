<?php

namespace App\Http\Controllers;

use App\Mail\VolunteerConfirmationMail;
use App\Models\Volunteer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VolunteerController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'campaign_id' => 'nullable|exists:campaigns,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'role' => 'required|string|max:100',
            'motivation' => 'required|string|max:2000',
        ]);

        Volunteer::create($validated);

        return redirect()->route('user.relawan')->with('success', 'Pendaftaran relawan berhasil! Tim kami akan segera menghubungi Anda.');
    }

    public function konfirmasi(Request $request, $id): RedirectResponse|string
    {
        $volunteer = Volunteer::findOrFail($id);

        if (auth()->check() && $volunteer->email === auth()->user()->email) {
            $volunteer->status = 'Hadir';
            $volunteer->save();

            try {
                Mail::to($volunteer->email)->send(new VolunteerConfirmationMail($volunteer));
            } catch (\Throwable $e) {
                Log::warning('Failed to send volunteer confirmation email', [
                    'volunteer_id' => $volunteer->id,
                    'error' => $e->getMessage(),
                ]);
            }

            if ($request->header('HX-Request')) {
                return '<button type="button" disabled class="inline-flex cursor-default items-center justify-center rounded-xl border border-[#16A34A]/20 bg-[#16A34A]/10 px-4 py-2 text-xs font-bold text-[#16813d]">✓ Hadir</button>';
            }

            return back()->with('success', 'Kehadiran relawan berhasil dikonfirmasi!');
        }

        abort(403);
    }
}
