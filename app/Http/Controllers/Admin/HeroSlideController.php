<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;

class HeroSlideController extends AdminCrudController
{
    protected string $model = HeroSlide::class;

    protected string $request = HeroSlideRequest::class;

    protected string $routeName = 'admin.hero-slides';

    protected string $title = 'Hero Slider';

    protected string $description = 'Sorotan utama yang tampil pada slider beranda.';

    protected array $searchable = ['eyebrow', 'title', 'description'];

    protected array $orderBy = ['sort_order' => 'asc', 'id' => 'asc'];

    protected ?string $imageField = 'image';

    protected string $imageFolder = 'hero-slides';

    protected array $defaults = ['is_active' => true, 'sort_order' => 0];

    protected array $columns = [
        ['label' => 'Gambar', 'key' => 'image', 'type' => 'thumb'],
        ['label' => 'Eyebrow', 'key' => 'eyebrow'],
        ['label' => 'Judul', 'key' => 'title', 'type' => 'title'],
        ['label' => 'Urutan', 'key' => 'sort_order', 'type' => 'number'],
        ['label' => 'Status', 'key' => 'is_active', 'type' => 'status'],
    ];

    protected array $fields = [
        ['name' => 'eyebrow', 'label' => 'Label Atas (Eyebrow)', 'type' => 'text'],
        ['name' => 'title', 'label' => 'Judul Sorotan', 'type' => 'text', 'required' => true],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 3],
        ['name' => 'image', 'label' => 'Gambar Latar', 'type' => 'image', 'hint' => 'Wajib diunggah saat membuat slide baru. JPG/PNG/WebP maks. 2 MB.'],
        ['name' => 'primary_cta_label', 'label' => 'Label CTA Utama', 'type' => 'text'],
        ['name' => 'primary_cta_url', 'label' => 'URL CTA Utama', 'type' => 'text', 'placeholder' => '/internships'],
        ['name' => 'secondary_cta_label', 'label' => 'Label CTA Kedua', 'type' => 'text'],
        ['name' => 'secondary_cta_url', 'label' => 'URL CTA Kedua', 'type' => 'text', 'placeholder' => '/partners'],
        ['name' => 'stats', 'label' => 'Statistik KPI', 'type' => 'stats', 'hint' => 'Satu baris per statistik dengan format "nilai|label".'],
        ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'min' => 0, 'max' => 999],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    protected array $detailFields = [
        'eyebrow' => 'Eyebrow',
        'title' => 'Judul',
        'description' => 'Deskripsi',
        'image' => 'Gambar',
        'primary_cta_label' => 'Label CTA Utama',
        'primary_cta_url' => 'URL CTA Utama',
        'secondary_cta_label' => 'Label CTA Kedua',
        'secondary_cta_url' => 'URL CTA Kedua',
        'stats' => 'Statistik',
        'sort_order' => 'Urutan',
        'is_active' => 'Aktif',
    ];
}
