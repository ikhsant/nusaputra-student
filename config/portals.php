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
    'karir' => rtrim((string) env('PORTAL_KARIR_URL', 'https://karir.nusaputra.ac.id'), '/'),
    'tracer_study' => rtrim((string) env('PORTAL_TRACER_STUDY_URL', 'https://portal.saac.my.id/ARU/umum.php'), '/'),
    'graduate_users' => rtrim((string) env('PORTAL_GRADUATE_USERS_URL', 'https://saac.nusaputra.ac.id/pengguna-lulusan/'), '/'),
    'laporankerma_unsp' => rtrim((string) env('PORTAL_LAPORANKERMA_UNSP_URL', 'https://laporankerma.nusaputra.ac.id'), '/'),
    'laporankerma_dikti' => rtrim((string) env('PORTAL_LAPORANKERMA_DIKTI_URL', 'https://laporankerma.kemdiktisaintek.go.id'), '/'),
    'scu_instagram' => rtrim((string) env('PORTAL_SCU_INSTAGRAM_URL', 'https://www.instagram.com/scu_unsp?utm_source=qr&igsh=MXV2MmhzejllcHVjcw=='), '/'),
    'scu_form' => rtrim((string) env('PORTAL_SCU_FORM_URL', 'https://bit.ly/Form_SCU'), '/'),
    'p2mw' => rtrim((string) env('PORTAL_P2MW_URL', 'https://kesejahteraan.kemdikbud.go.id/p2mw'), '/'),
    'wirausaha_merdeka' => rtrim((string) env('PORTAL_WIRAUSAHA_MERDEKA_URL', 'https://wirausahamerdeka.kampusmerdeka.kemdikbud.go.id/info'), '/'),
    'library' => rtrim((string) env('PORTAL_LIBRARY_URL', '#'), '/'),
    'alumni' => rtrim((string) env('PORTAL_ALUMNI_URL', '#'), '/'),
    'sdgs' => rtrim((string) env('PORTAL_SDGS_URL', 'https://sdgs.nusaputra.ac.id'), '/'),
    'qs_ranking' => rtrim((string) env('PORTAL_QS_URL', 'https://www.topuniversities.com/universities/nusa-putra-university'), '/'),
    'the_ranking' => rtrim((string) env('PORTAL_THE_URL', 'https://www.timeshighereducation.com/world-university-rankings/nusa-putra-university'), '/'),
    'unggul_accreditation' => rtrim((string) env('PORTAL_UNGGUL_URL', 'https://pddikti.kemdiktisaintek.go.id/detail-pt/H7RfyH354SkRCyRV8u6bcTpBR4ea3Nkcor8c_JQshhPtVyWIVOnOuFZUKqspgRHSMKLskA=='), '/'),

];
