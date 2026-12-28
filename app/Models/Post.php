<?php

namespace App\Models;

use App\Support\Media;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'author_id',
    'title',
    'slug',
    'type',
    'category',
    'excerpt',
    'body',
    'image',
    'is_published',
    'published_at',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        // PostgreSQL mengurutkan NULL di depan pada ORDER BY DESC;
        // artikel terbit selalu memiliki tanggal terbit agar urutan konsisten di kedua DB.
        static::saving(function (self $post): void {
            if ($post->is_published && $post->published_at === null) {
                $post->published_at = now();
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected function date(): Attribute
    {
        return Attribute::get(fn (): ?string => ($this->published_at ?? $this->created_at)?->toDateString());
    }

    protected function readingTime(): Attribute
    {
        return Attribute::get(function (): string {
            $words = str_word_count(strip_tags((string) $this->body));

            return max(1, (int) ceil($words / 200)).' menit';
        });
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => Media::url($this->image));
    }

    /**
     * Isi artikel dipecah menjadi blok heading/paragraf yang aman dirender.
     *
     * @return Attribute<array<int, array{type: string, text: string}>, never>
     */
    protected function bodyBlocks(): Attribute
    {
        return Attribute::get(function (): array {
            $blocks = preg_split('/\R{2,}/', trim((string) $this->body)) ?: [];
            $result = [];

            foreach ($blocks as $block) {
                $text = trim($block);

                if ($text === '') {
                    continue;
                }

                if (Str::startsWith($text, '## ')) {
                    $result[] = ['type' => 'heading', 'text' => trim(Str::after($text, '## '))];

                    continue;
                }

                $normalized = str_replace(['<strong>', '</strong>'], ['**', '**'], $text);
                $safe = e($normalized);
                $safe = (string) preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $safe);

                $result[] = ['type' => 'paragraph', 'text' => nl2br($safe)];
            }

            return $result;
        });
    }
}
