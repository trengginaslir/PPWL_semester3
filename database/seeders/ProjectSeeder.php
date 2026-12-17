<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $categories   = Category::all();
        $technologies = Technology::all();

        $titles = [
            'Laravel Blog', 'RiftZone Tournament', 'AroundUS Zombie Game',
            'Toko Online Sederhana', 'Aplikasi Kasir', 'Sistem Absensi',
            'Portfolio Pribadi', 'Katalog Buku API', 'Aplikasi Catatan',
            'Dashboard Penjualan', 'Booking Lapangan', 'Rental Kamera',
            'Sistem Perpustakaan', 'Aplikasi Keuangan Pribadi', 'Manajemen Inventaris',
            'Portal Berita Kampus', 'Sistem Antrian Klinik', 'Aplikasi Todo List',
            'Marketplace UMKM', 'Sistem Penggajian', 'Reservasi Hotel',
            'Aplikasi Resep Masakan', 'Forum Diskusi Mahasiswa', 'Tracker Kebiasaan',
            'Sistem Penjadwalan Kuliah', 'Aplikasi Kos-Kosan', 'Dashboard Analitik Web',
            'Sistem Donasi Online', 'Aplikasi Kuis Interaktif', 'Pemesanan Tiket Event',
            'Sistem Penilaian Siswa', 'Aplikasi Pantau Stok Gudang', 'Katalog Produk Digital',
            'Sistem Pengaduan Warga', 'Aplikasi Jadwal Ibadah', 'Rental Mobil Online',
            'Aplikasi Toko Bunga', 'Sistem Manajemen Proyek', 'Aplikasi Belajar Coding',
            'Platform Lowongan Magang',
        ];

        foreach ($titles as $i => $title) {
            $baru = $i >= 12;

            // project baru dominan di kategori pertama biar filter tetap punya >9 hasil
            $category = ($baru && $i % 3 !== 0)
                ? $categories[0]
                : $categories[$i % $categories->count()];

            $project = Project::firstOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title'             => $title,
                    'category_id'       => $category->id,
                    'short_description' => $baru
                        ? "Aplikasi {$title} untuk mempermudah pengelolaan data."
                        : "Ringkasan singkat project {$title}.",
                    'description'       => $baru
                        ? "Aplikasi {$title} dibangun dengan Laravel. Fiturnya mencakup autentikasi, CRUD data, pencarian, dan laporan."
                        : "Deskripsi lengkap project {$title}.",
                    'status'            => ($i >= 10 && $i < 12) ? 'draft' : 'published',
                    'project_date'      => now()->subDays($i * 11)->toDateString(),
                    'is_featured'       => $i < 6,
                ]
            );

            if ($baru) {
                $ids = [
                    $technologies->firstWhere('slug', 'laravel')?->id ?? $technologies[0]->id,
                    $technologies->firstWhere('slug', 'php')?->id ?? $technologies[1]->id,
                    $technologies[($i + 2) % $technologies->count()]->id,
                ];
            } else {
                $ids = [
                    $technologies[$i % $technologies->count()]->id,
                    $technologies[($i + 1) % $technologies->count()]->id,
                    $technologies[($i + 3) % $technologies->count()]->id,
                ];
            }

            $project->technologies()->syncWithoutDetaching($ids);

            if (! $project->thumbnail) {
                $thumb = $this->ambilGambar($project->slug . '-thumb', 800, 600, 'thumbnails');

                if ($thumb) {
                    $project->update(['thumbnail' => $thumb]);
                }
            }

            if ($project->images()->count() === 0) {
                $jumlah = $baru ? 2 : 3;

                for ($n = 0; $n < $jumlah; $n++) {
                    $path = $this->ambilGambar($project->slug . '-g' . $n, 1200, 800, 'gallery');

                    if ($path) {
                        $project->images()->create([
                            'image'      => $path,
                            'sort_order' => $n,
                        ]);
                    }
                }
            }
        }

        Cache::forget('portfolio.featured');
    }

    private function ambilGambar(string $seed, int $w, int $h, string $dir): ?string
    {
        try {
            $res = Http::withoutVerifying()->timeout(30)
                ->get("https://picsum.photos/seed/{$seed}/{$w}/{$h}.jpg");
        } catch (\Throwable $e) {
            $this->command->warn('Gagal unduh gambar: ' . $e->getMessage());

            return null;
        }

        if (! $res->successful()) {
            $this->command->warn('Gagal unduh gambar, status ' . $res->status());

            return null;
        }

        $path = "projects/{$dir}/" . Str::random(24) . '.jpg';
        Storage::disk('public')->put($path, $res->body());

        return $path;
    }
}
