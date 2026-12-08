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
            ->assertSee('Himpunan Mahasiswa (HIMA)')
            ->assertSee('HMTI')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $enResponse = $this->get('/en');
        $enResponse->assertStatus(200)
            ->assertSee('Student Affairs, Alumni &amp; Collaboration', false)
            ->assertSee('Student Associations (HIMA)');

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

    public function test_news_page_renders_live_api_articles(): void
    {
        config(['portals.media' => 'https://media.nusaputra.ac.id']);

        $scauArticles = collect(range(1, 9))->map(fn (int $index) => [
            'id' => 100 + $index,
            'title' => "Kegiatan Kreativitas SCAU #{$index}",
            'url' => "https://media.nusaputra.ac.id/news/kegiatan-scau-{$index}",
            'excerpt' => 'Program pembinaan minat bakat bersama SCAU.',
            'category' => 'SCAU',
            'published_at_formatted' => '01 Dec 2026',
            'read_time' => '3 menit baca',
            'byline' => 'SCAU',
        ])->all();

        Http::fake(function ($request) use ($scauArticles) {
            $dept = $request['department'] ?? null;
            $category = strtolower((string) ($request['category'] ?? ''));

            if (in_array($category, ['prestasi', 'achievements', 'achievement', 'announcements', 'pengumuman'], true)) {
                return Http::response(['data' => []], 200);
            }

            if (in_array($dept, ['student-cerativity-and-activity-unit', 'student-creativity-and-activity-unit', 'scau'], true)
                || ($request['author'] ?? null) === 'SCAU'
                || in_array($category, ['scau', 'student-creativity-and-activity-unit'], true)) {
                return Http::response(['data' => $scauArticles], 200);
            }

            return Http::response([
                'data' => [
                    [
                        'id' => 1,
                        'title' => 'Berita Terbaru Prestasi Mahasiswa Nusa Putra',
                        'url' => 'https://media.nusaputra.ac.id/news/berita-terbaru-prestasi',
                        'excerpt' => 'Liputan terbaru capaian mahasiswa Universitas Nusa Putra.',
                        'category' => 'Kemahasiswaan',
                        'published_at_formatted' => '02 Dec 2026',
                        'read_time' => '2 menit baca',
                        'byline' => 'SAAC',
                    ],
                ],
            ], 200);
        });

        $this->get('/id/news')
            ->assertStatus(200)
            ->assertSee('Berita Terbaru')
            ->assertSee('Berita Terbaru Prestasi Mahasiswa Nusa Putra')
            ->assertSee('Semua ORMAWA')
            ->assertSee('Cari ORMAWA / HIMA / UKM...')
            ->assertSee('Arsip Berita Kemahasiswaan')
            ->assertSee('Kegiatan Kreativitas SCAU #1')
            ->assertSee('Kegiatan Kreativitas SCAU #8')
            ->assertSee('Menampilkan')
            ->assertDontSee('Kegiatan Kreativitas SCAU #9')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/id/news?ormawa=hme')
            ->assertStatus(200)
            ->assertDontSee('student.brand.')
            ->assertSee('Kemahasiswaan, Alumni &amp; Kerja Sama - Little Step for Wide Vision</title>', false)
            ->assertSee('Himpunan Mahasiswa')
            ->assertSee('Berita HME — Himpunan Mahasiswa Elektro')
            ->assertDontSee('Arsip Berita Kemahasiswaan')
            ->assertDontSee('Berita Terbaru');

        $this->get('/id/news?q=kegiatan')
            ->assertStatus(200)
            ->assertDontSee('Berita Terbaru');

        $this->get('/id/news?page=2')
            ->assertStatus(200)
            ->assertSee('Kegiatan Kreativitas SCAU #9')
            ->assertDontSee('Kegiatan Kreativitas SCAU #1');

        $this->get('/en/news')
            ->assertStatus(200)
            ->assertSee('Latest News')
            ->assertSee('All ORMAWA')
            ->assertSee('Search ORMAWA / HIMA / UKM...')
            ->assertSee('Student Affairs News Archive');
    }

    public function test_achievements_page_renders_prestasi_articles_with_ormawa_filter_and_pagination(): void
    {
        config(['portals.media' => 'https://media.nusaputra.ac.id']);

        $prestasiArticles = collect(range(1, 9))->map(fn (int $index) => [
            'id' => 400 + $index,
            'title' => "Juara Nasional Mahasiswa #{$index}",
            'url' => "https://media.nusaputra.ac.id/news/juara-nasional-{$index}",
            'excerpt' => 'Capaian gemilang mahasiswa Universitas Nusa Putra di tingkat nasional.',
            'category' => 'Flash News',
            'published_at_formatted' => '05 Dec 2026',
            'byline' => 'Student Cerativity and Activity Unit',
        ])->all();

        Http::fake(function ($request) use ($prestasiArticles) {
            $dept = strtolower((string) ($request['department'] ?? ''));
            $category = strtolower((string) ($request['category'] ?? ''));

            if (in_array($category, ['prestasi', 'achievements', 'achievement'], true)
                && in_array($dept, ['student-cerativity-and-activity-unit', 'student-creativity-and-activity-unit', 'scau'], true)) {
                return Http::response(['data' => $prestasiArticles], 200);
            }

            if ($dept === 'hme' && in_array($category, ['prestasi', 'achievements', 'achievement'], true)) {
                return Http::response([
                    'data' => [
                        [
                            'id' => 499,
                            'title' => 'Juara 1 Robotika Nasional HME',
                            'url' => 'https://media.nusaputra.ac.id/news/juara-robotika-hme',
                            'category' => 'Prestasi',
                            'published_at_formatted' => '06 Dec 2026',
                            'byline' => 'HME',
                        ],
                    ],
                ], 200);
            }

            return Http::response(['data' => []], 200);
        });

        $this->get('/id/achievements')
            ->assertStatus(200)
            ->assertSee('Prestasi Mahasiswa')
            ->assertSee('Arsip Prestasi Mahasiswa')
            ->assertSee('Semua ORMAWA')
            ->assertSee('Juara Nasional Mahasiswa #1')
            ->assertSee('Juara Nasional Mahasiswa #8')
            ->assertDontSee('Juara Nasional Mahasiswa #9')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/id/achievements?ormawa=hme')
            ->assertStatus(200)
            ->assertSee('Prestasi HME — Himpunan Mahasiswa Elektro')
            ->assertSee('Juara 1 Robotika Nasional HME')
            ->assertDontSee('Arsip Prestasi Mahasiswa');

        $this->get('/id/achievements?page=2')
            ->assertStatus(200)
            ->assertSee('Juara Nasional Mahasiswa #9')
            ->assertDontSee('Juara Nasional Mahasiswa #1');

        $this->get('/en/achievements')
            ->assertStatus(200)
            ->assertSee('Student Achievements')
            ->assertSee('Student Achievements Archive')
            ->assertSee('All ORMAWA');
    }

    public function test_announcements_page_filters_pengumuman_and_scau_with_pagination(): void
    {
        config(['portals.media' => 'https://media.nusaputra.ac.id']);

        $scauAnnouncements = collect(range(1, 9))->map(fn (int $index) => [
            'id' => 200 + $index,
            'title' => "Pengumuman Resmi SCAU #{$index}",
            'url' => "https://media.nusaputra.ac.id/news/pengumuman-scau-{$index}",
            'excerpt' => 'Pengumuman resmi kegiatan mahasiswa di bawah unit SCAU.',
            'category' => 'Pengumuman',
            'published_at_formatted' => '02 Dec 2026',
            'byline' => 'SCAU',
        ])->all();

        Http::fake(function ($request) use ($scauAnnouncements) {
            $category = $request['category'] ?? null;
            $author = $request['author'] ?? null;
            $department = $request['department'] ?? null;

            if (in_array($category, ['announcements', 'pengumuman'], true)
                && ($author === 'SCAU' || in_array($department, ['student-cerativity-and-activity-unit', 'student-creativity-and-activity-unit', 'scau'], true))) {
                return Http::response(['data' => $scauAnnouncements], 200);
            }

            return Http::response([
                'data' => [
                    [
                        'id' => 999,
                        'title' => 'Berita Umum Non-Pengumuman',
                        'url' => 'https://media.nusaputra.ac.id/news/berita-umum',
                        'category' => 'Artikel',
                    ],
                ],
            ], 200);
        });

        $this->get('/id/announcements')
            ->assertStatus(200)
            ->assertSee('Daftar Pengumuman Resmi')
            ->assertSee('Semua ORMAWA')
            ->assertSee('Pengumuman Resmi SCAU #1')
            ->assertSee('Pengumuman Resmi SCAU #8')
            ->assertDontSee('Pengumuman Resmi SCAU #9')
            ->assertDontSee('Berita Umum Non-Pengumuman')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/id/announcements?ormawa=hme')
            ->assertStatus(200)
            ->assertDontSee('student.brand.')
            ->assertSee('Kemahasiswaan, Alumni &amp; Kerja Sama - Little Step for Wide Vision</title>', false)
            ->assertSee('Pengumuman HME — Himpunan Mahasiswa Elektro')
            ->assertDontSee('Daftar Pengumuman Resmi');

        $this->get('/id/announcements?page=2')
            ->assertStatus(200)
            ->assertSee('Pengumuman Resmi SCAU #9')
            ->assertDontSee('Pengumuman Resmi SCAU #1');

        $this->get('/en/announcements')
            ->assertStatus(200)
            ->assertSee('All ORMAWA')
            ->assertSee('Official Student Announcements')
            ->assertDontSee('SCAU Announcements');
    }

    public function test_events_page_filters_scau_category_with_pagination(): void
    {
        config(['portals.event' => 'https://event.nusaputra.ac.id']);

        $scauEvents = collect(range(1, 9))->map(fn (int $index) => [
            'id' => 300 + $index,
            'title' => "Agenda Kegiatan SCAU #{$index}",
            'url' => "https://event.nusaputra.ac.id/events/agenda-scau-{$index}",
            'excerpt' => 'Pelatihan kepemimpinan dan kreativitas mahasiswa SCAU.',
            'category' => 'SCAU',
            'department_code' => 'SCAU',
            'event_date_formatted' => '15 Dec 2026',
            'event_time' => '09:00 WIB',
            'location' => 'Auditorium Universitas Nusa Putra',
            'is_upcoming' => true,
        ])->all();

        Http::fake([
            '*/api/v1/events*department=SCAU*' => Http::response([
                'data' => $scauEvents,
            ], 200),
            '*/api/v1/events*' => Http::response([
                'data' => [
                    [
                        'id' => 998,
                        'title' => 'Simposium Non-SCAU',
                        'url' => 'https://event.nusaputra.ac.id/events/non-scau',
                        'category' => 'Symposium',
                    ],
                ],
            ], 200),
        ]);

        $this->get('/id/events')
            ->assertStatus(200)
            ->assertSee('Jadwal Kegiatan Mahasiswa')
            ->assertSee('Semua ORMAWA')
            ->assertSee('Agenda Kegiatan SCAU #1')
            ->assertSee('Agenda Kegiatan SCAU #8')
            ->assertDontSee('Agenda Kegiatan SCAU #9')
            ->assertDontSee('Simposium Non-SCAU')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/id/events?ormawa=hme')
            ->assertStatus(200)
            ->assertDontSee('student.brand.')
            ->assertSee('Kemahasiswaan, Alumni &amp; Kerja Sama - Little Step for Wide Vision</title>', false)
            ->assertSee('Kalender Kegiatan HME — Himpunan Mahasiswa Elektro')
            ->assertDontSee('Jadwal Kegiatan Mahasiswa');

        $this->get('/id/events?page=2')
            ->assertStatus(200)
            ->assertSee('Agenda Kegiatan SCAU #9')
            ->assertDontSee('Agenda Kegiatan SCAU #1');

        $this->get('/en/events')
            ->assertStatus(200)
            ->assertSee('All ORMAWA')
            ->assertSee('Student Events Calendar')
            ->assertDontSee('SCAU Events Calendar')
            ->assertDontSee('SCAU Activities');
    }

    public function test_scau_unit_page_renders_editorial_sections_and_live_feeds(): void
    {
        config([
            'portals.media' => 'https://media.nusaputra.ac.id',
            'portals.event' => 'https://event.nusaputra.ac.id',
        ]);

        Http::fake([
            '*/api/v1/news*' => Http::response([
                'data' => [
                    [
                        'id' => 401,
                        'title' => 'Berita Pembinaan ORMAWA SCAU',
                        'url' => 'https://media.nusaputra.ac.id/news/pembinaan-ormawa-scau',
                        'category' => 'SCAU',
                        'published_at_formatted' => '02 Dec 2026',
                    ],
                ],
            ], 200),
            '*/api/v1/events*' => Http::response([
                'data' => [
                    [
                        'id' => 402,
                        'title' => 'Workshop Kepemimpinan LKMM SCAU',
                        'url' => 'https://event.nusaputra.ac.id/events/lkmm-scau',
                        'event_date_formatted' => '20 Dec 2026',
                        'location' => 'Auditorium Universitas Nusa Putra',
                    ],
                ],
            ], 200),
        ]);

        $this->get('/id/units/scau')
            ->assertStatus(200)
            ->assertSee('Student Creativity and Activity Unit (SCAU)')
            ->assertSee('Tanggung Jawab &amp; Tata Kelola SCAU', false)
            ->assertSee('Struktur Organisasi Kemahasiswaan')
            ->assertSee('Badan Eksekutif Mahasiswa (BEM)')
            ->assertSee('Himpunan Mahasiswa Sipil (HMS)')
            ->assertSee('Resimen Mahasiswa (MENWA)')
            ->assertSee('Berita Pembinaan ORMAWA SCAU')
            ->assertSee('Workshop Kepemimpinan LKMM SCAU')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/en/units/scau')
            ->assertStatus(200)
            ->assertSee('Integrated Student Creativity &amp; Organization Development', false)
            ->assertSee('Student Organization Structure')
            ->assertSee('Student Activity Units (UKM)');
    }

    public function test_csu_unit_page_renders_editorial_sections(): void
    {
        config([
            'portals.media' => 'https://media.nusaputra.ac.id',
            'portals.event' => 'https://event.nusaputra.ac.id',
            'portals.karir' => 'https://karir.nusaputra.ac.id',
        ]);

        Http::fake([
            '*/api/v1/news*' => Http::response([
                'data' => [
                    [
                        'id' => 501,
                        'title' => 'Campus Hiring & Job Fair Universitas Nusa Putra',
                        'url' => 'https://media.nusaputra.ac.id/news/job-fair-csu',
                        'category' => 'CSU',
                        'published_at_formatted' => '02 Dec 2026',
                    ],
                ],
            ], 200),
            '*/api/v1/events*' => Http::response([
                'data' => [
                    [
                        'id' => 502,
                        'title' => 'Career Preparation & Internship Briefing CSU',
                        'url' => 'https://event.nusaputra.ac.id/events/career-prep-csu',
                        'event_date_formatted' => '22 Dec 2026',
                        'location' => 'Gedung B Universitas Nusa Putra',
                    ],
                ],
            ], 200),
        ]);

        $this->get('/id/units/csu')
            ->assertStatus(200)
            ->assertSee('Career Service Unit (CSU)')
            ->assertSee('Ruang Lingkup Pekerjaan CSU')
            ->assertSee('Jalur Internship (Internship Track)')
            ->assertSee('Internship Dalam Negeri')
            ->assertSee('Praktek Kerja Lapangan (PKL)')
            ->assertSee('karir@nusaputra.ac.id')
            ->assertSee('Campus Hiring &amp; Job Fair Universitas Nusa Putra', false)
            ->assertSee('Career Preparation &amp; Internship Briefing CSU', false)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/en/units/csu')
            ->assertStatus(200)
            ->assertSee('Bridging Campus Talent with Global Industry')
            ->assertSee('Core Programs: Internship &amp; Field Work Practice', false)
            ->assertSee('CSU Scope of Work');
    }

    public function test_aru_unit_page_renders_editorial_sections(): void
    {
        config([
            'portals.media' => 'https://media.nusaputra.ac.id',
            'portals.event' => 'https://event.nusaputra.ac.id',
        ]);

        Http::fake([
            '*/api/v1/news*' => Http::response([
                'data' => [
                    [
                        'id' => 601,
                        'title' => 'Temu Alumni & Jejaring Karier ARU',
                        'url' => 'https://media.nusaputra.ac.id/news/temu-alumni-aru',
                        'category' => 'ARU',
                        'published_at_formatted' => '02 Dec 2026',
                    ],
                ],
            ], 200),
            '*/api/v1/events*' => Http::response([
                'data' => [
                    [
                        'id' => 602,
                        'title' => 'Homecoming Alumni Universitas Nusa Putra',
                        'url' => 'https://event.nusaputra.ac.id/events/homecoming-aru',
                        'event_date_formatted' => '28 Dec 2026',
                        'location' => 'Auditorium Universitas Nusa Putra',
                    ],
                ],
            ], 200),
        ]);

        $this->get('/id/units/aru')
            ->assertStatus(200)
            ->assertSee('Alumni Relation Unit (ARU)')
            ->assertSee('Tracer Study Universitas Nusa Putra')
            ->assertSee('Isi Tracer Study')
            ->assertSee('Ruang Lingkup Pekerjaan ARU')
            ->assertSee('Temu Alumni &amp; Jejaring Karier ARU', false)
            ->assertSee('Homecoming Alumni Universitas Nusa Putra')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/en/units/aru')
            ->assertStatus(200)
            ->assertSee('Nusa Putra University Tracer Study')
            ->assertSee('ARU Scope of Work');
    }

    public function test_icu_unit_page_renders_editorial_sections_and_partners(): void
    {
        config([
            'portals.media' => 'https://media.nusaputra.ac.id',
            'portals.event' => 'https://event.nusaputra.ac.id',
        ]);

        Http::fake([
            '*/api/v1/news*' => Http::response([
                'data' => [
                    [
                        'id' => 701,
                        'title' => 'Penandatanganan MoU Strategis ICU',
                        'url' => 'https://media.nusaputra.ac.id/news/mou-strategis-icu',
                        'category' => 'ICU',
                        'published_at_formatted' => '02 Dec 2026',
                    ],
                ],
            ], 200),
            '*/api/v1/events*' => Http::response([
                'data' => [
                    [
                        'id' => 702,
                        'title' => 'Forum Kemitraan Industri ICU',
                        'url' => 'https://event.nusaputra.ac.id/events/forum-kemitraan-icu',
                        'event_date_formatted' => '30 Dec 2026',
                        'location' => 'Universitas Nusa Putra',
                    ],
                ],
            ], 200),
        ]);

        $this->get('/id/units/icu')
            ->assertStatus(200)
            ->assertSee('Institution Collaboration Unit (ICU)')
            ->assertSee('Ruang Lingkup Pekerjaan ICU')
            ->assertSee('Laporan Kerma Universitas Nusa Putra')
            ->assertSee('Laporan Kerma Kemdiktisaintek')
            ->assertSee('Mitra Kerja Sama Institusi &amp; Industri', false)
            ->assertSee('algohub.com')
            ->assertSee('Penandatanganan MoU Strategis ICU')
            ->assertSee('Forum Kemitraan Industri ICU')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/id/units/icu?q=binus')
            ->assertStatus(200)
            ->assertSee('binus.ac.id')
            ->assertDontSee('algohub.com');

        $this->get('/en/units/icu')
            ->assertStatus(200)
            ->assertSee('ICU Scope of Work')
            ->assertSee('Institutional &amp; Industry Partners', false);
    }

    public function test_scu_unit_page_renders_counseling_guide_and_platforms(): void
    {
        $this->get('/id/units/scu')
            ->assertStatus(200)
            ->assertSee('Student Counseling Unit (SCU)')
            ->assertSee('Saat Kondisi Bagaimana Saya Menggunakan Layanan SCU?')
            ->assertSee('Pendaftaran Student Counseling Unit')
            ->assertSee('Sosial Media SCU (@scu_unsp)')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/en/units/scu')
            ->assertStatus(200)
            ->assertSee('When Should I Use SCU Services?')
            ->assertSee('Student Counseling Unit Registration');
    }

    public function test_eu_unit_page_renders_incubator_neu_and_scope(): void
    {
        $this->get('/id/units/eu')
            ->assertStatus(200)
            ->assertSee('Entrepreneurship Unit (EU)')
            ->assertSee('Program Pembinaan Mahasiswa Wirausaha (P2MW)')
            ->assertSee('Nusa Putra Entrepreneur Universe (NEU)')
            ->assertSee('Ruang Lingkup Pekerjaan EU')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/en/units/eu')
            ->assertStatus(200)
            ->assertSee('Business Incubation &amp; Venture Programs', false)
            ->assertSee('EU Scope of Work');
    }

    public function test_event_api_filters_by_department_not_category(): void
    {
        config(['portals.event' => 'https://event.nusaputra.ac.id']);

        Http::fake(function ($request) {
            $department = (string) ($request['department'] ?? '');

            $titles = [
                'SCAU' => 'Agenda SCAU Departemen',
                'HME' => 'Agenda HME Departemen',
                'UKM-MENWA' => 'Agenda MENWA Departemen',
            ];

            if (isset($titles[$department]) && ! isset($request['category'])) {
                return Http::response(['data' => [[
                    'id' => crc32($department),
                    'title' => $titles[$department],
                    'url' => 'https://event.nusaputra.ac.id/events/'.strtolower($department),
                    'event_date' => '2026-12-20',
                    'event_date_formatted' => '20 Des 2026',
                    'location' => 'Universitas Nusa Putra',
                    'is_upcoming' => true,
                ]]], 200);
            }

            return Http::response(['data' => []], 200);
        });

        $this->get('/id')->assertStatus(200)->assertSee('Agenda SCAU Departemen');
        $this->get('/id/events')->assertStatus(200)->assertSee('Agenda SCAU Departemen');
        $this->get('/id/units/scau')->assertStatus(200)->assertSee('Agenda SCAU Departemen');

        $this->get('/id/ormawa/hme')
            ->assertStatus(200)
            ->assertSee('Agenda HME Departemen')
            ->assertDontSee('Agenda MENWA Departemen');

        $this->get('/id/ormawa/menwa')
            ->assertStatus(200)
            ->assertSee('Agenda MENWA Departemen')
            ->assertDontSee('Agenda HME Departemen');

        $this->get('/id/events?ormawa=menwa')
            ->assertStatus(200)
            ->assertSee('Agenda MENWA Departemen')
            ->assertDontSee('Agenda SCAU Departemen');

        Http::assertNotSent(fn ($request) => str_contains($request->url(), '/api/v1/events')
            && isset($request['category']));
    }

    public function test_ormawa_detail_page_renders_hme_and_404_for_unknown_slug(): void
    {
        config([
            'portals.media' => 'https://media.nusaputra.ac.id',
            'portals.event' => 'https://event.nusaputra.ac.id',
        ]);

        Http::fake(function ($request) {
            $dept = strtolower((string) ($request['department'] ?? ''));
            $category = strtolower((string) ($request['category'] ?? ''));

            if ($dept === 'hme' && in_array($category, ['announcements', 'pengumuman'], true) && str_contains($request->url(), '/api/v1/news')) {
                return Http::response([
                    'data' => [
                        [
                            'id' => 803,
                            'title' => 'Pengumuman Open Recruitment Pengurus HME',
                            'url' => 'https://media.nusaputra.ac.id/news/oprec-hme',
                            'category' => 'Pengumuman',
                            'published_at_formatted' => '02 Dec 2026',
                        ],
                    ],
                ], 200);
            }

            if ($dept === 'hme' && str_contains($request->url(), '/api/v1/news')) {
                return Http::response([
                    'data' => [
                        [
                            'id' => 801,
                            'title' => 'Inovasi Robotik HME Nusa Putra',
                            'url' => 'https://media.nusaputra.ac.id/news/inovasi-hme',
                            'category' => 'Flash News',
                            'published_at_formatted' => '03 Dec 2026',
                        ],
                    ],
                ], 200);
            }

            if ($dept === 'hme' && str_contains($request->url(), '/api/v1/events')) {
                return Http::response([
                    'data' => [
                        [
                            'id' => 802,
                            'title' => 'Seminar Nasional Teknik Elektro HME',
                            'url' => 'https://event.nusaputra.ac.id/events/seminar-hme',
                            'event_date_formatted' => '20 Dec 2026',
                            'location' => 'Auditorium UNsP',
                        ],
                    ],
                ], 200);
            }

            return Http::response(['data' => []], 200);
        });

        $this->get('/id/ormawa/hme')
            ->assertStatus(200)
            ->assertSee('Himpunan Mahasiswa Elektro (HME)')
            ->assertSee('Tentang Organisasi')
            ->assertSee('Visi')
            ->assertSee('Misi')
            ->assertSee('Agenda &amp; Rencana Kerja', false)
            ->assertSee('Pengumuman Resmi')
            ->assertSee('Pengumuman Open Recruitment Pengurus HME')
            ->assertSee('announcements?ormawa=hme')
            ->assertSee('Berita &amp; Agenda', false)
            ->assertDontSee('Warta &amp; Kegiatan SCAU', false)
            ->assertSee('Susunan Bidang &amp; Departemen', false)
            ->assertSee('Inovasi Robotik HME Nusa Putra')
            ->assertSee('Seminar Nasional Teknik Elektro HME')
            ->assertSee('news?ormawa=hme')
            ->assertSee('events?ormawa=hme')
            ->assertSee('Elektro Jaya Elektro Jaya')
            ->assertSee('LED (LEADERSHIP OF ELECTRICAL DEDICATION)')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->get('/en/ormawa/hme')
            ->assertStatus(200)
            ->assertSee('Electrical Engineering Student Association (HME)')
            ->assertSee('About the Organization')
            ->assertSee('Vision')
            ->assertSee('Mission')
            ->assertSee('Organizational Work Plan')
            ->assertSee('Official Announcements')
            ->assertSee('All Announcements')
            ->assertSee('News &amp; Events', false)
            ->assertDontSee('SCAU News &amp; Events', false)
            ->assertSee('Boards &amp; Departments', false)
            ->assertSee('Being Compiled');

        $this->get('/id/ormawa/bem')
            ->assertStatus(200)
            ->assertSee('Badan Eksekutif Mahasiswa (BEM)')
            ->assertDontSee('Inovasi Robotik HME Nusa Putra')
            ->assertSee('Coming Soon — Data untuk bagian ini sedang disiapkan.');

        $this->get('/id/ormawa/unknown-org')
            ->assertStatus(404);
    }

    public function test_ormawa_detail_page_renders_hmsi_profile_from_config(): void
    {
        Http::fake(fn () => Http::response(['data' => []], 200));

        $this->get('/id/ormawa/hmsi')
            ->assertStatus(200)
            ->assertSee('Himpunan Mahasiswa Sistem Informasi (HMSI)')
            ->assertSee('NEVER GIVE UP AND STAY STRONG!!!')
            ->assertSee('HMSI merupakan wadah pemersatu bagi pengembang intelektual')
            ->assertSee('laboratorium pengembangan diri yang semakin progresif')
            ->assertSee('Mengembangkan HMSI sebagai ruang kreasi, inovasi, dan aktualisasi diri bagi setiap anggotanya.')
            ->assertSee('Dies Natalis HMSI')
            ->assertSee('Kunjungan Wisata Industri')
            ->assertSee('Terlaksana')
            ->assertSee('<meta name="description" content="HMSI merupakan wadah pemersatu', false);

        $this->get('/en/ormawa/hmsi')
            ->assertStatus(200)
            ->assertSee('Information Systems Student Association (HMSI)')
            ->assertSee('HMSI is a unifying forum for intellectual development')
            ->assertSee('self-development laboratory')
            ->assertSee('Industrial Visit')
            ->assertSee('Completed');

        $this->get('/id/ormawa/hme')
            ->assertStatus(200)
            ->assertDontSee('HMSI merupakan wadah pemersatu')
            ->assertSee('Coming Soon — Data untuk bagian ini sedang disiapkan.');
    }

    public function test_ormawa_pages_render_synced_saac_data_without_template_placeholders(): void
    {
        Http::fake([
            '*' => Http::response(['data' => []], 200),
        ]);

        $this->get('/id/ormawa/bem')
            ->assertStatus(200)
            ->assertSee('#KABINET NAWASENA')
            ->assertSee('Festival Demokrasi Kampus');

        $this->get('/id/ormawa/hima-pgsd')
            ->assertStatus(200)
            ->assertSee('Coming Soon');

        foreach (['kpum', 'basketball', 'rudal-fc'] as $slug) {
            $this->get("/id/ormawa/{$slug}")
                ->assertStatus(200)
                ->assertDontSee('About This Organization')
                ->assertDontSee('Ormawa Name Tagline')
                ->assertDontSee('(Visi)')
                ->assertDontSee('(Misi)');
        }

        foreach (array_keys(config('ormawa')) as $slug) {
            $this->get("/en/ormawa/{$slug}")->assertStatus(200);
        }
    }

    public function test_all_30_ormawa_detail_pages_render_with_coming_soon(): void
    {
        Http::fake([
            '*' => Http::response(['data' => []], 200),
        ]);

        $groups = trans('student.scau_page.directory_groups', [], 'id');
        $count = 0;

        foreach ($groups as $group) {
            foreach ($group['items'] as $item) {
                $slug = $item['slug'];
                $this->get("/id/ormawa/{$slug}")
                    ->assertStatus(200)
                    ->assertSee($item['abbr'])
                    ->assertSee('Coming Soon')
                    ->assertSee('Susunan Bidang &amp; Departemen', false)
                    ->assertSee('Sedang Disusun');
                $this->get("/en/ormawa/{$slug}")
                    ->assertStatus(200)
                    ->assertSee('Boards &amp; Departments', false)
                    ->assertSee('Being Compiled');
                $count++;
            }
        }

        $this->assertSame(30, $count);
    }

    public function test_home_splits_scau_sections_and_excludes_scau_from_all_posts(): void
    {
        config([
            'portals.media' => 'https://media.nusaputra.ac.id',
            'portals.event' => 'https://event.nusaputra.ac.id',
        ]);

        Http::fake(function ($request) {
            $url = $request->url();
            $department = strtolower((string) ($request['department'] ?? ''));
            $category = strtolower((string) ($request['category'] ?? ''));

            if (str_contains($url, '/api/v1/events')) {
                return Http::response([
                    'data' => [
                        [
                            'id' => 910,
                            'title' => 'Lomba Debat Mahasiswa SCAU',
                            'url' => 'https://event.nusaputra.ac.id/events/debat-scau',
                            'category' => 'SCAU',
                            'event_date' => '2026-12-20',
                            'location' => 'Auditorium UNsP',
                        ],
                    ],
                ], 200);
            }

            if (in_array($department, ['student-cerativity-and-activity-unit', 'student-creativity-and-activity-unit', 'scau'], true)) {
                if (in_array($category, ['announcements', 'pengumuman'], true)) {
                    return Http::response([
                        'data' => [
                            [
                                'id' => 901,
                                'title' => 'Pengumuman Resmi Beasiswa SCAU',
                                'url' => 'https://media.nusaputra.ac.id/news/pengumuman-scau',
                                'category' => 'Pengumuman',
                                'byline' => 'Student Cerativity and Activity Unit',
                            ],
                        ],
                    ], 200);
                }

                if (in_array($category, ['prestasi', 'achievements', 'achievement'], true)) {
                    return Http::response([
                        'data' => [
                            [
                                'id' => 902,
                                'title' => 'Prestasi Emas Mahasiswa PORPROV',
                                'url' => 'https://media.nusaputra.ac.id/news/prestasi-porprov',
                                'category' => 'Flash News',
                                'byline' => 'Student Cerativity and Activity Unit',
                            ],
                        ],
                    ], 200);
                }

                return Http::response([
                    'data' => [
                        [
                            'id' => 902,
                            'title' => 'Prestasi Emas Mahasiswa PORPROV',
                            'url' => 'https://media.nusaputra.ac.id/news/prestasi-porprov',
                            'category' => 'Flash News',
                            'byline' => 'Student Cerativity and Activity Unit',
                        ],
                        [
                            'id' => 905,
                            'title' => 'Kolaborasi Akademik Mahasiswa Internasional',
                            'url' => 'https://media.nusaputra.ac.id/news/kolaborasi-akademik',
                            'category' => 'Flash News',
                            'byline' => 'Student Cerativity and Activity Unit',
                        ],
                    ],
                ], 200);
            }

            return Http::response([
                'data' => [
                    [
                        'id' => 902,
                        'title' => 'Prestasi Emas Mahasiswa PORPROV',
                        'url' => 'https://media.nusaputra.ac.id/news/prestasi-porprov',
                        'category' => 'Flash News',
                        'byline' => 'Student Cerativity and Activity Unit',
                    ],
                    [
                        'id' => 903,
                        'title' => 'Artikel Khusus SCAU Tanpa ID Cocok',
                        'url' => 'https://media.nusaputra.ac.id/news/artikel-scau-byline',
                        'category' => 'Flash News',
                        'byline' => 'Student Creativity and Activity Unit',
                    ],
                    [
                        'id' => 904,
                        'title' => 'Etika AI untuk Mahasiswa Sistem Informasi',
                        'url' => 'https://media.nusaputra.ac.id/news/etika-ai-si',
                        'category' => 'Articles',
                        'byline' => 'Information Systems',
                    ],
                ],
            ], 200);
        });

        $response = $this->get('/id');
        $response->assertStatus(200)
            ->assertSee('Pengumuman Resmi Kemahasiswaan')
            ->assertSee('Pengumuman Resmi Beasiswa SCAU')
            ->assertSee('Jadwal Kegiatan Terdekat')
            ->assertSee('Lomba Debat Mahasiswa SCAU')
            ->assertSee('Kabar Prestasi Genusian')
            ->assertSee('Prestasi Emas Mahasiswa PORPROV')
            ->assertSee('Berita Kemahasiswaan')
            ->assertSee('Kolaborasi Akademik Mahasiswa Internasional')
            ->assertSee('All Posts')
            ->assertSee('Warta Universitas Lainnya')
            ->assertSee('Etika AI untuk Mahasiswa Sistem Informasi')
            ->assertDontSee('Artikel Khusus SCAU Tanpa ID Cocok')
            ->assertDontSee('Pengumuman SCAU')
            ->assertDontSee('Berita &amp; Prestasi SCAU', false);

        $this->get('/en')
            ->assertStatus(200)
            ->assertSee('Official Student Announcements')
            ->assertSee('Upcoming Student Events')
            ->assertSee('Genusian Achievements')
            ->assertSee('Student Affairs News')
            ->assertSee('Other University Publications');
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

    public function test_campus_life_pages_render_bilingual_without_template_placeholders(): void
    {
        Http::fake(['*' => Http::response(['data' => []], 200)]);

        $pages = [
            '' => ['id' => 'Rasakan Kehidupan Kampus di NPU', 'en' => 'Experience Campus Life at NPU'],
            '/life-in-sukabumi' => ['id' => 'Bumi Serambi Madinah', 'en' => 'Sukabumi Accommodation'],
            '/stories' => ['id' => 'Genusian Stories Terbaru', 'en' => 'Latest Genusian Stories'],
        ];

        foreach ($pages as $path => $expect) {
            foreach (['id', 'en'] as $locale) {
                $response = $this->get("/{$locale}/campus-life{$path}");
                $response->assertStatus(200)
                    ->assertSee($expect[$locale])
                    ->assertSee('/campus-life/stories', false)
                    ->assertDontSee('/campus-life/faq-contact', false)
                    ->assertDontSee('Lorem ipsum');
            }
        }

        $this->get('/id')->assertSee('Campus Life')->assertSee('/id/campus-life/life-in-sukabumi', false);
    }

    public function test_simplified_main_menu_keeps_every_menu_and_submenu_link(): void
    {
        Http::fake(['*' => Http::response(['data' => []], 200)]);

        $response = $this->get('/id')->assertStatus(200)
            ->assertSee('Profil')
            ->assertSee('Unit Center')
            ->assertSee('Informasi')
            ->assertSee('Campus Life');

        $paths = [
            '/id/about', '/id/attributes', '/id/guidelines',
            '/id/units/scau', '/id/units/csu', '/id/units/aru', '/id/units/icu', '/id/units/scu', '/id/units/eu',
            '/id/announcements', '/id/events', '/id/news',
            '/id/campus-life',
            '/id/campus-life/life-in-sukabumi', '/id/campus-life/stories',
        ];

        foreach ($paths as $path) {
            // each link appears in both the desktop dropdown and the mobile accordion
            $this->assertGreaterThanOrEqual(2, substr_count($response->getContent(), '"'.url($path).'"'), $path);
        }
    }

    public function test_genusian_stories_come_only_from_media_api_with_six_per_page(): void
    {
        $items = [];
        for ($i = 1; $i <= 8; $i++) {
            $items[] = [
                'title' => "Cerita Genusian {$i}",
                'url' => "https://media.nusaputra.ac.id/news/cerita-genusian-{$i}",
                'excerpt' => 'Ringkasan cerita.',
                'category' => 'Genusian Stories',
                'image' => 'https://media.nusaputra.ac.id/storage/1/x.jpg',
                'published_at_formatted' => '05 Des 2026',
            ];
        }

        Http::fake([
            '*/api/v1/news*' => Http::response(['data' => $items], 200),
            '*' => Http::response(['data' => []], 200),
        ]);

        $first = $this->get('/id/campus-life/stories')->assertStatus(200)
            ->assertSee('data-source="media-api"', false)
            ->assertSee('Cerita Genusian 1')
            ->assertSee('Cerita Genusian 6')
            ->assertDontSee('Cerita Genusian 7')
            ->assertSee('page=2', false)
            ->assertSee('https://media.nusaputra.ac.id/news/cerita-genusian-1', false)
            ->assertDontSee('Slimani Laila')
            ->assertDontSee('Testimoni');
        $this->assertSame(6, substr_count($first->getContent(), 'https://media.nusaputra.ac.id/news/cerita-genusian-'));

        $this->get('/id/campus-life/stories?page=2')->assertStatus(200)
            ->assertSee('Cerita Genusian 7')
            ->assertSee('Cerita Genusian 8')
            ->assertDontSee('Cerita Genusian 6<', false);

        Http::assertSent(fn ($request) => str_contains($request->url(), '/api/v1/news')
            && $request['category'] === 'genusian-stories');
    }

    public function test_genusian_stories_static_content_removed(): void
    {
        Http::fake(['*' => Http::response(['data' => []], 200)]);

        $this->get('/en/campus-life/stories')->assertStatus(200)
            ->assertSee('data-source="empty"', false)
            ->assertSee('news?category=genusian-stories', false)
            ->assertDontSee('the-meaning-of-divine-love', false);

        $this->get('/id/campus-life/stories/the-meaning-of-divine-love-in-the-nusa-putra-trilogy')->assertStatus(404);
        $this->assertNull(config('campus_life.articles'));
    }

    public function test_campus_life_content_matches_official_nusaputra_sources(): void
    {
        Http::fake(['*' => Http::response(['data' => []], 200)]);

        $dummy = ['10,000', 'Top 20', '55+', 'STIT', 'Cigamea', 'Maranggi', 'Indomaret', 'kemdikbud.go.id',
            'Building A', 'Gedung A', '07.00', 'Jane', 'Celline', 'Bastian', '100 klub', '100 student clubs', 'candi kuno', 'ancient temples', 'Cibeureum'];

        foreach (['id', 'en'] as $locale) {
            $html = '';
            foreach (['', '/life-in-sukabumi'] as $path) {
                $html .= $this->get("/{$locale}/campus-life{$path}")->assertStatus(200)->getContent();
            }
            foreach ($dummy as $text) {
                $this->assertStringNotContainsString($text, $html, "{$locale}: {$text}");
            }
            foreach (['80+', '234+', 'admission.nusaputra.ac.id'] as $text) {
                $this->assertStringContainsString($text, $html, "{$locale}: {$text}");
            }
        }
    }

    public function test_campus_life_main_menu_links_to_overview_and_removed_pages_404(): void
    {
        Http::fake(['*' => Http::response(['data' => []], 200)]);

        foreach (['id', 'en'] as $locale) {
            $html = $this->get("/{$locale}/campus-life")->assertStatus(200)->getContent();
            $this->assertStringNotContainsString('Ikhtisar', $html);
            $this->assertStringNotContainsString('Overview', $html);
            $this->assertStringNotContainsString('study-at-npu', $html);
            $this->assertStringNotContainsString('explore-npu', $html);
            $this->get("/{$locale}/campus-life/study-at-npu")->assertNotFound();
            $this->get("/{$locale}/campus-life/explore-npu")->assertNotFound();
            $this->get("/{$locale}/campus-life/faq-contact")->assertNotFound();
            $this->assertStringNotContainsString('faq-contact', $html);
            $this->assertStringNotContainsString('FAQ &amp;', $html);
        }

        // main "Campus Life" menu itself is the link to the Campus Life page (desktop + mobile)
        $home = $this->get('/id')->getContent();
        $this->assertSame(2, preg_match_all('~<a href="'.preg_quote(url('/id/campus-life'), '~').'"[^>]*>\s*(<span>)?Campus Life~', $home));
    }

    public function test_campus_life_page_shows_media_news_six_per_page(): void
    {
        $items = [];
        for ($i = 1; $i <= 8; $i++) {
            $items[] = [
                'title' => "Kabar Kampus {$i}",
                'url' => "https://media.nusaputra.ac.id/news/kabar-kampus-{$i}",
                'excerpt' => 'Ringkasan kabar.',
                'category' => 'Campus Life',
                'image' => 'https://media.nusaputra.ac.id/storage/1/x.jpg',
                'published_at_formatted' => '05 Des 2026',
            ];
        }
        Http::fake(['*category=campus-life*' => Http::response(['data' => $items], 200), '*' => Http::response(['data' => []], 200)]);

        $page1 = $this->get('/id/campus-life')->assertStatus(200)
            ->assertSee('Berita Campus Life')
            ->assertSee('data-source="media-api"', false)
            ->assertSee('Kabar Kampus 1')->assertSee('Kabar Kampus 6')
            ->assertDontSee('Kabar Kampus 7')
            ->assertSee('page=2#campus-news', false)
            ->getContent();
        $this->assertStringNotContainsString('rounded-3xl', $page1);

        $this->get('/id/campus-life?page=2')->assertStatus(200)
            ->assertSee('Kabar Kampus 7')->assertSee('Kabar Kampus 8')
            ->assertDontSee('Kabar Kampus 1<', false);

        $this->get('/en/campus-life')->assertStatus(200)->assertSee('Campus Life News');
    }

    public function test_campus_life_pages_use_editorial_style_without_cards(): void
    {
        Http::fake(['*' => Http::response(['data' => []], 200)]);

        foreach (['id', 'en'] as $locale) {
            foreach (['', '/life-in-sukabumi', '/stories'] as $path) {
                $html = $this->get("/{$locale}/campus-life{$path}")->assertStatus(200)->getContent();
                $main = substr($html, strpos($html, '<main') ?: 0);
                $main = substr($main, 0, strpos($main, '</main>') ?: strlen($main));
                foreach (['rounded-3xl', 'rounded-2xl', 'shadow-md', 'shadow-lg', 'shadow-xl', 'border-dashed', '•'] as $bad) {
                    $this->assertStringNotContainsString($bad, $main, "{$locale}/campus-life{$path} still contains {$bad}");
                }
            }
        }
    }

    public function test_recognition_dock_is_collapsed_by_default_on_mobile(): void
    {
        Http::fake(['*' => Http::response(['data' => []], 200)]);

        $this->get('/id/campus-life')->assertStatus(200)
            ->assertSee('data-recognition-dock', false)
            ->assertSee('max-md:translate-x-full', false)
            ->assertSee("window.matchMedia('(min-width: 768px)')", false)
            ->assertDontSee('rounded-l-premium', false)
            ->assertDontSee('md:w-16 h-auto', false)
            ->assertSee('w-12 h-9 sm:w-[60px] sm:h-10 md:w-[72px] md:h-12 object-contain', false);
    }
}
