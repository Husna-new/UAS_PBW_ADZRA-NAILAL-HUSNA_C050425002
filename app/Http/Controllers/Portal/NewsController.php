<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\PortalFormat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $posts = Post::query()
            ->where('is_published', true)
            ->when($category !== '', fn ($queryBuilder) => $queryBuilder->where('category', $category))
            ->when($query !== '', function ($queryBuilder) use ($query) {
                $pattern = PortalFormat::likePattern($query);
                $queryBuilder->where(function ($queryBuilder) use ($pattern) {
                    $queryBuilder->whereLike('title', $pattern)
                        ->orWhereLike('excerpt', $pattern)
                        ->orWhereLike('category', $pattern);
                });
            })
            ->orderByDesc('published_at')
            ->paginate(4)
            ->withQueryString();

        $canonical = ['Kemitraan Industri', 'Prestasi Vokasi', 'Magang & Karier', 'Akademik', 'Pengumuman'];
        $categories = Post::query()
            ->where('is_published', true)
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->filter()
            ->sortBy(fn (string $item): int => array_search($item, $canonical, true) === false
                ? 999
                : (int) array_search($item, $canonical, true))
            ->values()
            ->all();

        return view('public.berita.index', [
            'posts' => $posts,
            'categories' => $categories,
            'query' => $query,
            'category' => $category,
            'totalPosts' => Post::query()->where('is_published', true)->count(),
            'featuredPost' => Post::query()->where('is_published', true)->where('type', 'berita')->orderByDesc('published_at')->first(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->with('author')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedPosts = Post::query()
            ->where('slug', '!=', $post->slug)
            ->where('is_published', true)
            ->where('type', 'berita')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('public.berita.show', compact('post', 'relatedPosts'));
    }
}
