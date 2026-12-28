<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Internship;
use App\Models\Partner;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Support\PortalContent;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $openInternships = Internship::query()
            ->with('partner')
            ->where('is_active', true)
            ->where('status', '!=', 'Ditutup')
            ->orderBy('deadline');

        $partners = Partner::query()->where('is_active', true)->orderBy('name')->get();

        return view('public.home', [
            'slides' => HeroSlide::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'featuredInternships' => (clone $openInternships)->take(3)->get(),
            'partners' => $partners,
            'director' => PortalContent::director(),
            'posts' => Post::query()->where('is_published', true)->where('type', 'berita')->orderByDesc('published_at')->take(4)->get(),
            'announcements' => Post::query()->where('is_published', true)->where('type', 'pengumuman')->orderByDesc('published_at')->take(3)->get(),
            'studyPrograms' => StudyProgram::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->take(3)->get(),
            'featuredFacility' => Facility::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->first(),
            'testimonials' => Testimonial::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'openInternshipCount' => (clone $openInternships)->count(),
            'partnerCount' => $partners->count(),
        ]);
    }
}
