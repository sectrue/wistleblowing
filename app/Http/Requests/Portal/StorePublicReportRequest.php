<?php

namespace App\Http\Requests\Portal;

use App\Enums\ReporterType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePublicReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reporter_type' => ['required', Rule::enum(ReporterType::class)],
            'category_slug' => ['nullable', 'string', 'max:120'],
            'subject' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20', 'max:20000'],
            'reporter.name' => ['nullable', 'string', 'max:255'],
            'reporter.email' => ['nullable', 'email:rfc', 'max:255'],
            'reporter.phone' => ['nullable', 'string', 'max:40'],
            'involved' => ['nullable', 'array'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'max:10240', 'mimes:pdf,doc,docx,png,jpg,jpeg,txt,zip'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('reporter_type') === ReporterType::Anonymous->value) {
            $this->merge(['reporter' => null]);
        }
    }
}
