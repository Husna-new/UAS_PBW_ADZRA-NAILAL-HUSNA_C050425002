<?php

namespace App\Http\Requests\Admin;

class HeroSlideRequest extends AdminFormRequest
{
    protected function prepareForValidation(): void
    {
        $stats = $this->input('stats');

        if (is_string($stats)) {
            $parsed = [];

            foreach (preg_split('/\R/', $stats) ?: [] as $line) {
                $line = trim($line);

                if ($line === '') {
                    continue;
                }

                [$value, $label] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
                $parsed[] = ['value' => $value, 'label' => $label];
            }

            $this->merge(['stats' => $parsed]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => $this->imageRules($this->routeId() === null),
            'primary_cta_label' => ['nullable', 'string', 'max:80'],
            'primary_cta_url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#|mailto:)/'],
            'secondary_cta_label' => ['nullable', 'string', 'max:80'],
            'secondary_cta_url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#|mailto:)/'],
            'stats' => ['nullable', 'array'],
            'stats.*.value' => ['required', 'string', 'max:30'],
            'stats.*.label' => ['required', 'string', 'max:80'],
            'sort_order' => ['integer', 'min:0', 'max:999'],
            'is_active' => ['boolean'],
        ];
    }
}
