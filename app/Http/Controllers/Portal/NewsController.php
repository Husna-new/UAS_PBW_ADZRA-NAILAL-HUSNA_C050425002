<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalData;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = strtolower(trim((string) $request->query('q', '')));
        $category = trim((string) $request->query('kategori', ''));

        $posts = array_values(array_filter(PortalData::posts(), function (array $post) use ($query, $category): bool {
            if ($category !== '' && $post['category'] !== $category) {
                return false;
            }

            if ($query === '') {
                return true;
            }

            return str_contains(strtolower($post['title']), $query)
                || str_contains(strtolower($post['excerpt']), $query)
                || str_contains(strtolower($post['category']), $query);
        }));

        $perPage = 4;
        $currentPage = max(1, (int) $request->query('page', 1));
        $offset = ($currentPage - 1) * $perPage;
        $paginated = new LengthAwarePaginator(
            array_slice($posts, $offset, $perPage),
            count($posts),
            $perPage,
            $currentPage,
            ['path' => route('berita.index')],
        );
        $paginated->appends($request->only(['q', 'kategori']));

        return view('public.berita.index', [
            'announcement' => PortalData::announcement(),
            'footerLinks' => PortalData::footerLinks(),
            'posts' => $paginated,
            'categories' => ['Kemitraan Industri', 'Prestasi Vokasi', 'Magang & Karier', 'Akademik', 'Pengumuman'],
            'query' => $query,
            'category' => $category,
            'totalPosts' => count(PortalData::posts()),
            'featuredPost' => PortalData::posts()[0],
        ]);
    }

    public function show(string $slug): View
    {
        $post = PortalData::postBySlug($slug);
        abort_unless($post !== null, 404);

        $related = array_values(array_filter(
            PortalData::posts(),
            fn (array $item): bool => $item['slug'] !== $post['slug'] && $item['category'] !== 'Pengumuman',
        ));
        $related = array_slice($related, 0, 3);

        return view('public.berita.show', [
            'announcement' => PortalData::announcement(),
            'footerLinks' => PortalData::footerLinks(),
            'post' => $post,
            'relatedPosts' => $related,
        ]);
    }
}
