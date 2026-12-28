<?php

namespace App\Http\Requests\Admin;

class TestimonialRequest extends AdminFormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:180'],
            'quote' => ['required', 'string', 'max:2000'],
            'badge' => ['nullable', 'string', 'max:60'],
            'badge_class' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9 _-]+$/i'],
            'image' => $this->imageRules(),
            'sort_order' => ['integer', 'min:0', 'max:999'],
            'is_active' => ['boolean'],
        ];
    }
}
