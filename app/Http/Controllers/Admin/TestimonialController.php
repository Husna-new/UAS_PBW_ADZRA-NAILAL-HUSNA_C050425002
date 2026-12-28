<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;

class TestimonialController extends AdminCrudController
{
    protected string $model = Testimonial::class;

    protected string $request = TestimonialRequest::class;

    protected string $routeName = 'admin.testimonials';

    protected string $title = 'Testimoni';

    protected string $description = 'Kutipan dari mitra industri dan alumni Poliban.';

    protected array $searchable = ['name', 'role', 'quote', 'badge'];

    protected array $orderBy = ['sort_order' => 'asc', 'id' => 'asc'];

    protected ?string $imageField = 'image';

    protected string $imageFolder = 'testimonials/images';

    protected array $defaults = ['is_active' => true, 'sort_order' => 0];

    protected array $columns = [
        ['label' => 'Foto', 'key' => 'image', 'type' => 'thumb'],
        ['label' => 'Nama', 'key' => 'name', 'type' => 'title'],
        ['label' => 'Jabatan / Asal', 'key' => 'role'],
        ['label' => 'Lencana', 'key' => 'badge', 'type' => 'badge'],
        ['label' => 'Urutan', 'key' => 'sort_order', 'type' => 'number'],
        ['label' => 'Status', 'key' => 'is_active', 'type' => 'status'],
    ];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
        ['name' => 'role', 'label' => 'Jabatan / Asal', 'type' => 'text', 'required' => true],
        ['name' => 'quote', 'label' => 'Kutipan', 'type' => 'textarea', 'required' => true, 'rows' => 4],
        ['name' => 'badge', 'label' => 'Lencana', 'type' => 'text', 'placeholder' => 'Mitra Industri / Alumni'],
        ['name' => 'badge_class', 'label' => 'Kelas Warna Lencana', 'type' => 'text', 'placeholder' => 'bg-accent text-on-accent'],
        ['name' => 'image', 'label' => 'Foto', 'type' => 'image', 'hint' => 'JPG, PNG, atau WebP maksimal 2 MB.'],
        ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'min' => 0, 'max' => 999],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    protected array $detailFields = [
        'name' => 'Nama',
        'role' => 'Jabatan / Asal',
        'quote' => 'Kutipan',
        'badge' => 'Lencana',
        'badge_class' => 'Kelas Lencana',
        'image' => 'Foto',
        'sort_order' => 'Urutan',
        'is_active' => 'Aktif',
    ];
}
