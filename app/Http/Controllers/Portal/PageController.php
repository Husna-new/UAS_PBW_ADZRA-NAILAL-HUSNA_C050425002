<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalData;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function profil(): View
    {
        return view('public.profil', [
            'announcement' => PortalData::announcement(),
            'footerLinks' => PortalData::footerLinks(),
            'profile' => PortalData::profile(),
            'director' => PortalData::director(),
            'partnerCount' => count(PortalData::partners()),
            'studyProgramCount' => count(PortalData::studyPrograms()),
        ]);
    }

    public function programStudi(): View
    {
        return view('public.program-studi', [
            'announcement' => PortalData::announcement(),
            'footerLinks' => PortalData::footerLinks(),
            'studyPrograms' => PortalData::studyPrograms(),
            'partners' => PortalData::partners(),
        ]);
    }

    public function fasilitas(): View
    {
        return view('public.fasilitas', [
            'announcement' => PortalData::announcement(),
            'footerLinks' => PortalData::footerLinks(),
            'facilities' => PortalData::facilities(),
        ]);
    }
}
