<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalData;
use Illuminate\Contracts\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        $partners = array_map(function (array $partner): array {
            $partner['open_quota'] = PortalData::openQuotaForPartner($partner['slug']);
            $partner['internship_count'] = count(array_filter(
                PortalData::internships(),
                fn (array $internship): bool => $internship['partner_slug'] === $partner['slug'],
            ));

            return $partner;
        }, PortalData::partners());

        return view('public.partners.index', [
            'announcement' => PortalData::announcement(),
            'footerLinks' => PortalData::footerLinks(),
            'partners' => $partners,
            'openInternshipCount' => count(array_filter(
                PortalData::internships(),
                fn (array $internship): bool => $internship['status'] !== 'Ditutup',
            )),
        ]);
    }
}
