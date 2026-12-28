<?php

namespace App\Http\Requests\Admin;

use App\Models\Internship;
use Illuminate\Validation\Rule;

class InternshipRequest extends AdminFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->generateSlug('title', Internship::class);
        $this->linesToArray('requirements');
        $this->linesToArray('benefits');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'partner_id' => ['required', 'integer', 'exists:partners,id'],
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:180', 'alpha_dash', Rule::unique('internships', 'slug')->ignore($this->routeId())],
            'location' => ['required', 'string', 'max:120'],
            'study_program' => ['nullable', 'string', 'max:120'],
            'duration' => ['nullable', 'string', 'max:60'],
            'quota' => ['required', 'integer', 'min:1', 'max:500'],
            'description' => ['required', 'string', 'max:5000'],
            'requirements' => ['nullable', 'array'],
            'requirements.*' => ['string', 'max:300'],
            'benefits' => ['nullable', 'array'],
            'benefits.*' => ['string', 'max:300'],
            'deadline' => ['required', 'date'],
            'status' => ['required', Rule::in(['Dibuka', 'Prioritas Mitra', 'Segera Ditutup', 'Ditutup'])],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'apply_url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|mailto:|\/)/'],
            'is_active' => ['boolean'],
        ];
    }
}
