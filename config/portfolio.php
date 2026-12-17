<?php

// Data diri yang tampil di halaman home dan footer.
// Ubah nilai di sini (atau isi PORTFOLIO_NAME, PORTFOLIO_HEADLINE, PORTFOLIO_BIO di .env).
return [
    'name'     => env('PORTFOLIO_NAME', 'Trengginas'),
    'headline' => env('PORTFOLIO_HEADLINE', 'Web Developer'),
    'bio'      => env('PORTFOLIO_BIO', 'Saya membangun aplikasi web dengan Laravel. Di sini kamu bisa melihat project, keahlian, dan pengalaman saya.'),
];
