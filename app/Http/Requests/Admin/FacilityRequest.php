<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use Illuminate\Validation\Rule;

class FacilityRequest extends AdminFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->generateSlug('name', Facility::class);
        $this->linesToArray('highlights');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:160', 'alpha_dash', Rule::unique('facilities', 'slug')->ignore($this->routeId())],
            'name' => ['required', 'string', 'max:180'],
            'category' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => $this->imageRules(),
            'highlights' => ['nullable', 'array'],
            'highlights.*' => ['string', 'max:120'],
            'sort_order' => ['integer', 'min:0', 'max:999'],
            'is_active' => ['boolean'],
        ];
    }
}
