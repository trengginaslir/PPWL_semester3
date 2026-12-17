<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectImageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Project::with('images')->get() as $project) {
            $thumb = $this->ambilGambar(Str::random(10), 800, 600, 'thumbnails');

            if ($thumb) {
                if ($project->thumbnail) {
                    Storage::disk('public')->delete($project->thumbnail);
                }

                $project->update(['thumbnail' => $thumb]);
            }

            $jumlah = $project->images->count() ?: 3;

            for ($n = 0; $n < $jumlah; $n++) {
                $path = $this->ambilGambar(Str::random(10), 1200, 800, 'gallery');

                if (! $path) {
                    continue;
                }

                $lama = $project->images[$n] ?? null;

                if ($lama) {
                    Storage::disk('public')->delete($lama->image);
                    $lama->update(['image' => $path]);
                } else {
                    $project->images()->create([
                        'image'      => $path,
                        'sort_order' => $n,
                    ]);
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
