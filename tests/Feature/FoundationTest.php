<?php

namespace Tests\Feature;

use App\Support\SafeUrl;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    public function test_bilingual_home_pages_render_with_security_headers(): void
    {
        Http::fake([
            '*' => Http::response(['data' => []], 200),
        ]);

        $idResponse = $this->get('/id');
        $idResponse->assertStatus(200)
            ->assertSee('Kemahasiswaan, Alumni &amp; Kerja Sama', false)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $enResponse = $this->get('/en');
        $enResponse->assertStatus(200)
            ->assertSee('Student Affairs, Alumni &amp; Collaboration', false);

        $this->get('/id/about')
            ->assertStatus(200)
            ->assertSee('Kemahasiswaan, Alumni, Kolaborasi (SAAC).')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/en/about')
            ->assertStatus(200)
            ->assertSee('Student Affairs, Alumni, Collaboration (SAAC).');

        $this->get('/id/attributes')
            ->assertStatus(200)
            ->assertSee('Atribut Universitas Nusa Putra (UNsP)')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/en/attributes')
            ->assertStatus(200)
            ->assertSee('Nusa Putra University (UNsP) Attributes');

        $this->get('/id/guidelines')
            ->assertStatus(200)
            ->assertSee('Pedoman Kemahasiswaan')
            ->assertSee('PANDUAN-MABIM-PRODI.pdf')
            ->assertSee('PERATURAN-REKTOR-ORMAWA.pdf')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/en/guidelines')
            ->assertStatus(200)
            ->assertSee('Student Affairs Guidelines');
    }

    public function test_robots_txt_disallows_editorial_and_auth_routes(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200)
            ->assertSee('Disallow: /editorial/')
            ->assertSee('Disallow: /login');
    }

    public function test_portal_url_helper_resolves_ecosystem_urls(): void
    {
        config(['portals.main' => 'https://nusaputra.ac.id']);
        config(['portals.student' => '/']);

        $this->assertSame('https://nusaputra.ac.id/about', portal_url('main', 'about'));
        $this->assertSame('/scholarships', portal_url('student', 'scholarships'));
    }

    public function test_safe_url_blocks_xss_schemes(): void
    {
        $this->assertNull(SafeUrl::sanitize('javascript:alert(1)'));
        $this->assertNull(SafeUrl::sanitize('data:text/html,<script>alert(1)</script>'));
        $this->assertSame('https://nusaputra.ac.id/news', SafeUrl::sanitize('https://nusaputra.ac.id/news'));
        $this->assertSame('/id/news', SafeUrl::sanitize('/id/news'));
    }
}
