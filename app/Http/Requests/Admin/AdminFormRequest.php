<?php

namespace App\Http\Requests\Admin;

use App\Support\Slug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

/**
 * Form Request dasar untuk CRUD admin. Otorisasi dilakukan melalui Policy
 * pada controller, sehingga authorize() selalu mengizinkan permintaan masuk.
 */
abstract class AdminFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Kolom boolean pada PostgreSQL tidak menerima 1/0 atau "1"/"0".
     * Normalisasi nilai tervalidasi ke bool asli agar aman untuk query dan penyimpanan.
     */
    protected function passedValidation(): void
    {
        foreach (['is_active', 'is_published'] as $field) {
            if ($this->has($field)) {
                $this->merge([$field => $this->boolean($field)]);
            }
        }
    }

    protected function routeId(): ?int
    {
        $record = $this->route('record');

        if (is_numeric($record)) {
            return (int) $record;
        }

        return is_object($record) && method_exists($record, 'getKey') ? (int) $record->getKey() : null;
    }

    /**
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $modelClass
     */
    protected function generateSlug(string $sourceField, string $modelClass): void
    {
        $slug = trim((string) $this->input('slug'));
        $routeId = $this->routeId();

        // Saat mengubah data tanpa mengisi slug, pertahankan slug lama agar tautan publik tidak berubah.
        if ($slug === '' && $routeId !== null) {
            $existingSlug = $modelClass::query()->whereKey($routeId)->value('slug');

            if (filled($existingSlug)) {
                $this->merge(['slug' => $existingSlug]);

                return;
            }
        }

        $this->merge([
            'slug' => $slug === ''
                ? Slug::unique((string) $this->input($sourceField), $modelClass, $routeId)
                : Str::slug($slug),
        ]);
    }

    protected function linesToArray(string $field): void
    {
        $value = $this->input($field);

        if (! is_string($value)) {
            return;
        }

        $lines = array_values(array_filter(
            array_map('trim', preg_split('/\R/', $value) ?: []),
            fn (string $line): bool => $line !== '',
        ));

        $this->merge([$field => $lines]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected function imageRules(bool $required = false): array
    {
        return [$required ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
    }
}
