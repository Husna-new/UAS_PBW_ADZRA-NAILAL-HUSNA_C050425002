<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Partner;
use App\Models\StudyProgram;
use App\Support\PortalContent;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function profil(): View
    {
        return view('public.profil', [
            'profile' => PortalContent::profile(),
            'director' => PortalContent::director(),
            'partnerCount' => Partner::query()->where('is_active', true)->count(),
            'studyProgramCount' => StudyProgram::query()->where('is_active', true)->count(),
        ]);
    }

    public function programStudi(): View
    {
        return view('public.program-studi', [
            'studyPrograms' => StudyProgram::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'partners' => Partner::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function fasilitas(): View
    {
        return view('public.fasilitas', [
            'facilities' => Facility::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
