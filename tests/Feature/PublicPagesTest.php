<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_all_public_pages_return_ok(): void
    {
        foreach ([
            '/',
            '/profil',
            '/program-studi',
            '/fasilitas',
            '/berita',
            '/partners',
            '/internships',
        ] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_home_page_shows_partners_and_internship_summary(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Lowongan Magang &amp; Mitra Industri', false)
            ->assertSee('Teknisi Pemeliharaan Alat Berat')
            ->assertSee('PT Adaro Indonesia Tbk')
            ->assertSee('Direktori Mitra');
    }

    public function test_news_listing_supports_search_and_pagination(): void
    {
        $this->get('/berita')
            ->assertOk()
            ->assertSee('Poliban Teken MoU Magang Bersertifikat')
            ->assertSee('page=2', false);

        $this->get('/berita?q=Juara')
            ->assertOk()
            ->assertSee('Tim Otomasi Poliban Raih Juara I Kontes Vokasi Nasional 2026')
            ->assertDontSee('Job Fair &amp; Campus Hiring Poliban Hadirkan 28 Perusahaan Mitra', false);

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Menampilkan 5–5 dari 5 berita');
    }

    public function test_news_detail_uses_slug_and_returns_404_for_unknown_slug(): void
    {
        $this->get('/berita/poliban-teken-mou-magang-bersertifikat-14-perusahaan-energi')
            ->assertOk()
            ->assertSee('Penyelarasan Kurikulum dan Konversi SKS')
            ->assertSee('Berita Terkait');

        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_internship_listing_supports_filters_and_detail_page(): void
    {
        $this->get('/internships')
            ->assertOk()
            ->assertSee('Junior Network &amp; Cloud Engineer', false);

        $this->get('/internships?status=Dibuka')
            ->assertOk()
            ->assertSee('Analis Operasional &amp; Perbankan', false)
            ->assertDontSee('Junior Network &amp; Cloud Engineer', false);

        $this->get('/internships/teknisi-pemeliharaan-alat-berat')
            ->assertOk()
            ->assertSee('Persyaratan')
            ->assertSee('magang@poliban.ac.id');

        $this->get('/internships/posisi-tidak-ada')->assertNotFound();
    }

    public function test_partner_directory_shows_partner_cards(): void
    {
        $this->get('/partners')
            ->assertOk()
            ->assertSee('PT Telkom Indonesia (Persero) Tbk')
            ->assertSee('12 kuota magang aktif');
    }
}
