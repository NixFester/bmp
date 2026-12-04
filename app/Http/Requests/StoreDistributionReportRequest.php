<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDistributionReportRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:3000'],
            'distributed_amount' => ['required', 'integer', 'min:0'],
            'beneficiaries' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'report_date' => ['required', 'date'],
            'status' => ['required', 'in:published,draft'],
            'documentation_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
