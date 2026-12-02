<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nusa Putra Sub-Portals & Ecosystem Registry
    |--------------------------------------------------------------------------
    |
    | Centralized registry for all sub-sites and portals within the Nusa Putra
    | University ecosystem. URLs are configured via .env without hardcoding
    | domains inside Blade views, Livewire components, or controllers.
    |
    */

    'main' => rtrim((string) env('PORTAL_MAIN_URL', 'https://nusaputra.ac.id'), '/'),
    'admission' => rtrim((string) env('PORTAL_ADMISSION_URL', 'https://admission.nusaputra.ac.id'), '/'),
    'research' => rtrim((string) env('PORTAL_RESEARCH_URL', 'https://research.nusaputra.ac.id'), '/'),
    'media' => rtrim((string) env('PORTAL_MEDIA_URL', 'https://media.nusaputra.ac.id'), '/'),
    'student' => env('PORTAL_STUDENT_URL') === '/' ? '/' : rtrim((string) env('PORTAL_STUDENT_URL', '/'), '/'),
    'event' => rtrim((string) env('PORTAL_EVENT_URL', 'https://event.nusaputra.ac.id'), '/'),
    'member' => rtrim((string) env('PORTAL_MEMBER_URL', 'https://member.nusaputra.ac.id'), '/'),
    'siro' => rtrim((string) env('PORTAL_SIRO_URL', 'https://siro.nusaputra.ac.id'), '/'),
    'library' => rtrim((string) env('PORTAL_LIBRARY_URL', '#'), '/'),
    'alumni' => rtrim((string) env('PORTAL_ALUMNI_URL', '#'), '/'),
    'sdgs' => rtrim((string) env('PORTAL_SDGS_URL', 'https://sdgs.nusaputra.ac.id'), '/'),
    'qs_ranking' => rtrim((string) env('PORTAL_QS_URL', 'https://www.topuniversities.com/universities/nusa-putra-university'), '/'),
    'the_ranking' => rtrim((string) env('PORTAL_THE_URL', 'https://www.timeshighereducation.com/world-university-rankings/nusa-putra-university'), '/'),
    'unggul_accreditation' => rtrim((string) env('PORTAL_UNGGUL_URL', 'https://pddikti.kemdiktisaintek.go.id/detail-pt/H7RfyH354SkRCyRV8u6bcTpBR4ea3Nkcor8c_JQshhPtVyWIVOnOuFZUKqspgRHSMKLskA=='), '/'),

];
