<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index(Request $request): View
    {
        $query = strtolower(trim((string) $request->query('q', '')));
        $status = trim((string) $request->query('status', ''));
        $studyProgram = trim((string) $request->query('jurusan', ''));

        $internships = array_values(array_filter(PortalData::internships(), function (array $internship) use ($query, $status, $studyProgram): bool {
            if ($status !== '' && $internship['status'] !== $status) {
                return false;
            }

            if ($studyProgram !== '' && $internship['study_program'] !== $studyProgram) {
                return false;
            }

            if ($query === '') {
                return true;
            }

            $partner = PortalData::partnerBySlug($internship['partner_slug']);

            return str_contains(strtolower($internship['title']), $query)
                || str_contains(strtolower($internship['location']), $query)
                || str_contains(strtolower($internship['study_program']), $query)
                || str_contains(strtolower((string) ($partner['name'] ?? '')), $query);
        }));

        $internships = array_map(function (array $internship): array {
            $internship['partner'] = PortalData::partnerBySlug($internship['partner_slug']);

            return $internship;
        }, $internships);

        $studyPrograms = array_values(array_unique(array_column(PortalData::internships(), 'study_program')));
        sort($studyPrograms);

        return view('public.internships.index', [
            'announcement' => PortalData::announcement(),
            'footerLinks' => PortalData::footerLinks(),
            'internships' => $internships,
            'partners' => PortalData::partners(),
            'studyPrograms' => $studyPrograms,
            'statuses' => ['Dibuka', 'Prioritas Mitra', 'Segera Ditutup', 'Ditutup'],
            'query' => $query,
            'status' => $status,
            'studyProgram' => $studyProgram,
            'openInternshipCount' => count(array_filter(
                PortalData::internships(),
                fn (array $internship): bool => $internship['status'] !== 'Ditutup',
            )),
        ]);
    }

    public function show(string $slug): View
    {
        $internship = PortalData::internshipBySlug($slug);
        abort_unless($internship !== null, 404);

        $internship['partner'] = PortalData::partnerBySlug($internship['partner_slug']);

        $related = array_values(array_filter(
            PortalData::internships(),
            fn (array $item): bool => $item['slug'] !== $internship['slug'] && $item['status'] !== 'Ditutup',
        ));
        $related = array_slice($related, 0, 3);
        $related = array_map(function (array $item): array {
            $item['partner'] = PortalData::partnerBySlug($item['partner_slug']);

            return $item;
        }, $related);

        return view('public.internships.show', [
            'announcement' => PortalData::announcement(),
            'footerLinks' => PortalData::footerLinks(),
            'internship' => $internship,
            'relatedInternships' => $related,
        ]);
    }
}
