<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends AdminFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->generateSlug('name', StudyProgram::class);
        $this->linesToArray('focus');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:160', 'alpha_dash', Rule::unique('study_programs', 'slug')->ignore($this->routeId())],
            'code' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:180'],
            'degree' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:2000'],
            'focus' => ['nullable', 'array'],
            'focus.*' => ['string', 'max:120'],
            'sort_order' => ['integer', 'min:0', 'max:999'],
            'is_active' => ['boolean'],
        ];
    }
}
