<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;

class FacilityController extends AdminCrudController
{
    protected string $model = Facility::class;

    protected string $request = FacilityRequest::class;

    protected string $routeName = 'admin.facilities';

    protected string $title = 'Fasilitas';

    protected string $description = 'Laboratorium, bengkel, dan sarana praktik kampus.';

    protected array $searchable = ['name', 'category', 'description', 'slug'];

    protected array $orderBy = ['sort_order' => 'asc', 'id' => 'asc'];

    protected ?string $imageField = 'image';

    protected string $imageFolder = 'facilities/images';

    protected array $defaults = ['is_active' => true, 'sort_order' => 0];

    protected array $columns = [
        ['label' => 'Gambar', 'key' => 'image', 'type' => 'thumb'],
        ['label' => 'Nama Fasilitas', 'key' => 'name', 'type' => 'title'],
        ['label' => 'Kategori', 'key' => 'category'],
        ['label' => 'Sorotan', 'key' => 'highlights', 'type' => 'list'],
        ['label' => 'Urutan', 'key' => 'sort_order', 'type' => 'number'],
        ['label' => 'Status', 'key' => 'is_active', 'type' => 'status'],
    ];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama Fasilitas', 'type' => 'text', 'required' => true],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'hint' => 'Kosongkan untuk membuat slug unik otomatis dari nama.'],
        ['name' => 'category', 'label' => 'Kategori', 'type' => 'text'],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'required' => true, 'rows' => 3],
        ['name' => 'image', 'label' => 'Gambar', 'type' => 'image', 'hint' => 'JPG, PNG, atau WebP maksimal 2 MB.'],
        ['name' => 'highlights', 'label' => 'Sorotan', 'type' => 'lines', 'hint' => 'Satu sorotan per baris.'],
        ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'min' => 0, 'max' => 999],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    protected array $detailFields = [
        'name' => 'Nama Fasilitas',
        'slug' => 'Slug',
        'category' => 'Kategori',
        'description' => 'Deskripsi',
        'image' => 'Gambar',
        'highlights' => 'Sorotan',
        'sort_order' => 'Urutan',
        'is_active' => 'Aktif',
    ];
}
