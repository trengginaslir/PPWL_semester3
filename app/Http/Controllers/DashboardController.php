<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Daftar key cache portfolio yang dipantau di dashboard
    private const CACHE_KEYS = [
        'portfolio.featured',
        'portfolio.categories',
        'portfolio.skills',
        'portfolio.experiences',
        'portfolio.educations',
    ];

    public function index()
    {
        return view('post.dashboard', [
            'totalProjects'     => Project::count(),
            'totalCategories'   => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills'       => Skill::count(),

            //jumlah project berdasarkan status
            'totalPublished'    => Project::where('status', 'published')->count(),
            'totalDraft'        => Project::where('status', 'draft')->count(),

            //jumlah pesan masuk dan yang belum dibaca
            'totalMessages'     => Contact::count(),
            'unreadMessages'    => Contact::where('is_read', false)->count(),

            //5 skill yang paling banyak dipakai project
            'topSkills'         => Skill::withCount('projects')
                                        ->orderByDesc('projects_count')
                                        ->take(5)
                                        ->get(),

            //jumlah project pada setiap kategori
            'categories'        => Category::withCount('projects')
                                        ->orderByDesc('projects_count')
                                        ->get(),

            'latestProjects'    => Project::with('category')->latest()->take(5)->get(),

            //status cache: true jika key tersimpan
            'cacheStatus'       => collect(self::CACHE_KEYS)
                                        ->mapWithKeys(fn ($key) => [$key => Cache::has($key)]),

            //jumlah job yang menunggu dan yang gagal
            'pendingJobs'       => DB::table('jobs')->count(),
            'failedJobs'        => DB::table('failed_jobs')->count(),
        ]);
    }

    public function clearCache()
    {
        // Hanya hapus key portfolio, counter throttle tidak ikut terhapus
        foreach (self::CACHE_KEYS as $key) {
            Cache::forget($key);
        }

        return redirect()
            ->route('post.dashboard')
            ->with('success', 'Cache portfolio berhasil dibersihkan.');
    }
}