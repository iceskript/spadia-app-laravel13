<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveStandarBiayaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::ADMIN;
    }

    public function rules(): array
    {
        $current = $this->route('standarBiaya');

        return [
            'nama_kab_kota' => ['required', 'string', 'max:100', Rule::unique('standar_biaya', 'nama_kab_kota')
                ->where('provinsi', $this->input('provinsi'))
                ->ignore($current)],
            'provinsi' => ['required', 'string', 'max:100'],
            'uang_harian' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'penginapan' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
        ];
    }
}
