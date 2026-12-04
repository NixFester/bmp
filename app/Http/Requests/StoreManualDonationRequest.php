<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreManualDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'donor_name' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'payment_method' => ['required', 'string', 'in:QRIS,VA_BCA,GOPAY,TRANSFER_BANK'],
            'donation_type' => ['required', 'in:umum,paket'],
            'settlement_status' => ['required', 'in:settled,unsettled'],
            'donated_at' => ['nullable', 'date'],
        ];
    }
}
