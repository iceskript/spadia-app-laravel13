<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;

class VerifikasiPerjalananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::KEUANGAN;
    }

    public function rules(): array
    {
        return ['catatan' => ['required', 'string', 'min:3', 'max:2000']];
    }
}
