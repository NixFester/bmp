<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'nominal' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'payment' => ['required', 'string', 'in:QRIS,VA_BCA,GOPAY,TRANSFER_BANK,qris,bca,bank-transfer,wallet'],
            'donation_type' => ['nullable', 'in:umum,paket'],
            'package_label' => ['nullable', 'string', 'max:120'],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ];
    }
}
