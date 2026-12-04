<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDonationRequest;
use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function checkout(Request $request): View
    {
        return view('pembayaran', [
            'nominal' => $request->query('nominal'),
            'payment' => $request->query('payment'),
            'category' => $request->query('category'),
            'title' => $request->query('title'),
            'campaign_id' => $request->query('campaign_id'),
            'donation_type' => $request->query('donation_type', 'umum'),
            'package_label' => $request->query('package_label'),
        ]);
    }

    public function process(StoreDonationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $paymentMap = [
            'qris' => 'QRIS',
            'bca' => 'VA_BCA',
            'bank-transfer' => 'TRANSFER_BANK',
            'wallet' => 'GOPAY',
        ];
        $paymentInput = (string) $validated['payment'];
        $paymentMethod = $paymentMap[strtolower($paymentInput)] ?? strtoupper($paymentInput);
        $donationType = $validated['donation_type'] ?? 'umum';

        $donation = DB::transaction(function () use ($validated, $user, $paymentMethod, $donationType): Donation {
            $transactionId = 'BMP-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
            $receiptNumber = 'KWT-'.now()->format('Ym').'-'.strtoupper(Str::random(5));

            $donation = Donation::create([
                'transaction_id' => $transactionId,
                'receipt_number' => $receiptNumber,
                'user_id' => $user->id,
                'donor_name' => $user->name,
                'campaign_id' => (int) $validated['campaign_id'],
                'amount' => (int) $validated['nominal'],
                'payment_method' => $paymentMethod,
                'donation_type' => $donationType,
                'package_label' => $donationType === 'paket' ? ($validated['package_label'] ?? null) : null,
                'status' => 'Berhasil',
                'settlement_status' => 'settled',
                'donated_at' => now(),
            ]);

            $user->increment('total_donation', (int) $validated['nominal']);

            return $donation;
        });

        return redirect()
            ->route('history')
            ->with('success', 'Pembayaran Berhasil! Transaksi '.$donation->transaction_id.' telah tercatat.');
    }

    public function receipt(Donation $donation): Response
    {
        $user = auth()->user();
        abort_unless($user && ($donation->user_id === $user->id || $user->is_admin), 403);

        $donation->loadMissing(['campaign', 'user']);

        $pdf = Pdf::loadView('pdf.receipt', compact('donation'));
        $filename = 'Kuitansi_'.($donation->receipt_number ?: $donation->transaction_id ?: $donation->id).'.pdf';

        return $pdf->download($filename);
    }
}
