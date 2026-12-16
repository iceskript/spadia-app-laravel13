<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdatePerjalananDinasRequest extends StorePerjalananDinasRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['no_st'] = [
            'required',
            'string',
            'max:100',
            Rule::unique('perjalanan_dinas', 'no_st')->ignore($this->route('perjalananDina')),
        ];

        return $rules;
    }
}
