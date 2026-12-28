<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\InternshipRequest;
use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Database\Eloquent\Model;

class InternshipController extends AdminCrudController
{
    protected string $model = Internship::class;

    protected string $request = InternshipRequest::class;

    protected string $routeName = 'admin.internships';

    protected string $title = 'Lowongan Magang';

    protected string $description = 'Daftar posisi magang dari mitra industri.';

    protected array $searchable = ['title', 'location', 'study_program', 'status', 'slug'];

    protected array $with = ['partner:id,name,slug'];

    protected array $orderBy = ['deadline' => 'desc'];

    protected array $columns = [
        ['label' => 'Posisi & Mitra', 'key' => 'title', 'type' => 'title'],
        ['label' => 'Mitra Industri', 'key' => 'partner.name'],
        ['label' => 'Kuota', 'key' => 'quota', 'type' => 'number'],
        ['label' => 'Batas Akhir', 'key' => 'deadline', 'type' => 'date'],
        ['label' => 'Status', 'key' => 'status', 'type' => 'badge'],
    ];

    protected array $fields = [
        ['name' => 'title', 'label' => 'Judul Posisi Magang', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Teknisi Pemeliharaan Alat Berat'],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'hint' => 'Kosongkan untuk membuat slug unik otomatis dari judul.'],
        ['name' => 'partner_id', 'label' => 'Mitra Industri', 'type' => 'select', 'required' => true, 'options' => []],
        ['name' => 'location', 'label' => 'Lokasi Penempatan', 'type' => 'text', 'required' => true, 'placeholder' => 'Contoh: Tabalong'],
        ['name' => 'study_program', 'label' => 'Program Studi Terkait', 'type' => 'text'],
        ['name' => 'duration', 'label' => 'Durasi Magang', 'type' => 'text', 'placeholder' => 'Contoh: 6 bulan'],
        ['name' => 'quota', 'label' => 'Kuota Mahasiswa', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 500],
        ['name' => 'deadline', 'label' => 'Batas Pendaftaran', 'type' => 'date', 'required' => true],
        ['name' => 'status', 'label' => 'Status Sorotan', 'type' => 'select', 'required' => true, 'options' => []],
        ['name' => 'description', 'label' => 'Kualifikasi & Deskripsi Singkat', 'type' => 'textarea', 'required' => true, 'rows' => 4],
        ['name' => 'requirements', 'label' => 'Persyaratan', 'type' => 'lines', 'hint' => 'Satu persyaratan per baris.'],
        ['name' => 'benefits', 'label' => 'Manfaat & Fasilitas', 'type' => 'lines', 'hint' => 'Satu manfaat per baris.'],
        ['name' => 'contact_email', 'label' => 'Email Kontak', 'type' => 'email'],
        ['name' => 'apply_url', 'label' => 'Tautan / Email Pengajuan', 'type' => 'text', 'placeholder' => 'mailto:magang@poliban.ac.id atau https://...'],
        ['name' => 'is_active', 'label' => 'Tampilkan di Portal', 'type' => 'checkbox'],
    ];

    protected array $detailFields = [
        'title' => 'Judul Posisi',
        'slug' => 'Slug',
        'partner.name' => 'Mitra Industri',
        'location' => 'Lokasi',
        'study_program' => 'Program Studi',
        'duration' => 'Durasi',
        'quota' => 'Kuota',
        'description' => 'Deskripsi',
        'requirements' => 'Persyaratan',
        'benefits' => 'Manfaat',
        'deadline' => 'Batas Waktu',
        'status' => 'Status',
        'contact_email' => 'Email Kontak',
        'apply_url' => 'Tautan Pengajuan',
        'is_active' => 'Aktif',
    ];

    /**
     * @return array<string, mixed>
     */
    protected function formData(?Model $record): array
    {
        $fields = $this->fields;
        $fields[2]['options'] = Partner::query()->orderBy('name')->pluck('name', 'id')->all();
        $fields[8]['options'] = array_combine(
            ['Dibuka', 'Prioritas Mitra', 'Segera Ditutup', 'Ditutup'],
            ['Dibuka', 'Prioritas Mitra', 'Segera Ditutup', 'Ditutup'],
        );

        return ['fields' => $fields];
    }
}
