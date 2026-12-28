<?php

namespace App\Http\Requests\Admin;

class SiteLinkRequest extends AdminFormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'group' => ['required', 'string', 'max:60', 'alpha_dash'],
            'label' => ['required', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#|mailto:)/'],
            'sort_order' => ['integer', 'min:0', 'max:999'],
            'is_active' => ['boolean'],
        ];
    }
}
