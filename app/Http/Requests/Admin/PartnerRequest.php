<?php

namespace App\Http\Requests\Admin;

use App\Models\Partner;
use Illuminate\Validation\Rule;

class PartnerRequest extends AdminFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->generateSlug('name', Partner::class);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:160', 'alpha_dash', Rule::unique('partners', 'slug')->ignore($this->routeId())],
            'field' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'logo' => $this->imageRules(),
            'website' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#)/'],
            'location' => ['nullable', 'string', 'max:120'],
            'since_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'is_active' => ['boolean'],
        ];
    }
}
