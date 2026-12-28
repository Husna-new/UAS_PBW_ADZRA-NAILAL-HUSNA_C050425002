<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PartnerRequest;
use App\Models\Partner;

class PartnerController extends AdminCrudController
{
    protected string $model = Partner::class;

    protected string $request = PartnerRequest::class;

    protected string $routeName = 'admin.partners';

    protected string $title = 'Mitra Industri';

    protected string $description = 'Direktori perusahaan mitra kemitraan dan magang Poliban.';

    protected array $searchable = ['name', 'field', 'location', 'slug'];

    protected array $with = ['internships:id,partner_id,quota,status,is_active'];

    protected array $orderBy = ['name' => 'asc'];

    protected ?string $imageField = 'logo';

    protected string $imageFolder = 'partners/logos';

    protected array $columns = [
        ['label' => 'Logo', 'key' => 'logo', 'type' => 'thumb'],
        ['label' => 'Nama Perusahaan', 'key' => 'name', 'type' => 'title'],
        ['label' => 'Bidang / Sektor', 'key' => 'field'],
        ['label' => 'Lokasi', 'key' => 'location'],
        ['label' => 'Sejak', 'key' => 'since_year', 'type' => 'number'],
        ['label' => 'Status MoU', 'key' => 'is_active', 'type' => 'status', 'true' => 'Aktif', 'false' => 'Nonaktif'],
    ];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama Perusahaan Mitra', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: PT Adaro Indonesia Tbk'],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'hint' => 'Kosongkan untuk membuat slug unik otomatis dari nama.'],
        ['name' => 'field', 'label' => 'Sektor Industri', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Energi & Pertambangan'],
        ['name' => 'location', 'label' => 'Kota / Wilayah', 'type' => 'text', 'placeholder' => 'Contoh: Banjarmasin / Tabalong'],
        ['name' => 'since_year', 'label' => 'Mitra Sejak Tahun', 'type' => 'number', 'min' => 1900, 'max' => 2100],
        ['name' => 'website', 'label' => 'Situs Web', 'type' => 'url', 'placeholder' => 'https://...'],
        ['name' => 'description', 'label' => 'Ringkasan Kerja Sama', 'type' => 'textarea', 'required' => true, 'rows' => 3, 'placeholder' => 'Ruang lingkup MoU, jurusan mitra, dan kontak PIC...'],
        ['name' => 'logo', 'label' => 'Logo Perusahaan', 'type' => 'image', 'hint' => 'JPG, PNG, atau WebP maksimal 2 MB.'],
        ['name' => 'is_active', 'label' => 'MoU Aktif', 'type' => 'checkbox'],
    ];

    protected array $detailFields = [
        'name' => 'Nama Perusahaan',
        'slug' => 'Slug',
        'field' => 'Bidang / Sektor',
        'description' => 'Deskripsi Kerja Sama',
        'location' => 'Lokasi',
        'since_year' => 'Mitra Sejak',
        'website' => 'Situs Web',
        'logo' => 'Logo',
        'is_active' => 'Status',
    ];
}
