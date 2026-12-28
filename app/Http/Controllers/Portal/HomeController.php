<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalData;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $internships = array_values(array_filter(
            PortalData::internships(),
            fn (array $internship): bool => $internship['status'] !== 'Ditutup',
        ));

        return view('public.home', [
            'announcement' => PortalData::announcement(),
            'footerLinks' => PortalData::footerLinks(),
            'slides' => PortalData::heroSlides(),
            'featuredInternships' => array_slice($internships, 0, 3),
            'partners' => PortalData::partners(),
            'director' => PortalData::director(),
            'posts' => array_slice(PortalData::posts(), 0, 4),
            'announcements' => PortalData::announcements(),
            'studyPrograms' => array_slice(PortalData::studyPrograms(), 0, 3),
            'featuredFacility' => PortalData::facilities()[0],
            'testimonials' => PortalData::testimonials(),
            'openInternshipCount' => count($internships),
            'partnerCount' => count(PortalData::partners()),
        ]);
    }
}
