<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

class PageController extends AdminCrudController
{
    protected string $model = Page::class;

    protected string $request = PageRequest::class;

    protected string $routeName = 'admin.pages';

    protected string $title = 'Halaman Profil & Sambutan';

    protected string $description = 'Konten profil institusi, visi misi, dan sambutan pimpinan.';

    protected array $searchable = ['title', 'slug', 'body'];

    protected array $orderBy = ['sort_order' => 'asc', 'id' => 'asc'];

    protected ?string $imageField = 'image';

    protected string $imageFolder = 'pages/images';

    protected array $defaults = ['is_active' => true, 'sort_order' => 0];

    protected array $columns = [
        ['label' => 'Judul', 'key' => 'title', 'type' => 'title'],
        ['label' => 'Slug', 'key' => 'slug'],
        ['label' => 'Urutan', 'key' => 'sort_order', 'type' => 'number'],
        ['label' => 'Status', 'key' => 'is_active', 'type' => 'status'],
    ];

    protected array $fields = [
        ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'hint' => 'Kosongkan untuk membuat slug unik otomatis dari judul.'],
        ['name' => 'body', 'label' => 'Isi Konten', 'type' => 'textarea', 'required' => true, 'rows' => 6],
        ['name' => 'image', 'label' => 'Gambar', 'type' => 'image', 'hint' => 'JPG, PNG, atau WebP maksimal 2 MB.'],
        ['name' => 'meta', 'label' => 'Metadata (JSON)', 'type' => 'json', 'hint' => 'Data tambahan seperti facts, missions, atau name/title sambutan pimpinan.'],
        ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'min' => 0, 'max' => 999],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    protected array $detailFields = [
        'title' => 'Judul',
        'slug' => 'Slug',
        'body' => 'Isi',
        'image' => 'Gambar',
        'meta' => 'Metadata (JSON)',
        'sort_order' => 'Urutan',
        'is_active' => 'Aktif',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function prepareData(FormRequest $request, ?Model $record): array
    {
        $data = parent::prepareData($request, $record);

        if (isset($data['meta']) && is_string($data['meta'])) {
            $decoded = json_decode($data['meta'], true);
            $data['meta'] = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        return $data;
    }
}
