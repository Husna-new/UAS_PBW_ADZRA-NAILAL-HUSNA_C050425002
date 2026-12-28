<?php

namespace Tests\Feature;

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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_receives_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($admin->name);
    }

    public function test_editor_can_manage_only_news_and_announcements(): void
    {
        $editor = User::factory()->editor()->create();
        Post::factory()->for($editor, 'author')->create(['title' => 'Berita Editor']);

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Berita Editor');

        $this->actingAs($editor)
            ->get(route('admin.posts.index'))
            ->assertOk()
            ->assertSee('Berita Editor');

        $this->actingAs($editor)->get(route('admin.partners.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.internships.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_admin_can_access_all_admin_modules(): void
    {
        $admin = User::factory()->admin()->create();
        $partner = Partner::factory()->create(['name' => 'PT Mitra Uji']);
        Internship::factory()->for($partner)->create(['title' => 'Magang Uji']);

        foreach ([
            route('admin.dashboard'),
            route('admin.posts.index'),
            route('admin.partners.index'),
            route('admin.internships.index'),
            route('admin.users.index'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        $this->actingAs($admin)
            ->get(route('admin.partners.index'))
            ->assertSee('PT Mitra Uji');

        $this->actingAs($admin)
            ->get(route('admin.internships.index'))
            ->assertSee('Magang Uji');
    }

    public function test_policies_grant_editor_only_post_abilities(): void
    {
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();

        $this->assertTrue(Gate::forUser($editor)->allows('viewAny', Post::class));
        $this->assertTrue(Gate::forUser($editor)->allows('create', Post::class));
        $this->assertTrue(Gate::forUser($editor)->allows('update', Post::class));
        $this->assertTrue(Gate::forUser($editor)->allows('delete', Post::class));

        foreach ([
            User::class,
            Partner::class,
            Internship::class,
            Page::class,
            HeroSlide::class,
            StudyProgram::class,
            Facility::class,
            Testimonial::class,
            SiteLink::class,
        ] as $model) {
            $this->assertTrue(Gate::forUser($editor)->denies('viewAny', $model));
            $this->assertTrue(Gate::forUser($editor)->denies('create', $model));
            $this->assertTrue(Gate::forUser($admin)->allows('viewAny', $model));
            $this->assertTrue(Gate::forUser($admin)->allows('delete', $model));
        }
    }

    public function test_unknown_role_is_rejected_by_role_middleware(): void
    {
        $user = User::factory()->create(['role' => 'publik']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
