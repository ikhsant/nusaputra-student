<?php

/**
 * Detailed ORMAWA, HIMA, and UKM data overrides keyed by slug.
 * Organizations without an entry display uniform Coming Soon section placeholders.
 *
 * Supported keys per slug:
 * - faculty: string (e.g. 'FECD', 'FBH')
 * - motto: string
 * - contacts: ['youtube' => url, 'instagram' => url, 'email' => email]
 * - overview: ['id' => string, 'en' => string]
 * - vision: ['id' => string[], 'en' => string[]]
 * - mission: ['id' => string[], 'en' => string[]]
 * - work_plan: [['name' => ['id' => ..., 'en' => ...], 'timeline' => [...], 'status' => [...]]]
 */
return [
    // Source: https://saac.nusaputra.ac.id/himpunan-mahasiswa-sistem-informasi-2024/ (synced 2026-12-04, text kept verbatim)
    'hmsi' => [
        'motto' => 'SYSTEM! STRONG, STRONG, STONG!!! INFORMATION SYSTEM! NEVER GIVE UP AND STAY STRONG!!!',
        'overview' => [
            'id' => 'HMSI merupakan wadah pemersatu bagi pengembang intelektual, pengembangan kreatifitas, pengembangan demokrasi, aktualisasi dan pengekspreasian diri sebagai perwujudan dari kebebasan kampus yang tetap mendasarkan pada Tri Dharma Perguruan Tinggi.',
            'en' => 'HMSI is a unifying forum for intellectual development, creativity, democratic development, and self-actualization and self-expression as an embodiment of campus freedom, grounded in the Tri Dharma of Higher Education.',
        ],
        'vision' => [
            'id' => ['Melanjutkan estafet kepemimpinan dan perjuangan dengan menjadikan HMSI sebagai laboratorium pengembangan diri yang semakin progresif, adaptif, dan reflektif, serta mampu menghadirkan inovasi dan kebermanfaatan nyata bagi seluruh anggota dan masyarakat.'],
            'en' => ['To carry on the relay of leadership and struggle by making HMSI an increasingly progressive, adaptive, and reflective self-development laboratory that delivers innovation and real benefits to all members and the community.'],
        ],
        'mission' => [
            'id' => [
                'Meningkatkan kualitas dengan kegiatan akademik dan non akademik yang mendukung pengembangan kompetensi mahasiswa Sistem Informasi.',
                'Mingkatkan pola komunikasi vertikal dan horizontal dengan semangat keterbukaan, kolaborasi, dan produktivitas.',
                'Mengembangkan HMSI sebagai ruang kreasi, inovasi, dan aktualisasi diri bagi setiap anggotanya.',
            ],
            'en' => [
                'Improve quality through academic and non-academic activities that support the competency development of Information Systems students.',
                'Improve vertical and horizontal communication in a spirit of openness, collaboration, and productivity.',
                'Develop HMSI as a space for creativity, innovation, and self-actualization for every member.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'HABERMA', 'en' => 'HABERMA'], 'timeline' => ['id' => 'Desember 2025', 'en' => 'December 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Dies Natalis HMSI', 'en' => 'HMSI Anniversary (Dies Natalis)'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Gebyar Ramadhan', 'en' => 'Gebyar Ramadhan'], 'timeline' => ['id' => 'Febuari 2026', 'en' => 'February 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'HMSI Exercise', 'en' => 'HMSI Exercise'], 'timeline' => ['id' => 'April 2025', 'en' => 'April 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Bina Desa', 'en' => 'Village Development (Bina Desa)'], 'timeline' => ['id' => 'Mei 2026', 'en' => 'May 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Kunjungan Wisata Industri', 'en' => 'Industrial Visit'], 'timeline' => ['id' => 'Juni 2026', 'en' => 'June 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],
];
