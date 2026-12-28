<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Models\Partner;
use App\Support\PortalFormat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $studyProgram = trim((string) $request->query('jurusan', ''));

        $internships = Internship::query()
            ->with('partner')
            ->where('is_active', true)
            ->when($status !== '', fn ($queryBuilder) => $queryBuilder->where('status', $status))
            ->when($studyProgram !== '', fn ($queryBuilder) => $queryBuilder->where('study_program', $studyProgram))
            ->when($query !== '', function ($queryBuilder) use ($query) {
                $pattern = PortalFormat::likePattern($query);
                $queryBuilder->where(function ($queryBuilder) use ($pattern) {
                    $queryBuilder->whereLike('title', $pattern)
                        ->orWhereLike('location', $pattern)
                        ->orWhereLike('study_program', $pattern)
                        ->orWhereHas('partner', fn ($partnerQuery) => $partnerQuery->whereLike('name', $pattern));
                });
            })
            ->orderByDesc('deadline')
            ->get();

        return view('public.internships.index', [
            'internships' => $internships,
            'partners' => Partner::query()->with('internships')->where('is_active', true)->orderBy('name')->get(),
            'studyPrograms' => Internship::query()
                ->where('is_active', true)
                ->distinct()
                ->orderBy('study_program')
                ->pluck('study_program')
                ->filter()
                ->values()
                ->all(),
            'statuses' => ['Dibuka', 'Prioritas Mitra', 'Segera Ditutup', 'Ditutup'],
            'query' => $query,
            'status' => $status,
            'studyProgram' => $studyProgram,
            'openInternshipCount' => Internship::query()
                ->where('is_active', true)
                ->where('status', '!=', 'Ditutup')
                ->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $internship = Internship::query()
            ->with('partner')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedInternships = Internship::query()
            ->with('partner')
            ->where('slug', '!=', $internship->slug)
            ->where('is_active', true)
            ->where('status', '!=', 'Ditutup')
            ->orderByDesc('deadline')
            ->take(3)
            ->get();

        return view('public.internships.show', compact('internship', 'relatedInternships'));
    }
}
