<?php

namespace Tests\Feature;

use App\Models\Partner;
use App\Models\Post;
use App\Models\User;
use App\Support\PortalFormat;
use Illuminate\Database\Query\Grammars\PostgresGrammar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PostgresPortabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_postgres_grammar_uses_case_insensitive_like_and_boolean_bindings(): void
    {
        $grammar = new PostgresGrammar(DB::connection());

        $search = Post::query()
            ->whereLike('title', PortalFormat::likePattern('POLIBAN\\'))
            ->toBase();

        $sql = $grammar->compileSelect($search);

        $this->assertStringContainsString('"title"::text ilike ?', $sql);
        $this->assertStringNotContainsString('like binary', $sql);
        $this->assertSame(['%POLIBAN\\\\%'], $search->getBindings());

        $active = Partner::query()->where('is_active', true)->toBase();

        $this->assertStringContainsString('"is_active" = ?', $grammar->compileSelect($active));
        $this->assertSame([true], $active->getBindings());
    }

    public function test_like_pattern_escapes_backslash_and_wildcards(): void
    {
        $this->assertSame('%POLIBAN\\\\%', PortalFormat::likePattern('POLIBAN\\'));
        $this->assertSame('%50\\%\\_%', PortalFormat::likePattern(' 50%_ '));
    }

    public function test_search_is_case_insensitive_in_admin_and_public_listings(): void
    {
        $admin = User::factory()->admin()->create();

        Partner::factory()->create(['name' => 'PT Teknologi Nusantara']);
        Post::factory()->create([
            'title' => 'Inovasi Vokasi Poliban 2027',
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.partners.index', ['q' => 'TEKNOLOGI']))
            ->assertOk()
            ->assertSee('PT Teknologi Nusantara');

        $this->get(route('berita.index', ['q' => 'INOVASI VOKASI']))
            ->assertOk()
            ->assertSee('Inovasi Vokasi Poliban 2027');

        $this->get(route('internships.index', ['q' => 'TEKNOLOGI']))
            ->assertOk();
    }

    public function test_boolean_input_is_normalized_to_boolean_value(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.partners.store'), [
                'name' => 'PT Nonaktif Uji',
                'field' => 'Energi',
                'description' => 'Mitra dengan status nonaktif.',
                'is_active' => 0,
            ])
            ->assertRedirect(route('admin.partners.index'));

        $partner = Partner::query()->where('slug', 'pt-nonaktif-uji')->firstOrFail();

        $this->assertFalse($partner->is_active);
        $this->assertSame($partner->id, Partner::query()->where('is_active', false)->value('id'));
    }

    public function test_published_post_gets_published_at_so_postgres_order_is_stable(): void
    {
        $admin = User::factory()->admin()->create();
        Post::factory()->create([
            'title' => 'Berita Lama',
            'published_at' => now()->subDays(3),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'title' => 'Berita Baru Tanpa Tanggal',
                'type' => 'berita',
                'category' => 'Akademik',
                'body' => 'Isi berita baru.',
                'is_published' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $newPost = Post::query()->where('slug', 'berita-baru-tanpa-tanggal')->firstOrFail();

        $this->assertNotNull($newPost->published_at);
        $this->assertSame(
            'Berita Baru Tanpa Tanggal',
            Post::query()->where('is_published', true)->orderByDesc('published_at')->value('title'),
        );
    }
}
