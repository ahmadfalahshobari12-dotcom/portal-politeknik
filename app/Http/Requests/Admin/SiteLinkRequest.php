<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteLink;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiteLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:2048'],
            'category' => [
                'required',
                Rule::in([
                    SiteLink::CATEGORY_SISTEM_INFORMASI,
                    SiteLink::CATEGORY_KONTAK,
                    SiteLink::CATEGORY_SOSIAL,
                ]),
            ],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'label' => 'label tautan',
            'url' => 'URL',
            'category' => 'kategori',
            'sort_order' => 'urutan',
        ];
    }
}
