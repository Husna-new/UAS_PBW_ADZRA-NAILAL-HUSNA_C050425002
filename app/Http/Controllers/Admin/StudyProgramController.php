<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;

class StudyProgramController extends AdminCrudController
{
    protected string $model = StudyProgram::class;

    protected string $request = StudyProgramRequest::class;

    protected string $routeName = 'admin.study-programs';

    protected string $title = 'Program Studi';

    protected string $description = 'Daftar jurusan dan program studi vokasi Poliban.';

    protected array $searchable = ['name', 'code', 'degree', 'description', 'slug'];

    protected array $orderBy = ['sort_order' => 'asc', 'id' => 'asc'];

    protected array $defaults = ['is_active' => true, 'sort_order' => 0];

    protected array $columns = [
        ['label' => 'Kode Jurusan', 'key' => 'code'],
        ['label' => 'Nama Program Studi', 'key' => 'name', 'type' => 'title'],
        ['label' => 'Jenjang', 'key' => 'degree'],
        ['label' => 'Fokus', 'key' => 'focus', 'type' => 'list'],
        ['label' => 'Urutan', 'key' => 'sort_order', 'type' => 'number'],
        ['label' => 'Status', 'key' => 'is_active', 'type' => 'status'],
    ];

    protected array $fields = [
        ['name' => 'code', 'label' => 'Kode / Nama Jurusan', 'type' => 'text', 'placeholder' => 'JURUSAN TEKNIK MESIN'],
        ['name' => 'name', 'label' => 'Nama Program Studi', 'type' => 'text', 'required' => true],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'hint' => 'Kosongkan untuk membuat slug unik otomatis dari nama.'],
        ['name' => 'degree', 'label' => 'Jenjang', 'type' => 'text', 'placeholder' => 'D3 & D4'],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'required' => true, 'rows' => 3],
        ['name' => 'focus', 'label' => 'Fokus Keahlian', 'type' => 'lines', 'hint' => 'Satu fokus per baris.'],
        ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'min' => 0, 'max' => 999],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    protected array $detailFields = [
        'code' => 'Kode Jurusan',
        'name' => 'Nama Program Studi',
        'slug' => 'Slug',
        'degree' => 'Jenjang',
        'description' => 'Deskripsi',
        'focus' => 'Fokus',
        'sort_order' => 'Urutan',
        'is_active' => 'Aktif',
    ];
}
