<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveKodeAnggaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::ADMIN;
    }

    public function rules(): array
    {
        return [
            'kode_pok' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kode_anggaran', 'kode_pok')->ignore($this->route('kodeAnggaran')),
            ],
            'uraian' => ['required', 'string', 'max:255'],
            'pagu_anggaran' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
        ];
    }
}
