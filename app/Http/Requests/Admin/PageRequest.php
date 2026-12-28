<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Validation\Rule;

class PageRequest extends AdminFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->generateSlug('title', Page::class);

        if ($this->input('meta') === '') {
            $this->merge(['meta' => null]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', Rule::unique('pages', 'slug')->ignore($this->routeId())],
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string'],
            'image' => $this->imageRules(),
            'meta' => ['nullable', 'json'],
            'sort_order' => ['integer', 'min:0', 'max:999'],
            'is_active' => ['boolean'],
        ];
    }
}
