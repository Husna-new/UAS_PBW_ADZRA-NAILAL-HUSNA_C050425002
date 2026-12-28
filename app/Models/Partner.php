<?php

namespace App\Models;

use App\Support\Media;
use Database\Factories\PartnerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'name',
    'slug',
    'field',
    'logo',
    'description',
    'website',
    'location',
    'since_year',
    'is_active',
])]
class Partner extends Model
{
    /** @use HasFactory<PartnerFactory> */
    use HasFactory;

    public function internships(): HasMany
    {
        return $this->hasMany(Internship::class);
    }

    protected function casts(): array
    {
        return [
            'since_year' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected function initials(): Attribute
    {
        return Attribute::get(function (): string {
            $words = array_values(array_filter(
                preg_split('/\s+/', (string) $this->name) ?: [],
                fn (string $word): bool => ! in_array(Str::upper($word), ['PT', 'CV', 'UD', 'TBK', '(PERSERO)', 'PERSERO'], true),
            ));

            $letters = array_map(fn (string $word): string => Str::upper(Str::substr($word, 0, 1)), array_slice($words, 0, 2));

            return $letters === [] ? 'MI' : implode('', $letters);
        });
    }

    protected function since(): Attribute
    {
        return Attribute::get(fn (): ?int => $this->since_year);
    }

    protected function openQuota(): Attribute
    {
        return Attribute::get(function (): int {
            if ($this->relationLoaded('internships')) {
                return (int) $this->internships
                    ->filter(fn (Internship $internship): bool => $internship->is_active && $internship->status !== 'Ditutup')
                    ->sum('quota');
            }

            return (int) $this->internships()
                ->where('is_active', true)
                ->where('status', '!=', 'Ditutup')
                ->sum('quota');
        });
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => Media::url($this->logo));
    }
}
