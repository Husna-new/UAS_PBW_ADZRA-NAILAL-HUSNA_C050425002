<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\Internship;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\User;
use App\Support\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_can_create_update_and_delete_partner_with_unique_slug(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.partners.store'), [
                'name' => 'PT Mitra Nusantara',
                'slug' => '',
                'field' => 'Teknik & Logistik',
                'description' => 'Kerja sama magang dan sertifikasi kompetensi.',
                'location' => 'Banjarmasin',
                'since_year' => 2022,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.partners.index'))
            ->assertSessionHas('success');

        $partner = Partner::query()->where('slug', 'pt-mitra-nusantara')->firstOrFail();
        $this->assertSame('PT Mitra Nusantara', $partner->name);

        $this->actingAs($admin)
            ->get(route('admin.partners.edit', $partner))
            ->assertOk()
            ->assertSee('PT Mitra Nusantara');

        $this->actingAs($admin)
            ->put(route('admin.partners.update', $partner), [
                'name' => 'PT Mitra Nusantara Sejahtera',
                'slug' => '',
                'field' => 'Teknik & Logistik',
                'description' => 'Perluasan kerja sama magang.',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.partners.index'));

        $this->assertDatabaseHas('partners', [
            'id' => $partner->id,
            'name' => 'PT Mitra Nusantara Sejahtera',
            'slug' => 'pt-mitra-nusantara',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.partners.destroy', $partner))
            ->assertRedirect(route('admin.partners.index'));

        $this->assertDatabaseMissing('partners', ['id' => $partner->id]);
    }

    public function test_duplicate_slug_is_rejected_by_form_request(): void
    {
        Partner::factory()->create(['slug' => 'mitra-terdaftar']);

        $this->actingAs($this->admin())
            ->post(route('admin.partners.store'), [
                'name' => 'Mitra Baru',
                'slug' => 'mitra-terdaftar',
                'field' => 'Energi',
                'description' => 'Deskripsi kerja sama.',
            ])
            ->assertSessionHasErrors('slug');

        $this->assertDatabaseCount('partners', 1);
    }

    public function test_admin_index_supports_where_like_search_and_pagination(): void
    {
        for ($i = 1; $i <= 11; $i++) {
            Partner::factory()->create(['name' => sprintf('PT Alpha Nusantara %02d', $i)]);
        }
        Partner::factory()->create(['name' => 'PT Target Khusus']);

        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.partners.index', ['q' => 'Target']))
            ->assertOk()
            ->assertSee('PT Target Khusus')
            ->assertDontSee('PT Alpha Nusantara 01');

        $this->actingAs($admin)
            ->get(route('admin.partners.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1–10 dari 12 mitra industri')
            ->assertSee('page=2', false);

        $this->actingAs($admin)
            ->get(route('admin.partners.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan 11–12 dari 12 mitra industri');
    }

    public function test_image_upload_uses_configured_disk_and_removes_old_file(): void
    {
        $disk = config('filesystems.upload_disk');
        Storage::fake($disk);

        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.partners.store'), [
                'name' => 'PT Logo Uji',
                'field' => 'Manufaktur',
                'description' => 'Mitra pengujian unggahan logo.',
                'logo' => UploadedFile::fake()->image('logo-pertama.png'),
            ])
            ->assertRedirect(route('admin.partners.index'));

        $partner = Partner::query()->where('slug', 'pt-logo-uji')->firstOrFail();
        $firstPath = $partner->logo;

        $this->assertNotNull($firstPath);
        Storage::disk($disk)->assertExists($firstPath);
        $this->assertSame(Storage::disk($disk)->url($firstPath), Media::url($firstPath));

        $this->actingAs($admin)
            ->put(route('admin.partners.update', $partner), [
                'name' => 'PT Logo Uji',
                'field' => 'Manufaktur',
                'description' => 'Mitra pengujian unggahan logo.',
                'logo' => UploadedFile::fake()->image('logo-kedua.jpg'),
            ])
            ->assertRedirect(route('admin.partners.index'));

        $partner->refresh();
        $secondPath = $partner->logo;

        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk($disk)->assertMissing($firstPath);
        Storage::disk($disk)->assertExists($secondPath);

        $this->actingAs($admin)
            ->delete(route('admin.partners.destroy', $partner))
            ->assertRedirect(route('admin.partners.index'));

        Storage::disk($disk)->assertMissing($secondPath);
    }

    public function test_editor_can_manage_posts_but_is_forbidden_on_other_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.posts.create'))
            ->assertOk();

        $this->actingAs($editor)
            ->post(route('admin.posts.store'), [
                'title' => 'Berita Baru dari Editor',
                'type' => 'berita',
                'category' => 'Kemitraan Industri',
                'excerpt' => 'Ringkasan berita baru.',
                'body' => 'Isi lengkap berita baru.',
                'is_published' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('slug', 'berita-baru-dari-editor')->firstOrFail();
        $this->assertSame($editor->id, $post->author_id);

        $this->actingAs($editor)
            ->put(route('admin.posts.update', $post), [
                'title' => 'Berita Baru Diperbarui',
                'type' => 'berita',
                'category' => 'Kemitraan Industri',
                'body' => 'Isi yang sudah diperbarui.',
                'is_published' => 1,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Berita Baru Diperbarui',
        ]);

        foreach ([
            route('admin.partners.create'),
            route('admin.internships.create'),
            route('admin.users.create'),
            route('admin.hero-slides.create'),
        ] as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }

        $this->actingAs($editor)
            ->post(route('admin.partners.store'), [
                'name' => 'Mitra Ilegal',
                'field' => 'Energi',
                'description' => 'Tidak boleh dibuat editor.',
            ])
            ->assertForbidden();
    }

    public function test_admin_created_content_appears_on_public_pages(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.partners.store'), [
                'name' => 'PT Mitra Publik Uji',
                'field' => 'Otomasi',
                'description' => 'Mitra hasil CRUD admin.',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $partner = Partner::query()->where('slug', 'pt-mitra-publik-uji')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.internships.store'), [
                'partner_id' => $partner->id,
                'title' => 'Magang Otomasi Publik',
                'location' => 'Banjarmasin',
                'quota' => 4,
                'deadline' => '2027-03-01',
                'status' => 'Dibuka',
                'description' => 'Posisi magang hasil CRUD admin.',
                'requirements' => "Mahasiswa aktif\nMampu membaca diagram",
                'benefits' => "Uang saku\nSertifikat",
                'contact_email' => 'magang@poliban.ac.id',
                'apply_url' => 'mailto:magang@poliban.ac.id',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $internship = Internship::query()->where('slug', 'magang-otomasi-publik')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'title' => 'Pengumuman Hasil CRUD Admin',
                'type' => 'pengumuman',
                'category' => 'Pengumuman',
                'body' => 'Informasi resmi yang baru diterbitkan.',
                'is_published' => 1,
            ])
            ->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('PT Mitra Publik Uji')
            ->assertSee('Magang Otomasi Publik')
            ->assertSee('Pengumuman Hasil CRUD Admin');

        $this->get('/partners')->assertOk()->assertSee('PT Mitra Publik Uji');
        $this->get('/internships/'.$internship->slug)
            ->assertOk()
            ->assertSee('Mampu membaca diagram');

        $post = Post::query()->where('slug', 'pengumuman-hasil-crud-admin')->firstOrFail();
        $this->get('/berita/'.$post->slug)->assertOk()->assertSee('Informasi resmi yang baru diterbitkan.');
    }

    public function test_form_requests_reject_invalid_input_and_parse_list_fields(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), ['title' => 'Berita Tidak Lengkap'])
            ->assertSessionHasErrors(['type', 'body']);

        $this->actingAs($admin)
            ->post(route('admin.internships.store'), [
                'partner_id' => 999999,
                'title' => 'Magang Mitra Tidak Ada',
                'location' => 'Banjarmasin',
                'quota' => 2,
                'deadline' => '2027-02-01',
                'status' => 'Dibuka',
                'description' => 'Deskripsi magang.',
            ])
            ->assertSessionHasErrors('partner_id');

        $partner = Partner::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.internships.store'), [
                'partner_id' => $partner->id,
                'title' => 'Magang Parsing Persyaratan',
                'location' => 'Banjarmasin',
                'quota' => 3,
                'deadline' => '2027-02-01',
                'status' => 'Segera Ditutup',
                'description' => 'Deskripsi magang.',
                'requirements' => "Syarat satu\nSyarat dua\n",
                'benefits' => "Manfaat satu\nManfaat dua",
            ])
            ->assertRedirect();

        $internship = Internship::query()->where('slug', 'magang-parsing-persyaratan')->firstOrFail();
        $this->assertSame(['Syarat satu', 'Syarat dua'], $internship->requirements);
        $this->assertSame(['Manfaat satu', 'Manfaat dua'], $internship->benefits);
    }

    public function test_user_crud_hashes_password_and_protects_last_admin(): void
    {
        $admin = $this->admin();
        $plain = Str::random(14);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Baru',
                'email' => 'editor-baru@poliban.test',
                'role' => User::ROLE_EDITOR,
                'password' => $plain,
                'password_confirmation' => $plain,
            ])
            ->assertRedirect(route('admin.users.index'));

        $editor = User::query()->where('email', 'editor-baru@poliban.test')->firstOrFail();
        $this->assertTrue(Hash::check($plain, $editor->password));

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => User::ROLE_EDITOR,
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }

    public function test_complex_fields_parse_hero_slide_stats_and_page_meta_json(): void
    {
        Storage::fake(config('filesystems.upload_disk'));

        $this->actingAs($this->admin())
            ->post(route('admin.hero-slides.store'), [
                'eyebrow' => 'Sorotan',
                'title' => 'Slide Uji Statistik',
                'description' => 'Deskripsi slide.',
                'image' => UploadedFile::fake()->image('hero.png'),
                'stats' => "120|Mitra Aktif\n85+|Kuota Magang",
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.hero-slides.index'));

        $slide = HeroSlide::query()->where('title', 'Slide Uji Statistik')->firstOrFail();
        $this->assertSame([
            ['value' => '120', 'label' => 'Mitra Aktif'],
            ['value' => '85+', 'label' => 'Kuota Magang'],
        ], $slide->stats);

        $this->actingAs($this->admin())
            ->post(route('admin.pages.store'), [
                'title' => 'Halaman Uji Metadata',
                'body' => 'Isi halaman uji.',
                'meta' => '{"facts":[{"label":"Tahun","value":"1987"}]}',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.pages.index'));

        $page = Page::query()->where('slug', 'halaman-uji-metadata')->firstOrFail();
        $this->assertSame(['facts' => [['label' => 'Tahun', 'value' => '1987']]], $page->meta);

        $this->actingAs($this->admin())
            ->post(route('admin.pages.store'), [
                'title' => 'Halaman Uji Meta Kosong',
                'body' => 'Isi halaman tanpa metadata.',
                'meta' => '',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.pages.index'));

        $this->assertDatabaseHas('pages', ['slug' => 'halaman-uji-meta-kosong', 'meta' => null]);
    }
}
