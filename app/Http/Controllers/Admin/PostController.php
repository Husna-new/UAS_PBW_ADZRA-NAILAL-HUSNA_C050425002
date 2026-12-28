<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class PostController extends AdminCrudController
{
    protected string $model = Post::class;

    protected string $request = PostRequest::class;

    protected string $routeName = 'admin.posts';

    protected string $title = 'Berita & Pengumuman';

    protected string $description = 'Daftar publikasi kampus yang tampil di halaman publik.';

    protected array $searchable = ['title', 'category', 'type', 'excerpt', 'slug'];

    protected array $with = ['author:id,name'];

    protected array $orderBy = ['published_at' => 'desc'];

    protected ?string $imageField = 'image';

    protected string $imageFolder = 'posts/images';

    protected array $defaults = [
        'type' => 'berita',
        'is_published' => true,
        'published_at' => null,
    ];

    protected array $filters = [
        ['name' => 'type', 'label' => 'Jenis', 'options' => ['berita' => 'Berita', 'pengumuman' => 'Pengumuman']],
    ];

    protected array $columns = [
        ['label' => 'Gambar', 'key' => 'image', 'type' => 'thumb'],
        ['label' => 'Judul', 'key' => 'title', 'type' => 'title'],
        ['label' => 'Jenis', 'key' => 'type', 'type' => 'badge'],
        ['label' => 'Kategori', 'key' => 'category'],
        ['label' => 'Penulis', 'key' => 'author.name'],
        ['label' => 'Tanggal Terbit', 'key' => 'published_at', 'type' => 'date'],
        ['label' => 'Status', 'key' => 'is_published', 'type' => 'status', 'true' => 'Terbit', 'false' => 'Draf'],
    ];

    protected array $fields = [
        ['name' => 'title', 'label' => 'Judul Berita / Pengumuman', 'type' => 'text', 'required' => true],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'hint' => 'Kosongkan untuk membuat slug unik otomatis dari judul.'],
        ['name' => 'type', 'label' => 'Jenis Publikasi', 'type' => 'select', 'required' => true, 'options' => ['berita' => 'Berita', 'pengumuman' => 'Pengumuman']],
        ['name' => 'category', 'label' => 'Kategori', 'type' => 'select', 'options' => []],
        ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'date'],
        ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 2],
        ['name' => 'body', 'label' => 'Isi Artikel', 'type' => 'textarea', 'required' => true, 'rows' => 8, 'hint' => 'Gunakan "## Judul" untuk subjudul dan **teks** untuk penekanan.'],
        ['name' => 'image', 'label' => 'Gambar Utama', 'type' => 'image', 'hint' => 'JPG, PNG, atau WebP maksimal 2 MB.'],
        ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'checkbox'],
    ];

    protected array $detailFields = [
        'title' => 'Judul',
        'slug' => 'Slug',
        'type' => 'Jenis',
        'category' => 'Kategori',
        'excerpt' => 'Ringkasan',
        'body' => 'Isi',
        'image' => 'Gambar',
        'is_published' => 'Status Publikasi',
        'published_at' => 'Tanggal Terbit',
    ];

    protected function applyExtraFilters($query, Request $request): void
    {
        $type = (string) $request->query('type', '');

        if (in_array($type, ['berita', 'pengumuman'], true)) {
            $query->where('type', $type);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function formData(?Model $record): array
    {
        $fields = $this->fields;
        $fields[3]['options'] = [
            'Kemitraan Industri' => 'Kemitraan Industri',
            'Magang & Karier' => 'Magang & Karier',
            'Prestasi Vokasi' => 'Prestasi Vokasi',
            'Akademik' => 'Akademik',
            'Pengumuman' => 'Pengumuman',
        ];

        return ['fields' => $fields];
    }

    /**
     * @return array<string, mixed>
     */
    protected function prepareData(FormRequest $request, ?Model $record): array
    {
        $data = parent::prepareData($request, $record);

        if ($record === null) {
            $data['author_id'] = auth()->id();
        }

        if (! empty($data['is_published']) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }
}
