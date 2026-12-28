<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Validation\Rule;

class PostRequest extends AdminFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->generateSlug('title', Post::class);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('posts', 'slug')->ignore($this->routeId())],
            'type' => ['required', Rule::in(['berita', 'pengumuman'])],
            'category' => ['nullable', 'string', 'max:80'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'image' => $this->imageRules(),
            'is_published' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
