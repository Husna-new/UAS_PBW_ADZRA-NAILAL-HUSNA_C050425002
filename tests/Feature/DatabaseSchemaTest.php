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
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, string|false> */
    private array $originalEnv = [];

    protected function tearDown(): void
    {
        foreach ($this->originalEnv as $key => $value) {
            if ($value === false) {
                unset($_ENV[$key], $_SERVER[$key]);
                putenv($key);
            } else {
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
                putenv("{$key}={$value}");
            }
        }

        parent::tearDown();
    }

    private function setEnv(string $key, string $value): void
    {
        if (! array_key_exists($key, $this->originalEnv)) {
            $this->originalEnv[$key] = $_ENV[$key] ?? ($_SERVER[$key] ?? false);
        }

        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
        putenv("{$key}={$value}");
    }

    public function test_core_tables_and_columns_exist(): void
    {
        $expected = [
            'users' => ['name', 'email', 'password', 'role'],
            'hero_slides' => ['title', 'image', 'stats', 'sort_order', 'is_active'],
            'pages' => ['slug', 'title', 'body', 'meta'],
            'posts' => ['author_id', 'slug', 'type', 'body', 'published_at'],
            'study_programs' => ['slug', 'name', 'description', 'focus'],
            'facilities' => ['slug', 'name', 'description', 'highlights'],
            'testimonials' => ['name', 'role', 'quote', 'badge_class'],
            'site_links' => ['group', 'label', 'url'],
            'partners' => ['slug', 'name', 'field', 'description', 'since_year'],
            'internships' => ['partner_id', 'slug', 'title', 'deadline', 'status', 'requirements', 'benefits'],
        ];

        foreach ($expected as $table => $columns) {
            $this->assertTrue(Schema::hasTable($table), "Table {$table} harus ada");
            $this->assertTrue(Schema::hasColumns($table, $columns), "Kolom pada {$table} belum lengkap");
        }
    }

    public function test_partner_internship_relation_and_casts(): void
    {
        $partner = Partner::factory()->create();
        $internships = Internship::factory(2)->for($partner)->create();

        $this->assertCount(2, $partner->internships);
        $this->assertTrue($internships->first()->partner->is($partner));
        $this->assertIsArray($internships->first()->requirements);
        $this->assertIsArray($internships->first()->benefits);
    }

    public function test_user_post_relation_and_roles(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $post = Post::factory()->for($admin, 'author')->create();

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($editor->isAdmin());
        $this->assertTrue($post->author->is($admin));
        $this->assertTrue($admin->posts->contains($post));
    }

    public function test_remaining_factories_create_records(): void
    {
        HeroSlide::factory()->create();
        Page::factory()->create();
        StudyProgram::factory()->create();
        Facility::factory()->create();
        Testimonial::factory()->create();
        SiteLink::factory()->create();
        Post::factory()->announcement()->create();

        $this->assertSame(1, HeroSlide::query()->count());
        $this->assertSame(1, Page::query()->count());
        $this->assertSame(1, StudyProgram::query()->count());
        $this->assertSame(1, Facility::query()->count());
        $this->assertSame(1, Testimonial::query()->count());
        $this->assertSame(1, SiteLink::query()->count());
        $this->assertSame('pengumuman', Post::query()->value('type'));
    }

    public function test_user_seeder_reads_admin_and_editor_credentials_from_env(): void
    {
        $adminEmail = 'admin-test@example.com';
        $editorEmail = 'editor-test@example.com';
        $adminPassword = 'rahasia-admin-test';
        $editorPassword = 'rahasia-editor-test';

        $this->setEnv('ADMIN_EMAIL', $adminEmail);
        $this->setEnv('ADMIN_PASSWORD', $adminPassword);
        $this->setEnv('EDITOR_EMAIL', $editorEmail);
        $this->setEnv('EDITOR_PASSWORD', $editorPassword);

        $this->seed(UserSeeder::class);

        $admin = User::where('email', $adminEmail)->firstOrFail();
        $editor = User::where('email', $editorEmail)->firstOrFail();

        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertSame(User::ROLE_EDITOR, $editor->role);
        $this->assertTrue(Hash::check($adminPassword, $admin->password));
        $this->assertTrue(Hash::check($editorPassword, $editor->password));
    }

    public function test_database_seeder_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $counts = [
            HeroSlide::query()->count(),
            Page::query()->count(),
            Post::query()->count(),
            StudyProgram::query()->count(),
            Facility::query()->count(),
            Testimonial::query()->count(),
            SiteLink::query()->count(),
            Partner::query()->count(),
            Internship::query()->count(),
        ];

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($counts, [
            HeroSlide::query()->count(),
            Page::query()->count(),
            Post::query()->count(),
            StudyProgram::query()->count(),
            Facility::query()->count(),
            Testimonial::query()->count(),
            SiteLink::query()->count(),
            Partner::query()->count(),
            Internship::query()->count(),
        ]);
        $this->assertGreaterThan(0, $counts[8]);
    }
}
