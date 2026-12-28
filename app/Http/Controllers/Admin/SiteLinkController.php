<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;

class SiteLinkController extends AdminCrudController
{
    protected string $model = SiteLink::class;

    protected string $request = SiteLinkRequest::class;

    protected string $routeName = 'admin.site-links';

    protected string $title = 'Tautan Footer';

    protected string $description = 'Tautan sistem informasi dan kemitraan pada footer portal.';

    protected array $searchable = ['group', 'label', 'url'];

    protected array $orderBy = ['group' => 'asc', 'sort_order' => 'asc'];

    protected array $defaults = ['is_active' => true, 'sort_order' => 0];

    protected array $columns = [
        ['label' => 'Grup', 'key' => 'group'],
        ['label' => 'Label', 'key' => 'label', 'type' => 'title'],
        ['label' => 'URL', 'key' => 'url'],
        ['label' => 'Urutan', 'key' => 'sort_order', 'type' => 'number'],
        ['label' => 'Status', 'key' => 'is_active', 'type' => 'status'],
    ];

    protected array $fields = [
        ['name' => 'group', 'label' => 'Grup', 'type' => 'select', 'required' => true, 'options' => ['sistem_informasi' => 'Sistem Informasi', 'kemitraan' => 'Kemitraan & Publikasi']],
        ['name' => 'label', 'label' => 'Label Tautan', 'type' => 'text', 'required' => true],
        ['name' => 'url', 'label' => 'URL', 'type' => 'text', 'required' => true, 'placeholder' => '/internships atau https://...'],
        ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'min' => 0, 'max' => 999],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    protected array $detailFields = [
        'group' => 'Grup',
        'label' => 'Label',
        'url' => 'URL',
        'sort_order' => 'Urutan',
        'is_active' => 'Aktif',
    ];
}
