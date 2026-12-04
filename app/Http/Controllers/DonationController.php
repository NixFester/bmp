<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConfirmPaymentRequest;
use App\Http\Requests\StoreDonationRequest;
use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment-proofs', 'local');
        }

        $paymentReference = ! empty($validated['payment_reference']) ? trim((string) $validated['payment_reference']) : null;
        $confirmedAt = ($proofPath !== null || $paymentReference !== null) ? now() : null;

        $donation = DB::transaction(function () use ($validated, $user, $paymentMethod, $donationType, $proofPath, $paymentReference, $confirmedAt): Donation {
            $transactionId = 'BMP-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
            $receiptNumber = 'KWT-'.now()->format('Ym').'-'.strtoupper(Str::random(5));

            return Donation::create([
                'transaction_id' => $transactionId,
                'receipt_number' => $receiptNumber,
                'user_id' => $user->id,
                'donor_name' => $user->name,
                'campaign_id' => (int) $validated['campaign_id'],
                'amount' => (int) $validated['nominal'],
                'payment_method' => $paymentMethod,
                'payment_proof_path' => $proofPath,
                'payment_reference' => $paymentReference,
                'donation_type' => $donationType,
                'package_label' => $donationType === 'paket' ? ($validated['package_label'] ?? null) : null,
                'status' => 'Menunggu',
                'settlement_status' => 'unsettled',
                'donated_at' => now(),
                'payment_confirmed_at' => $confirmedAt,
            ]);
        });

        $message = $confirmedAt
            ? 'Transaksi '.$donation->transaction_id.' beserta bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.'
            : 'Transaksi '.$donation->transaction_id.' dibuat. Silakan unggah bukti pembayaran pada daftar riwayat untuk konfirmasi.';

        return redirect()
            ->route('history')
            ->with('success', $message);
    }

    public function confirmPayment(ConfirmPaymentRequest $request, Donation $donation): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && $donation->user_id === $user->id, 403);

        if ($donation->isSettled()) {
            return back()->with('error', 'Transaksi ini sudah terverifikasi oleh admin.');
        }

        $validated = $request->validated();

        if ($donation->payment_proof_path) {
            Storage::disk('local')->delete($donation->payment_proof_path);
        }

        $proofPath = $request->file('payment_proof')->store('payment-proofs', 'local');
        $reference = ! empty($validated['payment_reference'])
            ? trim((string) $validated['payment_reference'])
            : $donation->payment_reference;

        $donation->update([
            'payment_proof_path' => $proofPath,
            'payment_reference' => $reference,
            'payment_confirmed_at' => now(),
        ]);

        return back()->with('success', 'Konfirmasi pembayaran untuk transaksi '.($donation->transaction_id ?? $donation->id).' berhasil dikirim.');
    }

    public function proof(Donation $donation): StreamedResponse
    {
        $user = auth()->user();
        abort_unless($user && ($donation->user_id === $user->id || $user->is_admin), 403);

        if (empty($donation->payment_proof_path) || ! Storage::disk('local')->exists($donation->payment_proof_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($donation->payment_proof_path);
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
