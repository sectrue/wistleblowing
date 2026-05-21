<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class StoreReporterMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'public_code' => ['required', 'string', 'max:32'],
            'secret' => ['required', 'string', 'min:16', 'max:255'],
            'body' => ['required', 'string', 'min:2', 'max:10000'],
        ];
    }
}
