<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Enums\JenisDokumen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePerjalananDinasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::ADMIN;
    }

    public function rules(): array
    {
        return [
            'no_st' => ['required', 'string', 'max:100', Rule::unique('perjalanan_dinas', 'no_st')],
            'perihal' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'pelaksana_id' => ['required', 'integer', Rule::exists('users', 'id')->where('is_active', true)],
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.kode_anggaran_id' => ['required', 'integer', 'exists:kode_anggaran,id'],
            'rows.*.standar_biaya_id' => ['required', 'integer', 'exists:standar_biaya,id'],
            'rows.*.kegiatan' => ['required', 'string', 'max:255'],
            'rows.*.tujuan' => ['required', 'string', 'max:255'],
            'rows.*.jumlah_oh' => ['required', 'integer', 'min:1'],
            'rows.*.representatif_rencana' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'rows.*.transport_rencana' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'rows.*.penginapan_rencana' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'dokumen' => ['sometimes', 'array'],
            'dokumen.*.jenis' => ['nullable', Rule::enum(JenisDokumen::class)],
            'dokumen.*.file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf,docx', 'max:5120'],
        ];
    }
}
