<?php

/**
 * Detailed ORMAWA, HIMA, and UKM data overrides keyed by slug.
 * Organizations without an entry display uniform Coming Soon section placeholders.
 *
 * Supported keys per slug:
 * - faculty: string (e.g. 'FECD', 'FBH')
 * - event_department: Event API department code (event.nusaputra.ac.id), e.g. 'HME', 'UKM-MENWA'
 * - motto: string
 * - contacts: ['youtube' => url, 'instagram' => url, 'email' => email]
 * - overview: ['id' => string, 'en' => string]
 * - vision: ['id' => string[], 'en' => string[]]
 * - mission: ['id' => string[], 'en' => string[]]
 * - work_plan: [['name' => ['id' => ..., 'en' => ...], 'timeline' => [...], 'status' => [...]]]
 */
return [
    // Source: https://saac.nusaputra.ac.id/badan-eksekutif-mahasiswa/ (synced 2026-12-04)
    'bem' => [
        'event_department' => 'BEM',
        'motto' => '#KABINET NAWASENA',
        'overview' => [
            'id' => 'Badan Eksekutif Mahasiswa Universitas Nusa Putra (BEM NSP) merupakan lembaga eksekutif mahasiswa yang berperan sebagai pusat gerakan mahasiswa dalam mengawal aspirasi, menggerakkan perubahan, serta membangun ekosistem kampus yang progresif dan berdaya saing. BEM NSP menjadi wadah strategis bagi mahasiswa untuk berkontribusi aktif dalam pengembangan kehidupan kampus dan masyarakat Berlandaskan visi mewujudkan BEM Universitas Nusa Putra sebagai pusat gerakan mahasiswa yang progresif, inklusif, dan transformatif, BEM NSP berkomitmen menghadirkan perubahan nyata di berbagai sektor kehidupan kampus serta memperkuat peran mahasiswa di masyarakat tengah. Komitmen tersebut diwujudkan melalui penguatan intelektual dan diskursus kritis, transformasi sistem dan tata kelola organisasi, serta revitalisasi gerakan siswa yang adaptif terhadap dinamika zaman. BEM NSP menjunjung tinggi nilai inklusivitas dan kolaborasi dengan membuka ruang partisipasi bagi seluruh mahasiswa tanpa batasan latar belakang, serta mendorong sinergi dengan berbagai elemen internal maupun eksternal kampus. Selain itu, BEM NSP berupaya mengoptimalkan potensi minat, bakat, dan kreativitas mahasiswa sebagai bagian dari pengembangan karakter dan kepemimpinan. Sebagai wujud tanggung jawab sosial, BEM NSP aktif mendorong peningkatan kontribusi sosial dan pengabdian kepada masyarakat, sehingga kehadiran mahasiswa tidak hanya dirasakan di lingkungan kampus, tetapi juga memberikan dampak positif yang berkelanjutan bagi masyarakat luas.',
            'en' => 'The Student Executive Board of Nusa Putra University (BEM NSP) is the executive student body that serves as the center of the student movement, championing student aspirations, driving change, and building a progressive and competitive campus ecosystem. BEM NSP provides a strategic platform for students to contribute actively to the development of campus life and the wider community. Guided by its vision of establishing BEM Nusa Putra University as a progressive, inclusive, and transformative center of the student movement, BEM NSP is committed to bringing about meaningful change across all sectors of campus life and strengthening the role of students in society. This commitment is realized through the strengthening of intellectual capacity and critical discourse, the transformation of organizational systems and governance, and the revitalization of a student movement that adapts to the dynamics of the times. BEM NSP upholds the values of inclusivity and collaboration by opening opportunities for participation to all students regardless of background, and by fostering synergy with various stakeholders both within and beyond the campus. In addition, BEM NSP strives to maximize students\' interests, talents, and creativity as part of their character and leadership development. As an expression of its social responsibility, BEM NSP actively promotes greater social contribution and community service, so that the presence of students is felt not only on campus but also creates a lasting positive impact on society at large.',
        ],
        'vision' => [
            'id' => [
                'Mewujudkan BEM Universitas Nusa Putra sebagai pusat gerakan mahasiswa yang progresif, inklusif, dan transformatif dalam menciptakan perubahan besar di segala sektor kehidupan kampus serta memperkuat peran mahasiswa ditengah masyarakat',
            ],
            'en' => [
                'To establish BEM Nusa Putra University as a progressive, inclusive, and transformative center of the student movement that drives major change across all sectors of campus life and strengthens the role of students in society',
            ],
        ],
        'mission' => [
            'id' => [
                'Penguatan Intelektual dan Diskursus Kritis',
                'Transformasi sistem dan tata kelola BEM',
                'Revitalisasi Gerakan Mahasiswa',
                'Inklusivitas dan kolaborasi',
                'Optimalisasi sektor minat, bakat, dan kreativitas',
                'Peningkatan kontribusi sosial dan pengabdian',
            ],
            'en' => [
                'Strengthening Intellectual Capacity and Critical Discourse',
                'Transforming BEM Systems and Governance',
                'Revitalizing the Student Movement',
                'Inclusivity and Collaboration',
                'Optimizing Interests, Talents, and Creativity',
                'Enhancing Social Contribution and Community Service',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Sindikat', 'en' => 'Sindikat'], 'timeline' => ['id' => 'Tentatif', 'en' => 'Tentative'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Sekolah Advokasi', 'en' => 'Sekolah Advokasi (Advocacy School)'], 'timeline' => ['id' => 'Per 3 Bulan', 'en' => 'Every 3 Months'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Move, Inspire, Achieve', 'en' => 'Move, Inspire, Achieve'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Genusian Cup', 'en' => 'Genusian Cup'], 'timeline' => ['id' => 'Juni 2026', 'en' => 'June 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Genufest', 'en' => 'Genufest'], 'timeline' => ['id' => 'Sep-26', 'en' => 'September 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Smart Administrasi Kampus (Sak)', 'en' => 'Smart Administrasi Kampus (SAK; Smart Campus Administration)'], 'timeline' => ['id' => '05 Maret 2026', 'en' => 'March 5, 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Forum Konsolidasi Ormawa (Fko)', 'en' => 'Forum Konsolidasi Ormawa (FKO; Student Organization Consolidation Forum)'], 'timeline' => ['id' => '28 Januari 2026', 'en' => 'January 28, 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'English Corner', 'en' => 'English Corner'], 'timeline' => ['id' => 'Maret-Juni', 'en' => 'March–June'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Batik Creation Day: Make Your Own Pattern', 'en' => 'Batik Creation Day: Make Your Own Pattern'], 'timeline' => ['id' => 'September', 'en' => 'September'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Dialog Lintas Agama', 'en' => 'Dialog Lintas Agama (Interfaith Dialogue)'], 'timeline' => ['id' => 'Sabtu, 16 Mei 2026', 'en' => 'Saturday, May 16, 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Sekolah Jurnalistik', 'en' => 'Sekolah Jurnalistik (Journalism School)'], 'timeline' => ['id' => 'Februari', 'en' => 'February'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Dialog Terbuka', 'en' => 'Dialog Terbuka (Open Dialogue)'], 'timeline' => ['id' => 'Januari - September', 'en' => 'January–September'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Advocacy Lab', 'en' => 'Advocacy Lab'], 'timeline' => ['id' => 'Januari - September', 'en' => 'January–September'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Seminar Edukasi Pencegahan Seksual & Kekerasan Berbasis Gender', 'en' => 'Seminar on the Prevention of Sexual and Gender-Based Violence'], 'timeline' => ['id' => '8 Maret 2026', 'en' => 'March 8, 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Sekolah Politik Mahasiwa', 'en' => 'Sekolah Politik Mahasiswa (Student Political School)'], 'timeline' => ['id' => 'Sabtu & Minggu, 11-12 April 2026', 'en' => 'Saturday & Sunday, April 11–12, 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Festival Demokrasi Kampus', 'en' => 'Festival Demokrasi Kampus (Campus Democracy Festival)'], 'timeline' => ['id' => 'Kamis, 24 September 2026', 'en' => 'Thursday, September 24, 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/dewan-perwakilan-mahasiswa/ (synced 2026-12-04)
    'dpm' => [
        'event_department' => 'DPM',
        'overview' => [
            'id' => 'Dewan Perwakilan Mahasiswa (DPM) Universitas Nusa Putra merupakan lembaga legislatif mahasiswa yang berkedudukan sebagai representasi formal Keluarga Besar Mahasiswa (KBM) UNP. DPM dibentuk berdasarkan dan berpedoman pada UUD KBM Universitas Nusa Putra sebagai bagian integral dari sistem kelembagaan kemahasiswaan. Sebagai lembaga perwakilan, DPM UNP memiliki peran strategis dalam menjalankan fungsi legislasi, anggaran, dan pengawasan terhadap penyelenggaraan organisasi mahasiswa, khususnya Badan Eksekutif Mahasiswa (BEM) dan unit kegiatan mahasiswa di lingkungan UNP. DPM menjadi wadah penyaluran aspirasi, kritik, dan kepentingan mahasiswa secara demokratis, konstitusional, dan bertanggung jawab. DPM UNP berkomitmen menjaga keseimbangan tata kelola organisasi kemahasiswaan dengan menjunjung tinggi nilai integritas, transparansi, dan profesionalitas, serta memastikan setiap kebijakan dan program kemahasiswaan berjalan sesuai dengan konstitusi KBM UNP demi terwujudnya kesejahteraan mahasiswa secara menyeluruh.',
            'en' => 'The Student Representative Council (Dewan Perwakilan Mahasiswa, DPM) of Universitas Nusa Putra is the student legislative body that serves as the formal representative of the Keluarga Besar Mahasiswa (KBM, the Student Body) of UNP. The DPM was established in accordance with, and is guided by, the KBM Constitution (UUD KBM) of Universitas Nusa Putra as an integral part of the student organizational system. As a representative body, the DPM UNP plays a strategic role in carrying out legislative, budgetary, and oversight functions over the administration of student organizations, particularly the Student Executive Board (Badan Eksekutif Mahasiswa, BEM) and student activity units within UNP. The DPM serves as a channel for students\' aspirations, criticism, and interests in a democratic, constitutional, and responsible manner. The DPM UNP is committed to maintaining balanced governance of student organizations by upholding the values of integrity, transparency, and professionalism, and to ensuring that every student policy and program is carried out in accordance with the KBM UNP Constitution in order to achieve the overall well-being of students.',
        ],
        'vision' => [
            'id' => [
                'Mewujudkan DPM UNP sebagai poros representasi mahasiswa yang aspiratif, kolaboratif dan berintegritas dalam memperkuat tata kelola organisasi serta memastikan kesejahteraan KBM UNP.',
            ],
            'en' => [
                'To establish the DPM UNP as a central pillar of student representation that is responsive to aspirations, collaborative, and grounded in integrity, strengthening organizational governance and ensuring the well-being of the KBM UNP.',
            ],
        ],
        'mission' => [
            'id' => [
                'Penguatan Fungsi Legislasi dan Representasi Mahasiswa',
                'Optimalisasi Sinergi Kelembagaan yang Inklusif',
                'Revitalisasi Budaya Kritis dan Partisipatif',
                'Orientasi pada Transparansi, Edukasi Politik, dan Akuntabilitas Publik',
                'Sinergi Etika dan Profesionalitas',
            ],
            'en' => [
                'Strengthening Legislative Functions and Student Representation',
                'Optimizing Inclusive Institutional Synergy',
                'Revitalizing a Critical and Participatory Culture',
                'Focusing on Transparency, Political Education, and Public Accountability',
                'Fostering Synergy Between Ethics and Professionalism',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'MAGANG AKTIF PROGRESIF (MAKSIF)', 'en' => 'MAGANG AKTIF PROGRESIF (MAKSIF) (Progressive Active Internship)'], 'timeline' => ['id' => 'Tentatif', 'en' => 'Tentative'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'PARLIAMENTARY EXPEDITION: LEGISLATIVA MACROCOSM (KUNJUNGAN DPR RI)', 'en' => 'PARLIAMENTARY EXPEDITION: LEGISLATIVA MACROCOSM (VISIT TO THE DPR RI)'], 'timeline' => ['id' => 'Per 3 Bulan', 'en' => 'Every 3 Months'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'PARLIAMENTARY EXPEDITION: LEGISLATIVA INTERSCHOLASTIC (STUDI BANDING UNIVERSITAS)', 'en' => 'PARLIAMENTARY EXPEDITION: LEGISLATIVA INTERSCHOLASTIC (UNIVERSITY COMPARATIVE STUDY VISIT)'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'LEGISLATIF CORNER(L-CORNER)', 'en' => 'LEGISLATIF CORNER (L-CORNER)'], 'timeline' => ['id' => 'Juni 2026', 'en' => 'June 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'KONGRES MAHASISWA (SIDANG UMUM)', 'en' => 'STUDENT CONGRESS (GENERAL ASSEMBLY)'], 'timeline' => ['id' => 'Sep-26', 'en' => 'Sep-26'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'RAPAT MUSYAWARAH (RAMUS) SIDANG PEMILIHAN KETUA DPM 2026-2027)', 'en' => 'RAPAT MUSYAWARAH (RAMUS) (Deliberative Meeting): ELECTION SESSION FOR THE DPM CHAIRPERSON 2026-2027'], 'timeline' => ['id' => '05 Maret 2026', 'en' => '05 March 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'LEGISLATIVA INSIGHT (L-INSIGHT)', 'en' => 'LEGISLATIVA INSIGHT (L-INSIGHT)'], 'timeline' => ['id' => '28 Januari 2026', 'en' => '28 January 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/komisi-pemilihan-umum-mahasiswa/ (synced 2026-12-04)
    'kpum' => [
        'work_plan' => [
            ['name' => ['id' => 'Seminar Politik dan Demokrasi Mahasiswa', 'en' => 'Seminar on Student Politics and Democracy'], 'timeline' => ['id' => 'Tentatif', 'en' => 'Tentative'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Uji Kelayakan Presma dan Wapresma', 'en' => 'Fit and Proper Test for the Student President and Vice President'], 'timeline' => ['id' => 'Per 3 Bulan', 'en' => 'Every 3 Months'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'PEMIRA', 'en' => 'PEMIRA'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Pelantikan', 'en' => 'Inauguration'], 'timeline' => ['id' => 'Juni 2026', 'en' => 'June 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/himpunan-mahasiswa-sipil/ (synced 2026-12-04)
    'hms' => [
        'event_department' => 'HMS',
        'motto' => 'Teknik! Sipil Sipil Sipil, Teknk! Sipil Sipil Sipil, Teknk Sipil! Sipil Kuat Sipil Maju Sipil Bersatu',
        'overview' => [
            'id' => 'Himpunan Mahasiswa Sipil (HMS) lahir dari inisiasi mahasiswa Teknik Sipil angkatan 2009 di kampus Sekolah Tinggi Teknologi (STT) Nusa Putra saat masih berlokasi di Cigayung. Digagas oleh tokoh perintis seperti Agus Gozali, Samsul Firdaus, Sifa Mawarni, dan rekan lainnya, pembentukan himpunan ini merupakan respon atas kebutuhan organisasi internal yang mampu mewadahi aspirasi mahasiswa sekaligus meningkatkan nilai jual dan relasi kampus. Meski dimulai dari obrolan kecil, semangat kolektif ini menjadi fondasi kuat bagi berdirinya organisasi khusus bagi mahasiswa Teknik Sipil. Pada periode 2009–2010, proses pematangan organisasi berlanjut dengan penyusunan AD/ART, logo, serta rencana program kerja jangka pendek dan panjang. Di tengah keterbatasan fasilitas dan berpusat di asrama mahasiswa pada saat itu, para perintis tetap berkomitmen menyelesaikan syarat-syarat pembentukan himpunan demi kemajuan bersama. Kini, HMS berdiri sebagai bukti sejarah perjuangan mahasiswa yang gigih dalam membangun identitas dan berkontribusi bagi perkembangan Universitas Nusa Putra.',
            'en' => 'The Himpunan Mahasiswa Sipil (Civil Engineering Student Association), or HMS, was founded on the initiative of the 2009 cohort of Civil Engineering students at Sekolah Tinggi Teknologi (STT) Nusa Putra, when the campus was still located in Cigayung. Conceived by pioneering figures such as Agus Gozali, Samsul Firdaus, Sifa Mawarni, and their fellow students, the association was established in response to the need for an internal organization that could channel student aspirations while enhancing the institution\'s reputation and network. Although it began with small conversations, this collective spirit became a strong foundation for an organization dedicated to Civil Engineering students. During the 2009–2010 period, the organization continued to take shape through the drafting of its AD/ART (Articles of Association and Bylaws), its logo, and plans for short- and long-term work programs. Despite limited facilities, and with activities then centered in the student dormitory, the founders remained committed to fulfilling the requirements for establishing the association for the common good. Today, HMS stands as a testament to the determined efforts of students in building their identity and contributing to the development of Universitas Nusa Putra.',
        ],
        'vision' => [
            'id' => [
                'Sebagai wadah untuk menampung aspirasi, serta untuk membentuk mahasiswa/i yang aktif, kreatif, inovatif, dan bertanggung jawab.',
                'Mempersatukan potensi setiap mahasiswa Teknik Sipil Universitas Nusa Putra menjadi suatu kekuatan yang padu dan unggul sebagai roda penggerak HMS Nusa Putra.',
            ],
            'en' => [
                'To serve as a forum for channeling aspirations and for developing students who are active, creative, innovative, and responsible.',
                'To unite the potential of every Civil Engineering student at Universitas Nusa Putra into a cohesive and outstanding force that drives HMS Nusa Putra forward.',
            ],
        ],
        'mission' => [
            'id' => [
                'Membentuk mahasiswa teknik sipil yang aktif dan kreatif;',
                'Mempersatukan perbedaan yang ada dalam tubuh organisasi untuk satu tujuan;',
                'Membentuk mahasiswa yang berkualitas di berbagai ilmu pengetahuan dan teknologi;',
                'Menjalin kerja sama dan komunikasi dengan mahasiswa Teknik Sipil perguruan tinggi lain;',
                'Melaksanakan program – program pelatihan keanggotaan guna mengembangkan potensi tiap pribadi anggota sehingga menjadi mahasiswa yang kompeten dan siap berperan aktif dalam misi organisasi ini;',
                'Membangun media informasi yang bertujuan agar mahasiswa Teknik Sipil dapat mengetahui setiap informasi dan perubahan teknologi.',
            ],
            'en' => [
                'To develop Civil Engineering students who are active and creative;',
                'To unite the differences within the organization toward a common goal;',
                'To develop students who excel across various fields of science and technology;',
                'To foster cooperation and communication with Civil Engineering students from other universities;',
                'To carry out membership training programs that develop the potential of each member, enabling them to become competent students ready to play an active role in the organization\'s mission;',
                'To build information media that enable Civil Engineering students to stay informed of all news and technological developments.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'DIKLAT MABA 2025', 'en' => 'DIKLAT MABA 2025'], 'timeline' => ['id' => 'Desemeber 2025', 'en' => 'December 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'HAKRAB', 'en' => 'HAKRAB'], 'timeline' => ['id' => 'April 2026', 'en' => 'April 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'HIBADES', 'en' => 'HIBADES'], 'timeline' => ['id' => 'April dan Mei 2026', 'en' => 'April and May 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'GO GREEN', 'en' => 'GO GREEN'], 'timeline' => ['id' => 'April 2026', 'en' => 'April 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'KWI', 'en' => 'KWI'], 'timeline' => ['id' => 'April 2026', 'en' => 'April 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'CIVEX', 'en' => 'CIVEX'], 'timeline' => ['id' => 'April 2026', 'en' => 'April 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/himpunan-mahasiswa-elektro/ (synced 2026-12-04)
    'hme' => [
        'event_department' => 'HME',
        'motto' => 'Elektro Jaya Elektro Jaya Elektro Jaya Jaya Jaya, (One Component One Change, Satu Rangkaian Satu Perubahan)',
        'overview' => [
            'id' => 'Himpunan Mahasiswa Elektro (HME) Universitas Nusa Putra Sukabumi bertujuan untuk Menjelaskan dan menjalankan Visi dan Misi organisasi sebagai wadah untuk menampung aspirasi, inspirasi, kreatifitas, inovasi Mahasiswa Teknik Elektro di Bidang Ilmu Pengetahuan dan Teknologi Serta untuk membentuk mahasiswa yang aktif, kreatif dan inovatif serta bertanggung jawab. Menjalin suatu persatuan dan kesatuan dalam menjaga keakraban dan kekeluargaan setiap Mahasiswa Teknik Elektro dengan Internal dan Eksternal',
            'en' => 'The Electrical Engineering Student Association (HME) of Nusa Putra University Sukabumi aims to articulate and carry out the organization\'s Vision and Mission as a forum for channeling the aspirations, inspiration, creativity, and innovation of Electrical Engineering students in the fields of Science and Technology, and to develop students who are active, creative, innovative, and responsible. It also seeks to foster unity and solidarity, maintaining close fellowship and a sense of family among all Electrical Engineering students, both internally and externally.',
        ],
        'vision' => [
            'id' => [
                'Sebagai wadah untuk menampung aspirasi, inspirasi, kreativitas dalam bidang Ilmu Pengetahuan dan Teknologi, serta untuk membentuk mahasiswa yang aktif, kreatif, inovatif dan bertanggung jawab.',
                'Mempersatukan potensi setiap Mahasiswa Teknik Elektro Universitas Nusa Putra Sukabumi yang dapat dipersatukan sehingga menjadi suatu kekuatan yang padu dan unggul untuk menjadi Penggerak HME Universitas Nusa Putra Sukabumi.',
            ],
            'en' => [
                'To serve as a forum for channeling aspirations, inspiration, and creativity in the fields of Science and Technology, and to develop students who are active, creative, innovative, and responsible.',
                'To unite the potential of every Electrical Engineering student at Nusa Putra University Sukabumi into a cohesive and outstanding force that drives HME Nusa Putra University Sukabumi forward.',
            ],
        ],
        'mission' => [
            'id' => [
                'Membentuk Mahasiswa Teknik Elektro yang Aktif, Kreatif, Inovatif, dan bertanggung jawab.',
                'Menyatukan perbedaan yang ada dalam tubuh organisasi untuk satu tujuan.',
                'Membentuk Mahasiswa yang berkualitas di berbagai Ilmu Pengetahuan dan Teknologi.',
                'Menjalin kerja sama dan komunikasi dengan alumni HME Universitas Nusa Putra dan Mahasiswa Teknik Elektro Perguruan Tinggi lain dan seluruh instansi yang mempelajari Ilmu Elektro.',
                'Melaksanakan program pelatihan keanggotaan guna mengembangkan potensi tiap pribadi anggota sehingga menjadi Mahasiswa yang kompeten dan siap berperan aktif dalam Misi organisasi ini.',
                'Membangun media Informasi yang bertujuan agar Mahasiswa Teknik Elektro dapat mengetahui setiap informasi dan Perubahan Teknologi.',
            ],
            'en' => [
                'To develop Electrical Engineering students who are active, creative, innovative, and responsible.',
                'To unite the differences within the organization toward a common goal.',
                'To develop students of high quality across various fields of Science and Technology.',
                'To establish cooperation and communication with HME Nusa Putra University alumni, Electrical Engineering students from other universities, and all institutions engaged in the study of Electrical Engineering.',
                'To carry out membership training programs that develop each member\'s individual potential, so that they become competent students ready to play an active role in the organization\'s Mission.',
                'To build information media that keep Electrical Engineering students informed of all news and technological developments.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'LED (LEADERSHIP OF ELECTRICAL DEDICATION)', 'en' => 'LED (LEADERSHIP OF ELECTRICAL DEDICATION)'], 'timeline' => ['id' => 'Des-25', 'en' => 'Dec-25'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'PTKO (PELATIHAN TATA KELOLA ORGANISASI)', 'en' => 'PTKO (PELATIHAN TATA KELOLA ORGANISASI – Organizational Governance Training)'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'KITE (KUNJUNGAN INDUSTRI TEKNIK ELEKTRO)', 'en' => 'KITE (KUNJUNGAN INDUSTRI TEKNIK ELEKTRO – Electrical Engineering Industrial Visit)'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'PROFESI JURUSAN', 'en' => 'PROFESI JURUSAN (Departmental Professional Program)'], 'timeline' => ['id' => 'Dimulai dari Januari 2026', 'en' => 'Starting January 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'PENGABDIAN MASYARAKAT', 'en' => 'PENGABDIAN MASYARAKAT (Community Service)'], 'timeline' => ['id' => 'Maret 2026', 'en' => 'March 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'ANNIVERSARY', 'en' => 'ANNIVERSARY'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/himpunan-mahasiswa-sistem-informasi-2024/ (synced 2026-12-04, text kept verbatim)
    'hmsi' => [
        'event_department' => 'HMSI',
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

    // Source: https://saac.nusaputra.ac.id/himpunan-mahasiswa-teknik-infromatika/ (synced 2026-12-04)
    'hmti' => [
        'event_department' => 'HMTI',
        'motto' => 'Together be Better!',
        'overview' => [
            'id' => 'Himpunan Mahasiswa Teknik Informatika (HMTI) Universitas Nusa Putra merupakan organisasi yang mewadahi para mahasiswa Teknik Informatika yang sadar akan hak dan kewajibannya sebagai unit kegiatan kampus yang berusaha memberikan darma bhaktinya untuk mewujudkan nilai-nilai keilmuan demi terwujudnya mahasiswa yang cerdas, adil dan berjiwa pemimpin.',
            'en' => 'The Informatics Engineering Student Association (HMTI) of Universitas Nusa Putra is an organization that brings together Informatics Engineering students who are aware of their rights and responsibilities. As a campus student activity unit, it strives to dedicate its service to upholding scholarly values in order to develop students who are intelligent, fair, and possess a spirit of leadership.',
        ],
        'vision' => [
            'id' => [
                'Menjadikan Himpunan sebagai inkubator talenta yang unggul, berdaya saing tinggi, dan adaptif.',
            ],
            'en' => [
                'To make the Association an incubator of outstanding, highly competitive, and adaptive talent.',
            ],
        ],
        'mission' => [
            'id' => [
                'Meningkatkan Kompetensi Lanjutan: Menyelenggarakan pelatihan hard skill dan soft skill yang spesifik dan berorientasi industri untuk mempertajam kemampuan anggota.',
                'Mendorong Budaya Kompetisi: Secara aktif memfasilitasi, dan memberikan pendampingan bagi anggota untuk berpartisipasi dalam kompetisi akademik maupun non-akademik.',
                'Memperluas Jaringan Profesional: Menjalin kemitraan strategis dengan perusahaan, startup, dan alumni untuk membuka peluang magang, dan proyek nyata',
            ],
            'en' => [
                'Enhancing Advanced Competencies: Organizing specific, industry-oriented hard skill and soft skill training to sharpen members\' abilities.',
                'Fostering a Culture of Competition: Actively facilitating and mentoring members to participate in both academic and non-academic competitions.',
                'Expanding Professional Networks: Establishing strategic partnerships with companies, startups, and alumni to open up opportunities for internships and real-world projects.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Hari Keakraban (Hakrab)', 'en' => 'Hari Keakraban (Hakrab) (Fellowship Day)'], 'timeline' => ['id' => 'November 2025', 'en' => 'November 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Latihan Dasar Kepemimpinan Mahasiswa (LDKM)', 'en' => 'Latihan Dasar Kepemimpinan Mahasiswa (LDKM) (Basic Student Leadership Training)'], 'timeline' => ['id' => 'Februari 2026', 'en' => 'February 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Kunjungan Wisata Ilmiah (KWI)', 'en' => 'Kunjungan Wisata Ilmiah (KWI) (Academic Study Tour)'], 'timeline' => ['id' => 'Juni 2026', 'en' => 'June 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Bakti Sosial (BAKSOS)', 'en' => 'Bakti Sosial (BAKSOS) (Community Service)'], 'timeline' => ['id' => 'Februari 2026', 'en' => 'February 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Dies Natalis HMTI', 'en' => 'HMTI Dies Natalis (Anniversary)'], 'timeline' => ['id' => 'Desember 2025- Februari 2026', 'en' => 'December 2025 – February 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Workshop', 'en' => 'Workshop'], 'timeline' => ['id' => 'Desember 2025- Februari 2026', 'en' => 'December 2025 – February 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Desa Digital (DeDi)', 'en' => 'Desa Digital (DeDi) (Digital Village)'], 'timeline' => ['id' => 'July 2026', 'en' => 'July 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/himpunan-mahasiswa-desain-komunikasi-visual/ (synced 2026-12-04)
    'himdkv' => [
        'event_department' => 'HIMDKV',
        'motto' => 'DKV! OI OI OI',
        'overview' => [
            'id' => 'Himpunan Mahasiswa Desain Komunikasi Visual (HIMDKV) Universitas Nusa Putra merupakan organisasi kemahasiswaan yang berdiri pada 25 Oktober 2015 sebagai wadah pengembangan mahasiswa Desain Komunikasi Visual dalam bidang keilmuan, kreativitas, dan keorganisasian. Kehadiran HIMDKV menjadi sarana pembinaan mahasiswa agar memiliki kepribadian yang beriman dan bertakwa, berkarakter, disiplin, serta menjunjung tinggi nilai-nilai luhur bangsa.',
            'en' => 'The Visual Communication Design Student Association (HIMDKV) of Universitas Nusa Putra is a student organization founded on 25 October 2015 to support the development of Visual Communication Design students in academics, creativity, and organizational skills. HIMDKV fosters students to become individuals of strong faith and devotion, good character, and discipline who uphold the noble values of the nation.',
        ],
        'vision' => [
            'id' => [
                'Menjadikan Himpunan Desain Komunikasi Visual yang berwawasan global dan mengusung nilai-nilai lokal serta mengembangkan mahasiswa untuk produktif, komunikatif, dan adaptif dengan berorientasi pada nilai kreatif.',
            ],
            'en' => [
                'To make the Visual Communication Design Student Association globally minded while upholding local values, and to develop students who are productive, communicative, and adaptive, with a focus on creativity.',
            ],
        ],
        'mission' => [
            'id' => [
                'Mengembangkan potensi sumber daya manusia yang berkarakter, kritis, empatik, dan kreatif melalui kegiatan kaderisasi, pelatihan, dan pengembangan minat bakat untuk menciptakan mahasiswa DKV yang adaptif dan berdaya saing global.',
                'Membangun sistem komunikasi dan media kreatif yang inovatif dan berorientasi pada nilai desain, teknologi, serta budaya lokal sebagai sarana publikasi, edukasi, dan kolaborasi antaranggota maupun dengan masyarakat luas.',
                'Menumbuhkan jiwa kewirausahaan dan profesionalitas organisasi yang berkelanjutan melalui pengelolaan sarana-prasarana, manajemen produksi, serta pengembangan ekonomi kreatif berbasis desain dan nilai lokal.',
            ],
            'en' => [
                'To develop human resources with strong character, critical thinking, empathy, and creativity through cadre development, training, and the cultivation of interests and talents, producing Visual Communication Design students who are adaptive and globally competitive.',
                'To build an innovative communication system and creative media grounded in design, technology, and local culture as a means of publication, education, and collaboration among members and with the wider community.',
                'To foster an entrepreneurial spirit and sustainable organizational professionalism through the management of facilities and infrastructure, production management, and the development of a creative economy based on design and local values.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'AMERTA - Pembangunan daya intelektual melalui wadah kreatif yang inklusif', 'en' => 'AMERTA - Building intellectual capacity through an inclusive creative platform'], 'timeline' => ['id' => 'Desember 2025', 'en' => 'December 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'INAGURASI - Ragem Karsa: Uniting Visions, Uniting Actions', 'en' => 'INAGURASI (Inauguration) - Ragem Karsa: Uniting Visions, Uniting Actions'], 'timeline' => ['id' => 'April 2026', 'en' => 'April 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'TEPANG KARYA Vol.5 - Rupa Rumpaka: Narrating Diversity Through Visuals', 'en' => 'TEPANG KARYA Vol.5 - Rupa Rumpaka: Narrating Diversity Through Visuals'], 'timeline' => ['id' => 'Juli 2026', 'en' => 'July 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'MUBES', 'en' => 'MUBES'], 'timeline' => ['id' => 'Agustus 2026', 'en' => 'August 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'ANNIVERSARY', 'en' => 'ANNIVERSARY'], 'timeline' => ['id' => 'Oktober 2026', 'en' => 'October 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/himpunan-mahasiswa-mesin/ (synced 2026-12-04)
    'hmm' => [
        'event_department' => 'HMM',
        'motto' => 'Salam Solidarity Forever, Mesin !!!',
        'overview' => [
            'id' => 'HIMPUNAN MAHASISWA MESIN Universitas Nusa Putra Sukabumi atau yang lebih dikenal dengan HMM Universitas Nusa Putra adalah sebuah Organisasi internal kampus yang di dalamnya terdiri dari seluruh Mahasiswa Teknik Mesin khususnya Mahasiswa Teknik Mesin Universitas Nusa Putra, HMM Universitas Nusa Putra didirikan pada tanggal, Rabu 8 November 2006 yang bertempat di Universitas Nusa Putra, dengan tujuan untuk memberikan wadah/ikatan yang bisa menumbuhkan rasa solidaritas kepada seluruh mahasiswa Teknik Mesin Universitas Nusa Putra baik dibidang akademik maupun non akademik seperti di dalam moto mesin yaitu SOLIDARITY FOREVER, agar mahasiswa Teknik Mesin Universitas Nusa Putra ini bisa menjadi generasi muda yang mempunyai intelektual dan skill yang tinggi yang bisa memajukan bangsa ini menuju yang lebih baik khususnya dibidang teknologi permesinan.',
            'en' => 'The Mechanical Engineering Student Association (Himpunan Mahasiswa Mesin) of Nusa Putra University Sukabumi, better known as HMM Universitas Nusa Putra, is an internal campus organization made up of all Mechanical Engineering students, particularly those at Nusa Putra University. HMM Universitas Nusa Putra was founded on Wednesday, November 8, 2006, at Nusa Putra University. Its purpose is to provide a platform and a bond that fosters solidarity among all Mechanical Engineering students at Nusa Putra University in both academic and non-academic areas, as reflected in the mechanical engineering motto, SOLIDARITY FOREVER. Through this, the association aims to help Mechanical Engineering students at Nusa Putra University become a young generation with strong intellect and advanced skills who can help the nation progress, particularly in the field of mechanical engineering technology.',
        ],
        'vision' => [
            'id' => [
                'Membentuk mahasiswa mesin yang berilmu pengetahuan aktif dan kreatif dalam beradaptasi dengan perkembangan zaman dan menghasilkan mahasiswa mesin yang beriman, bertakwa dan memiliki daya saing dalam bidang teknologi nasional maupun internasional',
            ],
            'en' => [
                'To develop mechanical engineering students who are knowledgeable, active, and creative in adapting to the times, and to produce mechanical engineering students who are faithful, devout, and competitive in the field of technology at both national and international levels',
            ],
        ],
        'mission' => [
            'id' => [
                'Mewujudkan Tri Dharma Perguruan Tinggi.',
                'Menjaga keutuhan dan soliditas antara sesama anggota himpunan mahasiswa mesin Universitas Nusa putra, serta dengan mahasiswa lainnya dan menjalin kerja sama, komunikasi dengan mahasiswa teknik mesin dari perguruan tinggi lainnya',
                'Membangun potensi mahasiswa Teknik Mesin agar mengetahui setiap informasi dan perkembangan teknologi guna mencapai tujuan yang sama dalam organisasi',
                'Menjalin kerja sama dengan berbagai pihak dan saling memberikan manfaat secara berkelanjutan (Independen) sebagai upaya mencapai pembelajaran program studi Teknik Mesin yang profesional',
            ],
            'en' => [
                'To realize the Tri Dharma Perguruan Tinggi (Three Pillars of Higher Education).',
                'To maintain unity and solidarity among members of the Mechanical Engineering Student Association of Nusa Putra University and with other students, and to build cooperation and communication with mechanical engineering students from other universities',
                'To develop the potential of Mechanical Engineering students so that they stay informed about technological information and developments, in order to achieve the organization\'s shared goals',
                'To build mutually beneficial and sustainable (independent) partnerships with various parties as an effort to achieve professional learning in the Mechanical Engineering study program',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Seminar Nasional', 'en' => 'National Seminar'], 'timeline' => ['id' => 'Juni 2026', 'en' => 'June 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Pengabdian Masyarakat (PENGMAS)', 'en' => 'Community Service (PENGMAS)'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Kunjungan Industri', 'en' => 'Industrial Visit'], 'timeline' => ['id' => 'Mei 2026', 'en' => 'May 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'EXPO', 'en' => 'EXPO'], 'timeline' => ['id' => 'Februari 2026', 'en' => 'February 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Bimbingan Mahasiswa Teknik Mesin (BMTM)', 'en' => 'Mechanical Engineering Student Mentoring (BMTM)'], 'timeline' => ['id' => 'Desember 2025', 'en' => 'December 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Masa Keakraban (MAKRAB)', 'en' => 'Masa Keakraban (MAKRAB) (Fellowship Retreat)'], 'timeline' => ['id' => 'Desember 2025', 'en' => 'December 2025'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/himpunan-mahasiswa-hukum/ (synced 2026-12-04)
    'himakum' => [
        'event_department' => 'HIMAKUM',
        'motto' => 'Libertas, Veritas, Justitia',
        'overview' => [
            'id' => 'Himpunan Mahasiswa Hukum (HIMAKUM) merupakan organisasi kemahasiswaan tingkat program studi yang mewadahi seluruh mahasiswa Hukum dalam mengembangkan potensi akademik maupun non-akademik. HIMAKUM berfokus pada penguatan keilmuan hukum, pengembangan intelektual, serta peningkatan kualitas sumber daya mahasiswa hukum yang kritis, berintegritas, dan berkeadilan.Organisasi ini berperan sebagai sarana aspirasi, komunikasi, dan koordinasi mahasiswa hukum dalam menjawab dinamika hukum dan sosial di tengah masyarakat. HIMAKUM juga menjadi wadah bagi mahasiswa untuk menyalurkan minat dan bakat di bidang kajian hukum, penulisan ilmiah, diskusi akademik, advokasi, serta pengabdian kepada masyarakat, guna membentuk calon sarjana hukum yang profesional dan berkarakter.',
            'en' => 'The Law Student Association (HIMAKUM) is a study program-level student organization that serves all Law students in developing their academic and non-academic potential. HIMAKUM focuses on strengthening legal scholarship, fostering intellectual growth, and enhancing the quality of law students so that they become critical, principled, and committed to justice. The organization serves as a channel for the aspirations, communication, and coordination of law students in responding to legal and social developments in society. HIMAKUM also provides a platform for students to pursue their interests and talents in legal studies, academic writing, scholarly discussion, advocacy, and community service, with the aim of shaping future law graduates who are professional and of strong character.',
        ],
        'vision' => [
            'id' => [
                'Mewujudkan Himpunan Mahasiswa Hukum (HIMAKUM) sebagai organisasi mahasiswa hukum yang kembali kepada jati dirinya sebagai wadah perjuangan, aspirasi, penggerak perubahan serta pelopor gerakan sosial dan intelektual dengan arah yang jelas, nilai yang kuat, dan keberpihakan kepada mahasiswa dan masyarakat.',
            ],
            'en' => [
                'To establish the Law Student Association (HIMAKUM) as a law student organization that returns to its true identity as a platform for advocacy and student aspirations, a driver of change, and a pioneer of social and intellectual movements, with a clear direction, strong values, and a firm commitment to students and society.',
            ],
        ],
        'mission' => [
            'id' => [
                'Mengembalikan fungsi aspirasi secara aktif dan progresif serta mengartikulalisasikan dan memperjuangkan aspirasi mahasiswa hukum agar berwujud dalam kebijakan kampus yang berpihak.',
                'Mendorong perubahan positif dan menjadi inisiator perubahan di lingkungan himpunan dan universitas, baik dalam bidang akademik, kemahasiswaan, maupun sosial.',
                'Menetapkan dan menegaskan nilai nilai dasar organisasi yang menjadikan landasan setiap tindakan dan keputusan kepengurusan HIMAKUM serta memastikan keberlanjutan arah perjuangan.',
                'Menunjukan komitmen nyata HIMAKUM untuk selalu berpihak pada kepentingan mahasiswa dan masyarakat, bukan pada golongan atau kepentingan tertentu.',
                'Menyusun program kerja dan strategi yang terarah, terukur dan berdampak nyata dalam mencapai tujuan organisasi.',
            ],
            'en' => [
                'To restore the organization\'s role in representing student aspirations actively and progressively, and to articulate and advocate for the aspirations of law students so that they are reflected in campus policies that serve students\' interests.',
                'To promote positive change and act as an initiator of change within the association and the university, in academic, student affairs, and social spheres.',
                'To establish and affirm the core values of the organization that serve as the foundation for every action and decision of the HIMAKUM board, and to ensure the continuity of the organization\'s direction and mission.',
                'To demonstrate HIMAKUM\'s genuine commitment to consistently upholding the interests of students and society rather than those of particular groups or interests.',
                'To develop work programs and strategies that are focused, measurable, and have a tangible impact in achieving the organization\'s objectives.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Penyambutan dan Inagurasi Mahasiswa Justitia', 'en' => 'Welcoming and Inauguration of Justitia Students'], 'timeline' => ['id' => 'Desember 2025', 'en' => 'December 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Rencana Tindak Lanjut', 'en' => 'Follow-Up Plan'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Hari Keakraban', 'en' => 'Hari Keakraban (Fellowship Day)'], 'timeline' => ['id' => 'April 2026', 'en' => 'April 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Libertas Forum', 'en' => 'Libertas Forum'], 'timeline' => ['id' => 'Mei 2026', 'en' => 'May 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Law Debate Competition', 'en' => 'Law Debate Competition'], 'timeline' => ['id' => 'Juli 2026', 'en' => 'July 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Dies Natalis', 'en' => 'Dies Natalis'], 'timeline' => ['id' => 'September 2026', 'en' => 'September 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/himpunan-mahasiswa-pendidikan-guru-sekolah-dasar-hima-pgsd/ (synced 2026-12-04)
    'hima-pgsd' => [
        'event_department' => 'HIMAPGSD',
        'vision' => [
            'id' => [
                '“Terwujudnya HIMA PGSD yang solid, inovatif, dan berdampak sebagai wadah pengembangan mahasiswa PGSD yang berkarakter dan berwawasan luas”',
            ],
            'en' => [
                '“The realization of HIMA PGSD as a solid, innovative, and impactful organization that serves as a platform for developing PGSD students of strong character and broad perspective”',
            ],
        ],
        'mission' => [
            'id' => [
                'Menciptakan lingkungan organisasi yang terbuka, aktif, dan professional',
                'Meningkatkan kualitas anggota melalui pelatihan dan kegiatan pengembangan diri',
                'Memperkuat solidaritas serta kolaborasi antar mahasiswa, serta menjalin kerja sama dengan pihak eksternal',
                'Memanfaatkan teknologi yang mendukung peningkatan branding HIMA PGSD',
            ],
            'en' => [
                'To create an open, active, and professional organizational environment',
                'To improve the quality of members through training and self-development activities',
                'To strengthen solidarity and collaboration among students, and to build partnerships with external parties',
                'To utilize technology that supports the enhancement of HIMA PGSD\'s branding',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'PGSD Made May Day', 'en' => 'PGSD Made May Day'], 'timeline' => ['id' => '23 November 2025', 'en' => 'November 23, 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'PGSD gembira', 'en' => 'PGSD Gembira (Joyful PGSD)'], 'timeline' => ['id' => '15 Januari 2026', 'en' => 'January 15, 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Hari Keakraban', 'en' => 'Hari Keakraban (Fellowship Day)'], 'timeline' => ['id' => '6 Desember 2025', 'en' => 'December 6, 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Rencana Tindak Lanjut', 'en' => 'Rencana Tindak Lanjut (Follow-Up Plan)'], 'timeline' => ['id' => '1 Juli 2026', 'en' => 'July 1, 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Buka Bersama untuk Kemulian Bulan Suci Ramadhan', 'en' => 'Buka Bersama untuk Kemuliaan Bulan Suci Ramadhan (Communal Iftar in Honor of the Holy Month of Ramadan)'], 'timeline' => ['id' => '14 Maret 2026', 'en' => 'March 14, 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'PTKO (Pelatihan Tata Kelola Organisasi)', 'en' => 'PTKO (Organizational Governance Training)'], 'timeline' => ['id' => '25 Juli 2026', 'en' => 'July 25, 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/himpunan-mahasiswa-akuntansi-himaka/ (synced 2026-12-04)
    'himaka' => [
        'event_department' => 'HIMAKA',
        'overview' => [
            'id' => 'Himpunan Mahasiswa Akuntansi Universitas Nusa Putra (HIMAKA UNP) merupakan organisasi kemahasiswaan yang dibentuk sebagai wadah aspirasi dan pengembangan mahasiswa Program Studi Akuntansi. HIMAKA UNP berperan dalam mendukung peningkatan kualitas keilmuan, kepemimpinan, dan karakter mahasiswa.',
            'en' => 'The Himpunan Mahasiswa Akuntansi Universitas Nusa Putra (Accounting Student Association of Nusa Putra University), or HIMAKA UNP, is a student organization that serves as a forum for the aspirations and development of students in the Accounting Study Program. HIMAKA UNP helps strengthen students\' academic knowledge, leadership, and character.',
        ],
        'vision' => [
            'id' => [
                'Mempertahankan dan meningkatkan kerja sama profesionalitas untuk mewujudkan HIMAKA UNP sebagai mediator yang baik dalam mengembangkan potensi yang dimiliki oleh mahasiswa akuntansi dibidang akademik maupun non akademik yang berlandaskan Tri Dharma perguruan tinggi dan akhlak mulia.',
            ],
            'en' => [
                'To maintain and strengthen professional collaboration so that HIMAKA UNP serves as an effective mediator in developing the academic and non-academic potential of accounting students, grounded in the Tri Dharma Perguruan Tinggi (Three Pillars of Higher Education) and noble character.',
            ],
        ],
        'mission' => [
            'id' => [
                'Mempererat hubungan kekeluargaan antar pengurus dengan mahasiswa akuntansi sebagai anggota himpunan.',
                'Merencanakan program kerja HIMAKA UNP yang sesuai dengan kebutuhan dan kemampuan dalam merealisasikan program kerja dengan komitmen yang tinggi.',
                'Menjalin koordinasi dan kerjasama yang baik dengan semua organisasi yang ada di Universitas Nusa Putra.',
            ],
            'en' => [
                'To strengthen the familial bond between the board members and accounting students as members of the association.',
                'To plan HIMAKA UNP work programs that align with the association\'s needs and capabilities, and to carry them out with strong commitment.',
                'To establish sound coordination and collaboration with all organizations at Nusa Putra University.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Pengenalan Himpunan Mahasiswa Akuntansi (PEHAKA)', 'en' => 'Pengenalan Himpunan Mahasiswa Akuntansi (PEHAKA) (Accounting Student Association Orientation)'], 'timeline' => ['id' => 'Nov-25', 'en' => 'Nov-25'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Latihan Kepemimpinan MahasiswaAkuntansi (LKMA)', 'en' => 'Latihan Kepemimpinan Mahasiswa Akuntansi (LKMA) (Accounting Student Leadership Training)'], 'timeline' => ['id' => 'Februari 2026', 'en' => 'February 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Smart Economics and Accounting Challenge (SEAC)', 'en' => 'Smart Economics and Accounting Challenge (SEAC)'], 'timeline' => ['id' => 'Maret 2026', 'en' => 'March 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Global Insight: SDGs Pathway', 'en' => 'Global Insight: SDGs Pathway'], 'timeline' => ['id' => '1 Apr 2026', 'en' => '1 Apr 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Excellent In Education, Competitions, and Celebration of Accounting (EXCELSIOR)', 'en' => 'Excellent In Education, Competitions, and Celebration of Accounting (EXCELSIOR)'], 'timeline' => ['id' => 'Mei 2026', 'en' => 'May 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Pengabdian Kepada Masyarakat (PKM)', 'en' => 'Pengabdian Kepada Masyarakat (PKM) (Community Service)'], 'timeline' => ['id' => 'Juni - Agustus 2026', 'en' => 'June - August 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/management-student-assocation/ (synced 2026-12-04)
    'msa' => [
        'event_department' => 'MSA',
        'motto' => 'Kuantitas, Berkualitas, Tanpa batas',
        'overview' => [
            'id' => 'Management Student Association (MSA) Nusa Putra University sebagai wadah bagi mahasiswa Manajemen dalam peningkatan kualitas edukasi dan penalaran yang menjadikan pancasila sebagai asas dasar hidupnya. Management Student Association (MSA) Nusa Putra University didirikan pada tanggal 23 November 2018 yang bertempat di kampus Nusa Putra University, Management Student Association (MSA) Nusa Putra University mempunyai keinginan untuk melangkah sesuai dengan Tridharma Perguruan Tinggi dan Trilogi Nusa Putra University.',
            'en' => 'The Management Student Association (MSA) of Nusa Putra University serves as a platform for Management students to enhance the quality of their education and reasoning, upholding Pancasila as its fundamental principle. The Management Student Association (MSA) of Nusa Putra University was established on November 23, 2018, at the Nusa Putra University campus. The Management Student Association (MSA) of Nusa Putra University aspires to move forward in accordance with the Tridharma of Higher Education and the Trilogy of Nusa Putra University.',
        ],
        'vision' => [
            'id' => [
                'Menjadikan Management Student Association (MSA) sebagai organisasi kemahasiswaan yang kontributif serta menjunjung tinggi profesionalitas, kekeluargaan, dan moralitas, serta memiliki kepedulian sosial yang sesuai Tridharma dan Trilogi Nusa Putra University.',
            ],
            'en' => [
                'To make the Management Student Association (MSA) a contributive student organization that upholds professionalism, a sense of family, and morality, and demonstrates social awareness in accordance with the Tridharma and the Trilogy of Nusa Putra University.',
            ],
        ],
        'mission' => [
            'id' => [
                'Terciptanya mahasiswa Manajemen yang bertanggungjawab dan bertakwa kepada Tuhan YME. Serta memiliki jiwa profesional dalam melaksanakan setiap kegiatan.',
                'Terbentuknya mahasiswa Manajemen yang memiliki intelektual yang tinggi, kreatif dan inovatif.',
                'Terwujudnya rasa kekeluargaan dengan menjalin komunikasi dan relasi yang baik antar sesama mahasiswa.',
            ],
            'en' => [
                'To develop Management students who are responsible and devoted to God Almighty, and who demonstrate a professional spirit in carrying out every activity.',
                'To develop Management students who are highly intellectual, creative, and innovative.',
                'To foster a sense of family by building good communication and relationships among fellow students.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Ekskursi Manajemen 1', 'en' => 'Ekskursi Manajemen 1 (Management Excursion 1)'], 'timeline' => ['id' => 'Desember 2025', 'en' => 'December 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Ekskursi Manajemen 2', 'en' => 'Ekskursi Manajemen 2 (Management Excursion 2)'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'KURMAJEN', 'en' => 'KURMAJEN'], 'timeline' => ['id' => 'Februari 2026', 'en' => 'February 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'HAKRAB', 'en' => 'HAKRAB'], 'timeline' => ['id' => 'Apr-26', 'en' => 'Apr-26'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'MANWEEK', 'en' => 'MANWEEK'], 'timeline' => ['id' => 'Apr-26', 'en' => 'Apr-26'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'PEMMSA', 'en' => 'PEMMSA'], 'timeline' => ['id' => 'Mei 2026', 'en' => 'May 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/resimen-mahasiswa-satuan-universitas-nusa-putra/ (synced 2026-12-04)
    'menwa' => [
        'event_department' => 'UKM-MENWA',
        'motto' => 'Widya Castrena Dharma Siddha',
        'overview' => [
            'id' => 'Resimen Mahasiswa adalah dengan pendayagunaan potensi dan kekuatan juang sebagai perwujudan hak dan kewajiban serta kehormatan dalam pembelaan Negara secara bertanggung jawab untuk meningkatkan harkat dan martabat bangsa dan negara Indonesia.',
            'en' => 'Resimen Mahasiswa (Student Regiment) is the utilization of the potential and fighting strength of students as an embodiment of their rights, obligations, and honor in the responsible defense of the State, in order to elevate the dignity and standing of the Indonesian nation and state.',
        ],
        'vision' => [
            'id' => [
                'Menjadi unit kegiatan mahasiswa yang unggul dalam membentuk karakter kepemimpinan dan kedisiplinan di kalangan mahasiswa, serta berkontribusi dalam perlindungan negara.',
            ],
            'en' => [
                'To become an outstanding student activity unit in building leadership character and discipline among students, and to contribute to the protection of the nation.',
            ],
        ],
        'mission' => [
            'id' => [
                'Membela dan mempertahankan Negara Kesatuan Republik Indonesia yang berdasarkan Pancasila dan UUD 1945.',
                'Mendorong dan meningkatkan peran anggota sebagai pemikir dan penggerak dalam rangka melanjutkan perjuangan bangsa dengan semangat membangun demi tercapainya tujuan Nasional.',
                'Terbinanya anggota untuk taqwa kepada Tuhan Yang Maha Esa, mempunyai cita-cita yang luhur, di dalam pengamalan ilmu pengetahuan, teknologi, budaya, sosial demi kepentingan Bangsa dan Negara.',
            ],
            'en' => [
                'To defend and uphold the Unitary State of the Republic of Indonesia, founded upon Pancasila and the 1945 Constitution.',
                'To encourage and strengthen the role of members as thinkers and drivers in continuing the nation\'s struggle, with a constructive spirit toward achieving the National goals.',
                'To develop members who are devoted to God Almighty and hold noble aspirations in the application of science, technology, culture, and social affairs for the benefit of the Nation and the State.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Rangkaian DIKSAR', 'en' => 'DIKSAR Series'], 'timeline' => ['id' => '1 November - 13 Januari 2025', 'en' => '1 November - 13 January 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Rangkaian HUT Mennwa', 'en' => 'HUT Mennwa (Anniversary) Series'], 'timeline' => ['id' => '2 Mar 2026', 'en' => '2 Mar 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Pengabdian Masyarakat', 'en' => 'Community Service'], 'timeline' => ['id' => '1 - 28 November 2026', 'en' => '1 - 28 November 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Musyawarah Pemilihan Komandan', 'en' => 'Commander Election Assembly'], 'timeline' => ['id' => '1 - 31 Agustus 2026', 'en' => '1 - 31 August 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Pelatihan Keahlian Anggota', 'en' => 'Member Skills Training'], 'timeline' => ['id' => '1 Apr 2026', 'en' => '1 Apr 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/ganas/ (synced 2026-12-04)
    'ganas' => [
        'event_department' => 'UKM-GANAS',
        'motto' => '“Bersatu Kita Kuat, Bersama Kita Hebat”',
        'overview' => [
            'id' => 'UKMK GANAS berfungsi sebagai wadah bagi anggotanya untuk memperdalam pengetahuan dan meningkatkan keilmuan di bidang narkoba dan HIV AIDS. Selain itu, organisasi ini juga menjadi sarana penggerak generasi muda dalam menumbuhkan kesadaran dan kepedulian terhadap bahaya narkoba serta pentingnya menjaga kesehatan diri dan lingkungan. Dengan semangat kolaborasi dan kepedulian sosial, UKMK GANAS bertekad menjadi pelopor gerakan mahasiswa yang peduli terhadap masa depan bangsa yang sehat dan bebas dari narkoba serta HIV AIDS.',
            'en' => 'UKMK GANAS serves as a platform for its members to deepen their knowledge and expertise in the fields of drugs and HIV/AIDS. The organization also mobilizes young people to build awareness of the dangers of drugs and of the importance of maintaining personal and environmental health. Guided by a spirit of collaboration and social responsibility, UKMK GANAS is committed to leading a student movement dedicated to a healthy future for the nation, free from drugs and HIV/AIDS.',
        ],
        'vision' => [
            'id' => [
                'Wadah bagi mahasiswa untuk menyalurkan aspirasi, inspirasi, kreativitas dalam menanggulangi permasalahan Narkoba, HIV AIDS dan Kesehatan.',
                'Sebagai penggerak untuk membantu menyelesaikan permasalahan Narkoba, HIV AIDS dan Kesehatan',
            ],
            'en' => [
                'To serve as a platform for students to channel their aspirations, inspiration, and creativity in addressing issues related to drugs, HIV/AIDS, and health.',
                'To act as a driving force in helping to resolve issues related to drugs, HIV/AIDS, and health.',
            ],
        ],
        'mission' => [
            'id' => [
                'Berkolaborasi dengan progam kerja BNN, Dinas Kesehatan, dan KPA dalam menanggulangi dan membantu masalah narkoba, khususnya di Kabupaten dan Kota Sukabumi.',
                'Mendorong dan meningkatkan peran anggota sebagai penggerak dalam mencegah penyalahgunaan narkoba dan penyebaran HIV AIDS.',
                'Menjadi contoh sebagai kaum muda yang aktif dalam menanggulangi narkoba dan HIV AIDS.',
            ],
            'en' => [
                'To collaborate with the work programs of the BNN (National Narcotics Agency), the Health Office, and the KPA (AIDS Commission) in preventing and addressing drug-related problems, particularly in Sukabumi Regency and Sukabumi City.',
                'To encourage and strengthen the role of members as agents of change in preventing drug abuse and the spread of HIV/AIDS.',
                'To set an example as young people who are actively engaged in combating drugs and HIV/AIDS.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Latihan Dasar (LATSAR)', 'en' => 'Latihan Dasar (LATSAR, Basic Training)'], 'timeline' => ['id' => 'Januari - Februari 2026', 'en' => 'January - February 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Kunjungan Wisata Ilmiah (KWI)', 'en' => 'Kunjungan Wisata Ilmiah (KWI, Scientific Study Tour)'], 'timeline' => ['id' => 'Mei 2026', 'en' => 'May 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Seminar Kesehatan (SEMKES)', 'en' => 'Seminar Kesehatan (SEMKES, Health Seminar)'], 'timeline' => ['id' => 'Februari 2026', 'en' => 'February 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Donor Darah (DONDAR)', 'en' => 'Donor Darah (DONDAR, Blood Donation)'], 'timeline' => ['id' => 'Desember 2025 dan April 2026', 'en' => 'December 2025 and April 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Ganas Berdampak (GERTAK)', 'en' => 'Ganas Berdampak (GERTAK, Ganas Makes an Impact)'], 'timeline' => ['id' => 'GGTS 1 Bulan Sekali', 'en' => 'GGTS, once a month'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Ganas Care', 'en' => 'Ganas Care'], 'timeline' => ['id' => 'Februari 2026', 'en' => 'February 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/jurnalis-nuansa/ (synced 2026-12-04)
    'jurnalis-nuansa' => [
        'event_department' => 'UKM-NUANSA',
        'motto' => 'The Power Of Writing: Satu Tulisan, Sejuta Perubahan',
        'overview' => [
            'id' => 'Jurnalis News Update Nusa Putra atau lebih dikenal dengan nama Jurnalis Nuansa merupakan salah satu Unit Kegiatan Mahasiswa Khusus (UKMK) yang berfokus pada bidang jurnalistik, publikasi, dan pengembangan media komunikasi kampus. Organisasi ini berperan sebagai wadah bagi mahasiswa untuk menyalurkan minat dan potensi di dunia tulis-menulis, fotografi, desain, serta produksi konten media digital.',
            'en' => 'Jurnalis News Update Nusa Putra, better known as Jurnalis Nuansa, is one of the Special Student Activity Units (UKMK) focusing on journalism, publications, and the development of campus communication media. The organization serves as a platform for students to channel their interests and potential in writing, photography, design, and digital media content production.',
        ],
        'vision' => [
            'id' => [
                'Menambah wawasan baru di bidang jurnalistik yang memiliki kemampuan manajerial (Berorganisasi), intelektual, komunikatif dan bertanggung jawab.',
            ],
            'en' => [
                'To broaden new insights in the field of journalism and develop individuals with managerial (organizational), intellectual, and communication skills, as well as a strong sense of responsibility.',
            ],
        ],
        'mission' => [
            'id' => [
                'Pengembangan Jurnalis: Membentuk jurnalis intelektual dengan karakter membangun dan sikap santai melalui pendekatan humaniora dan keterampilan jurnalistik.',
                'Pusat Informasi: Menjadi sumber informasi terpercaya tentang kampus dan berita luar kampus.',
                'Pengembangan Potensi: Mengembangkan potensi anggota sesuai minat di bidang jurnalistik dan keorganisasian.',
            ],
            'en' => [
                'Journalist Development: To develop intellectual journalists with a constructive character and an approachable attitude through a humanities-based approach and journalistic skills.',
                'Information Center: To become a trusted source of information on campus affairs and off-campus news.',
                'Potential Development: To develop members\' potential according to their interests in journalism and organizational affairs.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'ANTIK', 'en' => 'ANTIK'], 'timeline' => ['id' => '19, 20 dan 22 Januari 2026', 'en' => 'January 19, 20, and 22, 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'RBJN', 'en' => 'RBJN'], 'timeline' => ['id' => '26 Februari 2026', 'en' => 'February 26, 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Pengabdian Masyarakat', 'en' => 'Pengabdian Masyarakat (Community Service)'], 'timeline' => ['id' => 'Sabtu, April 18, 2026', 'en' => 'Saturday, April 18, 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Jurnalis Festival', 'en' => 'Jurnalis Festival'], 'timeline' => ['id' => '20 Mei 2026', 'en' => 'May 20, 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Anniversary Jurnalis Nuansa', 'en' => 'Anniversary Jurnalis Nuansa'], 'timeline' => ['id' => '27 Juni 2026', 'en' => 'June 27, 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'MUBES', 'en' => 'MUBES'], 'timeline' => ['id' => '20 Agustus 2026', 'en' => 'August 20, 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/volunteer-tanggap-bencana/ (synced 2026-12-04)
    'vtb' => [
        'event_department' => 'UKM-VTB',
        'motto' => 'Tangguh, Tanggap, Berani',
        'overview' => [
            'id' => 'VTB Universitas Nusa Putra adalah organisasi kemahasiswaan yang mewadahi mahasiswa berjiwa sosial tinggi dan peduli terhadap sesama, khususnya dalam bidang kerelawanan dan penanggulangan bencana. Nama VTB merupakan singkatan dari Volunteer, Tanggap, dan Bencana yang menggambarkan semangat sukarela, kesiapsiagaan, serta fokus pada isu kebencanaan. Organisasi ini bertujuan menjadi relawan kampus yang profesional, tangguh, dan humanis melalui berbagai kegiatan seperti aksi sosial, edukasi mitigasi bencana, penggalangan dan penyaluran donasi, serta keterlibatan langsung di lokasi bencana. Anggota VTB berasal dari berbagai program studi dan dibina melalui pelatihan kerelawanan, manajemen bencana, dan penguatan soft skill agar menjadi generasi muda yang berintegritas, empatik, dan siap mengabdi bagi masyarakat. Pada tanggal 20 Oktober 2016, Volunteer Tanggap Bencana Universitas Nusa Putra (VTB UNSP) resmi didirikan di Sukabumi oleh sekelompok mahasiswa yang memiliki kepedulian besar terhadap isu sosial dan kebencanaan di lingkungan sekitar kampus maupun masyarakat luas. Gagasan pendirian organisasi ini dipelopori oleh Ajis Mubarok yang kemudian mendapat dukungan kuat dari sahabatnya, Farhan (Obet), serta teman-teman lain yang semuanya merupakan mahasiswa angkatan 2015. Mereka melihat bahwa mahasiswa tidak cukup hanya berperan sebagai pencari ilmu di ruang kelas, tetapi juga harus hadir di tengah masyarakat sebagai agen perubahan yang peka, peduli, dan siap membantu ketika terjadi permasalahan sosial maupun bencana. Selain menumbuhkan kepedulian, VTB UNSP juga berupaya membentuk karakter mahasiswa yang tangguh, sigap, dan bertanggung jawab. Berbagai kegiatan pelatihan, edukasi kebencanaan, dan aksi sosial dirancang agar mahasiswa terbiasa bekerja sama, mampu mengambil keputusan cepat di lapangan, serta memiliki kepekaan terhadap kebutuhan korban atau masyarakat yang terdampak.',
            'en' => 'VTB Universitas Nusa Putra is a student organization that brings together students with a strong social spirit and genuine concern for others, particularly in the fields of volunteerism and disaster management. The name VTB stands for Volunteer, Tanggap (Responsive), and Bencana (Disaster), reflecting a spirit of voluntary service, preparedness, and a focus on disaster-related issues. The organization aims to produce professional, resilient, and compassionate campus volunteers through a range of activities, including social outreach, disaster mitigation education, fundraising and donation distribution, and direct involvement at disaster sites. VTB members come from various study programs and are developed through volunteer training, disaster management training, and soft skills development so that they become young people of integrity and empathy who are ready to serve the community. On October 20, 2016, Volunteer Tanggap Bencana Universitas Nusa Putra (VTB UNSP) was officially founded in Sukabumi by a group of students deeply concerned about social and disaster-related issues both around the campus and in the wider community. The idea of establishing the organization was initiated by Ajis Mubarok and received strong support from his close friend, Farhan (Obet), along with other peers, all of whom were members of the 2015 student cohort. They believed that students should not merely be seekers of knowledge in the classroom, but should also be present in society as agents of change who are perceptive, caring, and ready to help whenever social problems or disasters occur. Beyond fostering a sense of care, VTB UNSP also seeks to shape students into individuals who are resilient, responsive, and responsible. Its training programs, disaster education, and social outreach activities are designed to help students become accustomed to teamwork, make quick decisions in the field, and develop sensitivity to the needs of victims and affected communities.',
        ],
        'vision' => [
            'id' => [
                'Membangun sikap kepedulian kemanusian, berjiwa sosial dan dapat membantu sesama dengan menyalurkan bantuan sosial secara moril ataupun materil.',
            ],
            'en' => [
                'To cultivate a sense of humanitarian concern and social spirit, and to help others by providing both moral and material social assistance.',
            ],
        ],
        'mission' => [
            'id' => [
                'Membantu masyarakat yang mengalami bencana dan memberikan pelatihan terhadap masyarakat awam akan bencana.',
                'Membangun sikap kepedulian kemanusian dan mempunyai rasa simpati mahasiswa/i Volunteer Tanggap Bencana Universitas Nusa Putra.',
                'Membangun mentalitas dan kesadaran mahasiswa/i Volunteer Tanggap Bencana Universitas Nusa Putra dalam menanggapi setiap rintangan yang terjadi.',
                'Meningkatkan kemampuan, wawasan serta mutu dan keterampilan dalam bidang SAR.',
            ],
            'en' => [
                'To assist communities affected by disasters and to provide disaster-awareness training to the general public.',
                'To cultivate humanitarian concern and a sense of empathy among the students of Volunteer Tanggap Bencana Universitas Nusa Putra.',
                'To build the mental resilience and awareness of the students of Volunteer Tanggap Bencana Universitas Nusa Putra in responding to every challenge they encounter.',
                'To improve capabilities, knowledge, quality, and skills in the field of Search and Rescue (SAR).',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Anniversery VTB', 'en' => 'VTB Anniversary'], 'timeline' => ['id' => 'November 2025', 'en' => 'November 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'PDKM', 'en' => 'PDKM'], 'timeline' => ['id' => 'November 2025', 'en' => 'November 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Rencana Tindak Lanjut (RTL)', 'en' => 'Rencana Tindak Lanjut (RTL) (Follow-Up Plan)'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'VTB Milenial', 'en' => 'VTB Milenial'], 'timeline' => ['id' => 'April 2026', 'en' => 'April 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'VTB Kasih', 'en' => 'VTB Kasih (VTB Compassion)'], 'timeline' => ['id' => 'April 2026', 'en' => 'April 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Pelatihan Teknik Kelola Organisasi (PTKO)', 'en' => 'Pelatihan Teknik Kelola Organisasi (PTKO) (Organizational Management Training)'], 'timeline' => ['id' => 'April 2026', 'en' => 'April 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Musyawarah Besar (MUBES)', 'en' => 'Musyawarah Besar (MUBES) (General Assembly)'], 'timeline' => ['id' => 'April 2026', 'en' => 'April 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/ghc/ (synced 2026-12-04)
    'ghc' => [
        'event_department' => 'UKM-GHC',
        'motto' => 'Bersatu untuk menciptakan harmoni yang indah',
        'overview' => [
            'id' => 'Genusian Harmony Choir (disingkat GHC) adalah sebuah unit kegiatan mahasiswa (UKM) di Universitas Nusa Putra yang bergerak di bidang seni vokal dan paduan suara. UKM ini menjadi wadah bagi mahasiswa-mahasiswi yang memiliki minat dan bakat bernyanyi, terutama dalam kolaborasi suara atau choir, serta ingin mengembangkan kemampuan musikal, teknik vokal, dan kerja tim di lingkungan kampus.',
            'en' => 'Genusian Harmony Choir (abbreviated as GHC) is a student activity unit (UKM) at Nusa Putra University dedicated to vocal arts and choral music. The unit serves as a platform for students with an interest in and talent for singing, particularly in vocal ensembles or choirs, who wish to develop their musical abilities, vocal technique, and teamwork within the campus environment.',
        ],
        'vision' => [
            'id' => [
                'Menjadikan paduan suara sebagai wadah yang menyenangkan dan inspiratif bagi setiap anggota untuk mengembangkan bakat vokal, mempererat persaudaraan, dan menyebarkan keindahan musik melalui harmoni suara.',
            ],
            'en' => [
                'To make the choir an enjoyable and inspiring platform for every member to develop their vocal talents, strengthen fellowship, and share the beauty of music through vocal harmony.',
            ],
        ],
        'mission' => [
            'id' => [
                'Menciptakan suasana latihan yang positif, santai, dan penuh semangat.',
                'Membangun kekompakan dan rasa kekeluargaan di antara seluruh anggota.',
            ],
            'en' => [
                'To create a positive, relaxed, and enthusiastic rehearsal atmosphere.',
                'To build cohesion and a sense of family among all members.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Pengukuhan Anggota', 'en' => 'Pengukuhan Anggota (Member Inauguration)'], 'timeline' => ['id' => 'November - Desember 2025', 'en' => 'November - December 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'GHC Perform', 'en' => 'GHC Perform'], 'timeline' => ['id' => 'Kondisional', 'en' => 'Conditional'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'GHC Simfoni Ramadhan', 'en' => 'GHC Simfoni Ramadhan'], 'timeline' => ['id' => 'Maret 2026', 'en' => 'March 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Musyawarah Besar (MUBES)', 'en' => 'Musyawarah Besar (MUBES)'], 'timeline' => ['id' => 'Juni/Agustus 2026', 'en' => 'June/August 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/lembaga-dakwah-kampus-ar-rasyid/ (synced 2026-12-04)
    'ldk' => [
        'event_department' => 'UKM-LDK',
        'motto' => 'Aktif, Positif, Produktif.',
        'overview' => [
            'id' => 'LDK Ar-Rasyid merupakan lembaga dakwah yang berstatus sebagai Unit Kegiatan Mahasiswa (UKM) di Universitas Nusa Putra. LDK Ar-Rasyid didirikan pada tanggal 27 Oktober 2020. Nama Ar-Rasyid diambil dari salah satu Asmaul Husna yang memiliki makna cerdas.',
            'en' => 'LDK Ar-Rasyid is an Islamic da\'wah organization with the status of a Student Activity Unit (UKM) at Nusa Putra University. LDK Ar-Rasyid was founded on October 27, 2020. The name Ar-Rasyid is taken from one of the Asmaul Husna (the Beautiful Names of Allah) and means "intelligent."',
        ],
        'vision' => [
            'id' => [
                '“Sebagai wadah positif bagi Mahasiswa Universitas Nusa Putra untuk melahirkan karakter mahasiswa yang rabbaniyah, ilmiyah dan bertanggung jawab”.',
            ],
            'en' => [
                '“To serve as a positive platform for Nusa Putra University students to develop students of rabbaniyah (God-conscious), ilmiyah (scholarly), and responsible character.”',
            ],
        ],
        'mission' => [
            'id' => [
                'Menghimpun, membina, dan mengarahkan anggota guna meningkatkan kualitas ruhiyah, fikriyah, jasadiyah dan perannya di lingkungan kampus Universitas Nusa Putra.',
                'Mengembangkan tsaqafah islamiyah, kecerdasan, dan kreativitas anggota.',
                'Melatih kedisiplinan dan tanggung jawab anggota untuk berperan aktif sesuai dengan potensi yang dimilikinya.',
            ],
            'en' => [
                'To gather, nurture, and guide members in order to improve their ruhiyah (spiritual), fikriyah (intellectual), and jasadiyah (physical) qualities, as well as their role within the Nusa Putra University campus community.',
                'To develop members\' tsaqafah islamiyah (Islamic knowledge and culture), intelligence, and creativity.',
                'To train members in discipline and responsibility so that they can play an active role in accordance with their individual potential.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Open Recruitment Anggota (OPERA)', 'en' => 'Open Recruitment Anggota (OPERA; Member Open Recruitment)'], 'timeline' => ['id' => 'Januari', 'en' => 'January'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Sedekah Anak Yatim dan Duafa (SENADA)', 'en' => 'Sedekah Anak Yatim dan Duafa (SENADA; Charity for Orphans and the Underprivileged)'], 'timeline' => ['id' => 'Maret', 'en' => 'March'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'KAMPUS', 'en' => 'KAMPUS'], 'timeline' => ['id' => 'Juni', 'en' => 'June'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Musyawarah Akbar (Musybar)', 'en' => 'Musyawarah Akbar (Musybar; Grand Assembly)'], 'timeline' => ['id' => 'Oktober', 'en' => 'October'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/nusa-putra-basketball/ (synced 2026-12-04)
    'basketball' => [
        'event_department' => 'UKM-BASKET',
        'work_plan' => [
            ['name' => ['id' => 'Latihan Rutin', 'en' => 'Regular Training'], 'timeline' => ['id' => 'Februari 2026', 'en' => 'February 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Friendly Match', 'en' => 'Friendly Match'], 'timeline' => ['id' => '2 Bulan 1 Kali', 'en' => 'Once Every 2 Months'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Nusa Putra CUP', 'en' => 'Nusa Putra CUP'], 'timeline' => ['id' => 'Desember 2026', 'en' => 'December 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Event', 'en' => 'Event'], 'timeline' => ['id' => 'Maret 2026', 'en' => 'March 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Hari Keakraban', 'en' => 'Hari Keakraban (Fellowship Day)'], 'timeline' => ['id' => 'Desember 2026', 'en' => 'December 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/rudal-fc/ (synced 2026-12-04)
    'rudal-fc' => [
        'event_department' => 'UKM-RUDAL',
        'work_plan' => [
            ['name' => ['id' => 'Summer Rain Camp (SRC)', 'en' => 'Summer Rain Camp (SRC)'], 'timeline' => ['id' => 'November - Desember', 'en' => 'November - December'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Liga Siswa', 'en' => 'Liga Siswa (Student League)'], 'timeline' => ['id' => 'Februari - Maret 2025', 'en' => 'February - March 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Genusian Cup', 'en' => 'Genusian Cup'], 'timeline' => ['id' => 'April - Mei 2026', 'en' => 'April - May 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Latihan Rutin', 'en' => 'Regular Training'], 'timeline' => ['id' => 'Tentatif', 'en' => 'Tentative'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Away Day (Uji Coba)', 'en' => 'Away Day (Trial Match)'], 'timeline' => ['id' => 'Tentatif', 'en' => 'Tentative'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/lingkung-seni-mahasiswa/ (synced 2026-12-04)
    'lisensi' => [
        'event_department' => 'UKM-LISENSI',
        'motto' => 'BERSATU DALAM INSPIRASI BERKARYA DALAM PERBEDAAN',
        'overview' => [
            'id' => 'UKM Lingkung Seni Mahasiswa (LISENSI) adalah wadah pengembangan bakat dan minat anggota, serta sebagai ajang kreatifitas untuk menggali potensi seni mahasiswa UNIVERSITAS NUSA PUTRA',
            'en' => 'The Lingkung Seni Mahasiswa (Student Arts Circle) Student Activity Unit (LISENSI) is a platform for developing members\' talents and interests, as well as a creative space for exploring the artistic potential of NUSA PUTRA UNIVERSITY students.',
        ],
        'vision' => [
            'id' => [
                'Menjadikan LISENSI sebagai wadah aspirasi dan aktualisasi diri bagi mahasiswa untuk mengembangkan kreativitas di bidang seni dan kepedulian terhadap lingkungan.',
            ],
            'en' => [
                'To establish LISENSI as a platform for students\' aspirations and self-actualization, enabling them to develop their creativity in the arts and their concern for the environment.',
            ],
        ],
        'mission' => [
            'id' => [
                'Memfasilitasi setiap anggota untuk mengasah bakat dan potensi diri di bidang seni.',
                'Meningkatkan kesadaran dan aksi nyata terhadap isulingkungan melalui program-program inovatif yang berdampak positif.',
                'membangun sinergi dan kolaborasi aktif dengan berbagai pihak untuk memperluas jangkauan dan dampak LISENSI.',
                'Menciptakan lingkungan organisasi yang suportif, transparan, dan partisipatif agar setiap anggota dapat merasa nyaman dan berkontribusi secara maksimal.',
            ],
            'en' => [
                'To facilitate every member in honing their talents and personal potential in the arts.',
                'To raise awareness of and take concrete action on environmental issues through innovative programs that create a positive impact.',
                'To build synergy and active collaboration with various stakeholders in order to broaden the reach and impact of LISENSI.',
                'To create a supportive, transparent, and participatory organizational environment in which every member feels comfortable and can contribute to their fullest potential.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Spektrum Event', 'en' => 'Spektrum Event'], 'timeline' => ['id' => 'Dalam sebulan 4 kali latihan rutin', 'en' => 'Four routine practice sessions per month'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Charity concert', 'en' => 'Charity Concert'], 'timeline' => ['id' => '15 – 17 April 2024', 'en' => '15 – 17 April 2024'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Seminar Kesenian', 'en' => 'Arts Seminar'], 'timeline' => ['id' => '22 November 2024 & 26 Januari 2025', 'en' => '22 November 2024 & 26 January 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Anniversary Lisensi ke 9', 'en' => 'LISENSI 9th Anniversary'], 'timeline' => ['id' => '13 Januari 2025', 'en' => '13 January 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Lisensi Fest', 'en' => 'Lisensi Fest'], 'timeline' => ['id' => '13 Juni 2025', 'en' => '13 June 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Sobat (Sobat Berbagi Tawa)', 'en' => 'Sobat (Sobat Berbagi Tawa – Friends Sharing Laughter)'], 'timeline' => ['id' => '1 Mar 2026', 'en' => '1 Mar 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/karate/ (synced 2026-12-04)
    'karate' => [
        'event_department' => 'UKM-KARATE',
        'overview' => [
            'id' => 'UKMK Karate merupakan wadah pengembangan minat serta bakat mahasiswa di bidang seni bela diri karate',
            'en' => 'UKMK Karate is a platform for developing students\' interests and talents in the martial art of karate.',
        ],
        'vision' => [
            'id' => [
                'Menjadikan UKM Karate yang berprestasi dan solid dalam mengembangkan potensi anggota, serta menjadikan wadah untuk membentuk pribadi yang tangguh dan berkarakter.',
            ],
            'en' => [
                'To make UKM Karate an accomplished and cohesive organization that develops its members\' potential, and to serve as a platform for shaping resilient individuals of strong character.',
            ],
        ],
        'mission' => [
            'id' => [
                'Mengasah bakat dan potensi anggota melalui latihan yang rutin baik bagi pemula maupun yang sudah berpengalaman.',
                'Meningkatkan teknik karate untuk meraih juara dari berbagai perlombaan.',
                'Menjadi sarana berbagi pengalaman antar mahasiswa untuk menumbuhkan solidaritas.',
                'Membekali dengan keterampilan bela diri sebagai bentuk perlindungan diri.',
            ],
            'en' => [
                'To hone members\' talents and potential through regular training for both beginners and experienced practitioners.',
                'To improve karate techniques in order to win championships in various competitions.',
                'To serve as a means for students to share experiences with one another and foster solidarity.',
                'To equip members with martial arts skills as a means of self-defense.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Latihan Rutin', 'en' => 'Regular Training'], 'timeline' => ['id' => 'Setiap 1 Minggu sekali', 'en' => 'Once a week'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Latihan Gabungan', 'en' => 'Joint Training'], 'timeline' => ['id' => 'Menyesuaikan', 'en' => 'To be determined'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Ujian sabuk', 'en' => 'Belt Examination'], 'timeline' => ['id' => 'Menyesuaikan', 'en' => 'To be determined'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Kejuaraan', 'en' => 'Championships'], 'timeline' => ['id' => 'Menyesuaikan', 'en' => 'To be determined'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/pencak-silat/ (synced 2026-12-04)
    'pencak-silat' => [
        'event_department' => 'UKM-SILAT',
        'motto' => 'Bisa ! Bisa! Juara!',
        'overview' => [
            'id' => 'UKM Pencak Silat ini secara resmi dibentuk pada tahun 2021 oleh KKA bersama rekan-rekan mahasiswa angkatan 2020 sebagai perintis. Kehadiran UKM ini diharapkan dapat menjadi sarana pengembangan potensi mahasiswa secara optimal, memperkuat pembinaan kegiatan kemahasiswaan, serta berkontribusi dalam menciptakan lingkungan kampus yang aktif, produktif, dan berdaya saing.',
            'en' => 'The Pencak Silat Student Activity Unit (UKM) was officially established in 2021 by KKA, together with students from the 2020 cohort as its founding members. The unit aims to serve as a means for students to develop their potential to the fullest, to strengthen the development of student activities, and to contribute to an active, productive, and competitive campus environment.',
        ],
        'vision' => [
            'id' => [
                'Mewujudkan UKM Pencak Silat sebagai wadah pembinaan dan pengembangan potensi mahasiswa dalam bidang pencak silat yang unggul, berprestasi, dan berkarakter, dengan menjunjung tinggi nilai sportivitas, kedisiplinan, persaudaraan, serta berperan aktif dalam melestarikan dan mengembangkan pencak silat sebagai warisan budaya bangsa di lingkungan kampus maupun masyarakat luas.',
            ],
            'en' => [
                'To establish the Pencak Silat Student Activity Unit (UKM) as a platform for nurturing and developing students\' potential in pencak silat, producing members who excel, achieve, and demonstrate strong character, while upholding the values of sportsmanship, discipline, and brotherhood, and actively contributing to the preservation and development of pencak silat as part of the nation\'s cultural heritage, both on campus and in the wider community.',
            ],
        ],
        'mission' => [
            'id' => [
                'Menyelenggarakan latihan rutin yang terarah dan berkesinambungan untuk meningkatkan kemampuan teknik dan fisik anggota.',
                'Membentuk karakter anggota yang disiplin, bertanggung jawab, dan menjunjung tinggi sportivitas.',
                'Mengembangkan potensi anggota dalam bidang prestasi melalui kejuaraan tingkat lokal, regional, maupun nasional.',
                'Menanamkan nilai-nilai moral, mental, dan etika pencak silat dalam kehidupan berorganisasi dan bermasyarakat.',
                'Melestarikan dan memperkenalkan pencak silat sebagai budaya bangsa di lingkungan kampus dan masyarakat luas.',
            ],
            'en' => [
                'To conduct structured and continuous routine training to improve members\' technical and physical abilities.',
                'To build members\' character so that they are disciplined and responsible and uphold the values of sportsmanship.',
                'To develop members\' competitive potential through local, regional, and national championships.',
                'To instill the moral, mental, and ethical values of pencak silat in organizational and community life.',
                'To preserve and promote pencak silat as part of the nation\'s culture on campus and in the wider community.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Latihan Rutin', 'en' => 'Routine Training'], 'timeline' => ['id' => 'Setiap 1 Minggu', 'en' => 'Weekly'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Malam Keakraban (Makrab)', 'en' => 'Malam Keakraban/Makrab (Fellowship Night)'], 'timeline' => ['id' => 'Desember 2025', 'en' => 'December 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Pusaka Pakuan Championship 2025', 'en' => 'Pusaka Pakuan Championship 2025'], 'timeline' => ['id' => 'Novenber 2025', 'en' => 'November 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'UIKA Champions 2025', 'en' => 'UIKA Champions 2025'], 'timeline' => ['id' => 'Desember 2025', 'en' => 'December 2025'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/nusa-putra-pecinta-alam-nusapala/ (synced 2026-12-04)
    'nusapala' => [
        'event_department' => 'UKM-NUSAPALA',
        'motto' => 'NUSAPA!! RIMBA NUSA!! SALAM RIMBA!! LESTARI!!',
        'overview' => [
            'id' => 'Organisasi pencinta alam Universitas Nusa Putra bernama Mahasiswa Pencinta Alam “NUSAPALA” diambil dari nama (NUSA) NUSA PUTRA (PALA) PECINTA ALAM. Organisasi ini didirikan di Universitas Nusa Putra Sukabumi pada tanggal 5 Mei 2014.',
            'en' => 'The nature-lovers organization of Nusa Putra University, named Mahasiswa Pencinta Alam “NUSAPALA” (Nature-Loving Students), takes its name from (NUSA) NUSA PUTRA and (PALA) PECINTA ALAM (Nature Lovers). The organization was founded at Nusa Putra University, Sukabumi, on May 5, 2014.',
        ],
        'vision' => [
            'id' => [
                'Terciptanya insan manusia yang lebih berakhlak mulia, berpola pikir luas, dan bertanggung jawab terhadap Lingkungannya, serta menjunjung tinggi nilai-nilai moral demi persatuan dan kesatuan untuk membangun karakteristik Organisasi NUSAPALA yang mandiri, berkualitas dan bermanfaat bagi masyarakat dan Tanah Air.',
            ],
            'en' => [
                'To foster individuals of noble character with broad perspectives and a sense of responsibility toward their environment, who uphold moral values for the sake of unity and solidarity, in order to build NUSAPALA as an independent, high-quality organization that benefits society and the nation.',
            ],
        ],
        'mission' => [
            'id' => [
                'Mengembangkan kemandirian dan eksistensi organisasi “NUSAPALA” di internal Kampus Universitas Nusa Putra Maupun di eksternal kampus Universitas Nusa Putra',
                'Menjalin dan memper erat rasa kekeluargaan yang harmonis antara sesama Pecinta Alam',
                'Menjadikan mahasiswa yang bertindak kritis dan berfikir universal terhadap kondisi lingkungan',
                'Berpartisipasi dalam aspek pelestarian Lingkungan, Masyarakat dan tanah Air.',
            ],
            'en' => [
                'To develop the independence and presence of the “NUSAPALA” organization both within and beyond the Nusa Putra University campus.',
                'To build and strengthen a harmonious sense of kinship among fellow nature lovers.',
                'To shape students who act critically and think broadly about environmental conditions.',
                'To participate in the preservation of the environment, society, and the nation.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'PRA DIKLAT', 'en' => 'PRA DIKLAT'], 'timeline' => ['id' => 'Desember - 2025', 'en' => 'December - 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'DIKLATSAR', 'en' => 'DIKLATSAR'], 'timeline' => ['id' => 'Februari - 2026', 'en' => 'February - 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'MABIM NUSAPALA', 'en' => 'MABIM NUSAPALA'], 'timeline' => ['id' => 'Maret - 2026', 'en' => 'March - 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Nusapala Mini Expedisi', 'en' => 'Nusapala Mini Expedition'], 'timeline' => ['id' => 'April - 2026', 'en' => 'April - 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Pengembaraan', 'en' => 'Pengembaraan (Wilderness Journey)'], 'timeline' => ['id' => 'Juli - 2026', 'en' => 'July - 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Anniversary Nusapala Ke-12', 'en' => '12th Nusapala Anniversary'], 'timeline' => ['id' => 'Agustus -2026', 'en' => 'August - 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/english-club/ (synced 2026-12-04)
    'english-club' => [
        'event_department' => 'UKM-ENGLISH',
        'motto' => 'Learning by Doing',
        'overview' => [
            'id' => 'English Club merupakan organisasi kemahasiswaan yang berfokus pada pengembangan kemampuan berbahasa Inggris mahasiswa. Organisasi ini hadir sebagai ruang aman bagi mahasiswa untuk belajar, berlatih, dan mengekspresikan diri dalam bahasa Inggris tanpa rasa takut akan kesalahan, sehingga setiap anggota dapat bertumbuh secara bertahap sesuai dengan kapasitasnya masing-masing.',
            'en' => 'English Club is a student organization dedicated to developing students\' English language skills. The organization serves as a safe space where students can learn, practice, and express themselves in English without fear of making mistakes, enabling each member to grow progressively in accordance with their individual capacity.',
        ],
        'vision' => [
            'id' => [
                'Menjadi organisasi kemahasiswaan yang unggul dalam membentuk mahasiswa yang percaya diri, komunikatif, dan berdampak melalui penguasaan bahasa Inggris.',
            ],
            'en' => [
                'To become an outstanding student organization in shaping confident, communicative, and impactful students through English language proficiency.',
            ],
        ],
        'mission' => [
            'id' => [
                'Menyediakan lingkungan belajar bahasa Inggris yang aktif, kreatif, dan kolaboratif.',
                'Mewujudkan peran English Club sebagai organisasi yang berdampak bagi lingkungan internal maupun eksternal kampus melalui berbagai kegiatan edukatif, kolaboratif, dan berorientasi pada kebermanfaatan sosial.',
                'Mengadakan berbagai perlombaan bahasa Inggris tingkat pelajar sebagai sarana menyalurkan minat, bakat, serta memperluas jejaring dan eksistensi English Club di tingkat regional maupun nasional.',
            ],
            'en' => [
                'To provide an active, creative, and collaborative English learning environment.',
                'To establish English Club as an organization that makes a meaningful impact both within and beyond the campus through a range of educational and collaborative activities oriented toward social benefit.',
                'To organize various English competitions for school students as a means of channeling their interests and talents, while expanding English Club\'s network and presence at both the regional and national levels.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Roadshow', 'en' => 'Roadshow'], 'timeline' => ['id' => '01 November 2025', 'en' => '01 November 2025'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Webinar Bahasa Inggris', 'en' => 'English Webinar'], 'timeline' => ['id' => 'Desember 2026', 'en' => 'December 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'English Club Goes to School', 'en' => 'English Club Goes to School'], 'timeline' => ['id' => 'Januari 2026', 'en' => 'January 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'English Club Gathering & 7th Anniversary', 'en' => 'English Club Gathering & 7th Anniversary'], 'timeline' => ['id' => 'Februari 2026', 'en' => 'February 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'English Summer Camp & Bootcamp', 'en' => 'English Summer Camp & Bootcamp'], 'timeline' => ['id' => 'Juni 2026', 'en' => 'June 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'English Fest', 'en' => 'English Fest'], 'timeline' => ['id' => 'Agustus 2026', 'en' => 'August 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/nusa-putra-badminton-club/ (synced 2026-12-04)
    'nbc' => [
        'event_department' => 'UKM-NBC',
        'motto' => 'Smash The Limit',
        'overview' => [
            'id' => 'Nusa Putra Badminton Club (NBC) merupakan Unit Kegiatan Mahasiswa (UKM) di Universitas Nusa Putra yang bergerak di bidang olahraga, khususnya cabang bulutangkis. Didirikan pada 2 November 2020, NBC berada di bawah naungan Universitas Nusa Putra dan menjadi wadah resmi bagi mahasiswa yang memiliki minat dan bakat dalam olahraga badminton, baik untuk pengembangan kemampuan dasar maupun peningkatan prestasi. Berlandaskan asas musyawarah dan kekeluargaan, Nusa Putra Badminton Club berperan dalam membina kemampuan teknis, menumbuhkan sportivitas, serta mempererat silaturahmi antar mahasiswa. Melalui program latihan, pembinaan, dan kegiatan kompetitif, NBC berkomitmen mendukung pengembangan potensi non-akademik mahasiswa serta berkontribusi dalam membawa nama baik Universitas Nusa Putra.',
            'en' => 'Nusa Putra Badminton Club (NBC) is a Student Activity Unit (UKM) at Nusa Putra University dedicated to sports, specifically badminton. Founded on November 2, 2020, NBC operates under the auspices of Nusa Putra University and serves as the official platform for students with an interest and talent in badminton, supporting both the development of fundamental skills and the pursuit of competitive achievement. Grounded in the principles of deliberation and kinship, Nusa Putra Badminton Club plays a role in developing technical skills, fostering sportsmanship, and strengthening bonds among students. Through training programs, coaching, and competitive activities, NBC is committed to supporting the development of students\' non-academic potential and to upholding the good name of Nusa Putra University.',
        ],
        'vision' => [
            'id' => [
                'Membangun Nusa Putra Badminton Club sebagai wadah pengembangan mahasiswa di bidang olahraga bulu tangkis melalui transformasi menyeluruh pada aspek keolahragaan dan organisasi.',
            ],
            'en' => [
                'To build Nusa Putra Badminton Club into a platform for student development in badminton through a comprehensive transformation of both its sporting and organizational aspects.',
            ],
        ],
        'mission' => [
            'id' => [
                'Mengembangkan minat dan bakat mahasiswa dalam olahraga bulu tangkis',
                'Meningkatkan kualitas dan kompetensi anggota',
                'Menumbuhkan budaya sportivitas, disiplin, dan rasa kekeluargaan',
                'Membangun jejaring dan kolaborasi dengan pihak internal maupun eksternal kampus',
                'Membangun kembali struktur organisasi yang solid, profesional, dan berkelanjutan',
            ],
            'en' => [
                'To develop students\' interests and talents in badminton',
                'To improve the quality and competence of members',
                'To foster a culture of sportsmanship, discipline, and kinship',
                'To build networks and collaborations with parties both within and outside the university',
                'To rebuild a solid, professional, and sustainable organizational structure',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'NBC Gathering', 'en' => 'NBC Gathering'], 'timeline' => ['id' => 'Nov-25', 'en' => 'Nov-25'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'NBC Goes to School', 'en' => 'NBC Goes to School'], 'timeline' => ['id' => 'Des-25', 'en' => 'Dec-25'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Latihan Gabungan', 'en' => 'Latihan Gabungan (Joint Training)'], 'timeline' => ['id' => 'Jan-26', 'en' => 'Jan-26'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Genusian Cup', 'en' => 'Genusian Cup'], 'timeline' => ['id' => 'Apr-26', 'en' => 'Apr-26'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Outbound', 'en' => 'Outbound'], 'timeline' => ['id' => 'Mei-26', 'en' => 'May-26'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'NBC Cup', 'en' => 'NBC Cup'], 'timeline' => ['id' => 'Jun-26', 'en' => 'Jun-26'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/persatuan-mahasiswa-kristen-katolik/ (synced 2026-12-04)
    'pmkk' => [
        'event_department' => 'UKM-PMKK',
        'overview' => [
            'id' => 'Persekutuan Mahasiswa Kristen dan Katolik Universitas Nusa Putra merupakan organisasi kemahasiswaan yang menjadi wadah persekutuan dan pembinaan rohani mahasiswa Kristen dan Katolik di lingkungan Universitas Nusa Putra. PMKK hadir sebagai komunitas yang berlandaskan kasih Kristus, tempat mahasiswa bertumbuh dalam iman, karakter, dan kepedulian terhadap sesama. Dengan mengusung tagline “It’s Sweet to Serve the Lord”, PMKK mengajak setiap anggota untuk melayani Tuhan dengan sukacita dan tanggung jawab, serta menghidupi nilai-nilai Kristiani dalam kehidupan akademik dan sosial. Melalui berbagai kegiatan rohani, pemuridan, dan kebersamaan, PMKK mendorong mahasiswa untuk menjadi pribadi yang takut akan Tuhan dan membawa dampak positif bagi lingkungan kampus dan masyarakat.',
            'en' => 'The Christian and Catholic Student Fellowship of Nusa Putra University (Persekutuan Mahasiswa Kristen dan Katolik, PMKK) is a student organization that serves as a forum for fellowship and spiritual development for Christian and Catholic students at Nusa Putra University. PMKK is a community grounded in the love of Christ, where students grow in faith, character, and care for others. Under the tagline “It’s Sweet to Serve the Lord”, PMKK encourages every member to serve the Lord with joy and responsibility and to live out Christian values in their academic and social lives. Through a range of spiritual activities, discipleship, and fellowship, PMKK encourages students to become God-fearing individuals who make a positive impact on the campus and the wider community.',
        ],
        'vision' => [
            'id' => [
                'Menciptakan dan mengembangkan Mahasiswa Kristiani dengan pemahaman tentang kebenaran Tuhan Yesus Kristus. Sehingga dapat menerapkan pengetahuan dan keterampilan yang dimiliki mahasiswa serta bertanggung jawab untuk memuliakan nama Tuhan dan kebaikan sesama manusia.',
            ],
            'en' => [
                'To nurture and develop Christian students with an understanding of the truth of the Lord Jesus Christ, so that they can apply their knowledge and skills and take responsibility for glorifying the name of the Lord and for the good of their fellow human beings.',
            ],
        ],
        'mission' => [
            'id' => [
                'Mengajak, membina, dan meningkatkan Mahasiswa Kristen dan Katolik Universitas Nusa Putra untuk giat dalam persekutuan.',
                'Menanamkan dan memelihara kehidupan yang rindu dalam melayani Tuhan dan sesama.',
                'Mengadakan kegiatan rutin yang menjadi sarana pertukaran pikiran dan ide-ide yang dapat mempererat tali persaudaraan dan membangun sikap kerohaniaan di lingkungan kampus.',
                'Menjadi Mahasiswa yang Takut akan Tuhan.',
            ],
            'en' => [
                'To invite, nurture, and encourage Christian and Catholic students of Nusa Putra University to participate actively in fellowship.',
                'To instill and sustain a life that longs to serve the Lord and others.',
                'To hold regular activities that serve as a means of exchanging thoughts and ideas, strengthening bonds of fellowship, and building spiritual character within the campus community.',
                'To be God-fearing students.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Kebaktian Penyambutan Mahasiswa Baru (KPMB)', 'en' => 'Kebaktian Penyambutan Mahasiswa Baru (KPMB) (New Student Welcome Service)'], 'timeline' => ['id' => '7-Nov-25', 'en' => '7-Nov-25'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Perayaan Natal', 'en' => 'Christmas Celebration'], 'timeline' => ['id' => '2-Jan-26', 'en' => '2-Jan-26'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Retreat Anggota Kecil', 'en' => 'Small Group Members\' Retreat'], 'timeline' => ['id' => '20-Mar-26', 'en' => '20-Mar-26'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Perayaan Paskah', 'en' => 'Easter Celebration'], 'timeline' => ['id' => '23-Apr-26', 'en' => '23-Apr-26'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Retreat Regenerasi Pengurus', 'en' => 'Board Regeneration Retreat'], 'timeline' => ['id' => '10-Sep-26', 'en' => '10-Sep-26'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Anniversary PMKK', 'en' => 'PMKK Anniversary'], 'timeline' => ['id' => '23-Sep-26', 'en' => '23-Sep-26'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/restex/ (synced 2026-12-04)
    'restex' => [
        'event_department' => 'UKM-RESTEX',
        'motto' => 'Where Ideas Become Reality',
        'overview' => [
            'id' => 'RESTEX (Rekayasa Teknologi) adalah Unit Kegiatan Mahasiswa Universitas Nusa Putra Yang Bergerak Di Bidang Teknologi Seperti Riset, Inovasi, dan Pengembangan Teknologi Modern.',
            'en' => 'RESTEX (Rekayasa Teknologi – Technology Engineering) is a Student Activity Unit of Nusa Putra University dedicated to the field of technology, including research, innovation, and the development of modern technology.',
        ],
        'vision' => [
            'id' => [
                'Menjadi wadah pengembangan dan inovasi teknologi yang unggul dan berdaya saing, serta berkontribusi nyata dalam kemajuan ilmu pengetahuan dan teknologi di tingkat nasional dan internasional.',
            ],
            'en' => [
                'To become an outstanding and competitive platform for technological development and innovation, making a tangible contribution to the advancement of science and technology at the national and international levels.',
            ],
        ],
        'mission' => [
            'id' => [
                'Awareness Rising (Peningkatan Kesadaran).',
                'Capacity Building (Membangun Kapasitas).',
                'Advokasi',
                'Menjalin Kerja Sama',
            ],
            'en' => [
                'Awareness Raising.',
                'Capacity Building.',
                'Advocacy',
                'Establishing Partnerships',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Open Recruitment Anggota Baru', 'en' => 'Open Recruitment of New Members'], 'timeline' => ['id' => '1 - 7 November 2025', 'en' => '1 - 7 November 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Workshop Tekhnologi(Robotika, LoT,Dsb)', 'en' => 'Technology Workshop (Robotics, IoT, etc.)'], 'timeline' => ['id' => '15 Januari 2026', 'en' => '15 January 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Restex Class', 'en' => 'Restex Class'], 'timeline' => ['id' => '16 November 2025', 'en' => '16 November 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Rapat Rutin Pengurus', 'en' => 'Regular Board Meeting'], 'timeline' => ['id' => '1 Desember 2025', 'en' => '1 December 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Musyawarah Besar', 'en' => 'Musyawarah Besar (General Assembly)'], 'timeline' => ['id' => '5 Agustus 2026', 'en' => '5 August 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Seminar Nasional', 'en' => 'National Seminar'], 'timeline' => ['id' => '1 Juni 2026', 'en' => '1 June 2026'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
        ],
    ],

    // Source: https://saac.nusaputra.ac.id/pramuka (synced 2026-12-04)
    'pramuka' => [
        'event_department' => 'UKM-PRAMUKA',
        'motto' => '"Satu hati, Satu jiwa, Satu racana"',
        'overview' => [
            'id' => 'Racana Universitas Nusa Putra merupakan salah satu Unit Kegiatan Mahasiswa (UKM) yang bergerak di bidang kepramukaan dan pengembangan karakter mahasiswa. Racana berperan sebagai wadah pelatihan generasi muda yang berlandaskan nilai-nilai Tri Satya dan Dasa Dharma Pramuka, dengan fokus pada pembentukan kepemimpinan, kedisiplinan, kemandirian, serta kepedulian sosial. Melalui berbagai kegiatan seperti pelatihan, pengabdian masyarakat, penjelajahan alam, dan aksi kemanusiaan, Racana Universitas Nusa Putra mendorong anggotanya untuk menjadi pribadi yang tangguh, bertanggung jawab, dan berkontribusi aktif bagi kampus maupun masyarakat luas.',
            'en' => 'Racana Universitas Nusa Putra is a Student Activity Unit (UKM) dedicated to scouting and student character development. Racana serves as a training platform for young people grounded in the values of the Tri Satya (Scout Promise) and Dasa Dharma (Ten Scout Laws), with a focus on building leadership, discipline, self-reliance, and social awareness. Through activities such as training programs, community service, outdoor expeditions, and humanitarian initiatives, Racana Universitas Nusa Putra encourages its members to become resilient, responsible individuals who actively contribute to both the campus and the wider community.',
        ],
        'vision' => [
            'id' => [
                'Menjadikan Pramuka Racana UNP sebagai wadah pengembangan dan menjadi anggota muda yang berkarakter, profesional, mandiri, dan siap membangun masyarakat.',
            ],
            'en' => [
                'To make Pramuka Racana UNP a platform for development that shapes young members of strong character who are professional, independent, and ready to contribute to the community.',
            ],
        ],
        'mission' => [
            'id' => [
                'Meningkatkan pelatihan jiwa yang berkarakter melalui dan pembekalan',
                'Melaksanakan pengabdian terhadap masyarakat',
                'Mengimplementasikan nilai trisatya dan dasa dharma',
            ],
            'en' => [
                'To strengthen character development through training and skills preparation.',
                'To carry out community service.',
                'To put the values of the Tri Satya and Dasa Dharma into practice.',
            ],
        ],
        'work_plan' => [
            ['name' => ['id' => 'Penerimaan Tamu Racana (PTR)', 'en' => 'Penerimaan Tamu Racana (PTR; Racana Guest Admission)'], 'timeline' => ['id' => 'Desember 2025', 'en' => 'December 2025'], 'status' => ['id' => 'Terlaksana', 'en' => 'Completed']],
            ['name' => ['id' => 'Pramuka Peduli', 'en' => 'Pramuka Peduli (Scouts Care)'], 'timeline' => ['id' => 'Maret 2026', 'en' => 'March 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Pramuka Mengabdi', 'en' => 'Pramuka Mengabdi (Scouts Serve)'], 'timeline' => ['id' => 'Mei 2026', 'en' => 'May 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Anniversary Pramuka Racana NSP', 'en' => 'Pramuka Racana NSP Anniversary'], 'timeline' => ['id' => 'April 2026', 'en' => 'April 2026'], 'status' => ['id' => '—', 'en' => '—']],
            ['name' => ['id' => 'Musyawarah Pramuka Racana NSP', 'en' => 'Musyawarah Pramuka Racana NSP (Racana NSP Scout General Assembly)'], 'timeline' => ['id' => 'Agustus 2026', 'en' => 'August 2026'], 'status' => ['id' => '—', 'en' => '—']],
        ],
    ],
];
