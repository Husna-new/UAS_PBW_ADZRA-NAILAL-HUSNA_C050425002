<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Contracts\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        return view('public.partners.index', [
            'partners' => Partner::query()->with('internships')->where('is_active', true)->orderBy('name')->get(),
            'internships' => Internship::query()->with('partner')->where('is_active', true)->orderByDesc('deadline')->get(),
            'openInternshipCount' => Internship::query()
                ->where('is_active', true)
                ->where('status', '!=', 'Ditutup')
                ->count(),
        ]);
    }
}
