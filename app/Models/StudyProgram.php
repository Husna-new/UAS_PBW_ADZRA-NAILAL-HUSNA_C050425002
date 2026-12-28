<?php

namespace App\Models;

use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'code', 'name', 'degree', 'description', 'focus', 'sort_order', 'is_active'])]
class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'focus' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
