<?php

namespace App\Models;

use Database\Factories\InternshipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'partner_id',
    'title',
    'slug',
    'location',
    'study_program',
    'duration',
    'quota',
    'description',
    'requirements',
    'benefits',
    'deadline',
    'status',
    'contact_email',
    'apply_url',
    'is_active',
])]
class Internship extends Model
{
    /** @use HasFactory<InternshipFactory> */
    use HasFactory;

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    protected function casts(): array
    {
        return [
            'requirements' => 'array',
            'benefits' => 'array',
            'deadline' => 'date',
            'quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected function summary(): Attribute
    {
        return Attribute::get(function (): string {
            $benefits = $this->benefits ?? [];

            return collect([
                filled($this->duration) ? "Durasi {$this->duration}" : null,
                $this->study_program,
                $benefits[0] ?? null,
            ])->filter()->implode(' • ');
        });
    }

    protected function deadlineDate(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->deadline?->toDateString());
    }
}
