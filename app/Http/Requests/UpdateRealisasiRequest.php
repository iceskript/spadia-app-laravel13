<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Enums\JenisDokumen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRealisasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::USER;
    }

    public function rules(): array
    {
        return [
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.uh_realisasi' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'rows.*.transport_realisasi' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'rows.*.penginapan_realisasi' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'rows.*.catatan_realisasi' => ['nullable', 'string', 'max:2000'],
            'dokumen' => ['sometimes', 'array'],
            'dokumen.*.jenis' => ['nullable', 'required_with:dokumen.*.file', Rule::enum(JenisDokumen::class)],
            'dokumen.*.file' => ['nullable', 'required_with:dokumen.*.jenis', 'file', 'mimes:jpg,jpeg,png,pdf,docx', 'max:5120'],
        ];
    }
}
