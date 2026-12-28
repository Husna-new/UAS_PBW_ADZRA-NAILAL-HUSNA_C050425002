<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Internship;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use App\Policies\FacilityPolicy;
use App\Policies\HeroSlidePolicy;
use App\Policies\InternshipPolicy;
use App\Policies\PagePolicy;
use App\Policies\PartnerPolicy;
use App\Policies\PostPolicy;
use App\Policies\SiteLinkPolicy;
use App\Policies\StudyProgramPolicy;
use App\Policies\TestimonialPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(Partner::class, PartnerPolicy::class);
        Gate::policy(Internship::class, InternshipPolicy::class);
        Gate::policy(Page::class, PagePolicy::class);
        Gate::policy(HeroSlide::class, HeroSlidePolicy::class);
        Gate::policy(StudyProgram::class, StudyProgramPolicy::class);
        Gate::policy(Facility::class, FacilityPolicy::class);
        Gate::policy(Testimonial::class, TestimonialPolicy::class);
        Gate::policy(SiteLink::class, SiteLinkPolicy::class);

        View::composer('layouts.public', function ($view): void {
            $announcement = Post::query()
                ->where('type', 'pengumuman')
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->value('title');

            $footerLinks = SiteLink::query()
                ->where('is_active', true)
                ->orderBy('group')
                ->orderBy('sort_order')
                ->get(['group', 'label', 'url'])
                ->groupBy('group')
                ->map(fn ($links) => $links->map(fn (SiteLink $link): array => [
                    'label' => $link->label,
                    'url' => $link->url,
                ])->all())
                ->all();

            $view->with(compact('announcement', 'footerLinks'));
        });
    }
}
