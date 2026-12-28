<?php

namespace App\Support;

use App\Models\Page;
use Illuminate\Support\Collection;

/**
 * Pembacaan konten institusi dari tabel pages (bukan data contoh statis).
 */
class PortalContent
{
    /**
     * @return array<string, mixed>
     */
    public static function director(): array
    {
        $page = self::page('sambutan-pimpinan');
        $meta = $page?->meta ?? [];

        return [
            'name' => $meta['name'] ?? 'Pimpinan Poliban',
            'title' => $meta['title'] ?? 'Politeknik Negeri Banjarmasin',
            'image' => $page?->image,
            'image_url' => $page?->image_url,
            'heading' => $page?->title ?? 'Sambutan Pimpinan',
            'quote' => $page?->body ?? '',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function profile(): array
    {
        $facts = self::page('profil-institusi')?->meta['facts'] ?? [];
        $missions = self::page('misi-institusi')?->meta['missions'] ?? [];

        // Kompatibel dengan metadata yang berupa daftar judul saja.
        $missions = collect($missions)->map(fn (mixed $mission): array => is_array($mission)
            ? $mission
            : ['title' => (string) $mission, 'description' => ''])->all();

        return [
            'description' => self::page('profil-institusi')?->body ?? '',
            'facts' => $facts,
            'vision' => self::page('visi-institusi')?->body ?? '',
            'missions' => $missions,
        ];
    }

    public static function page(string $slug): ?Page
    {
        return Page::query()->where('slug', $slug)->where('is_active', true)->first();
    }

    /**
     * @return Collection<int, Page>
     */
    public static function activePages(): Collection
    {
        return Page::query()->where('is_active', true)->orderBy('sort_order')->get();
    }
}
