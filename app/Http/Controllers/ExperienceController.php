<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ExperienceController extends Controller
{
    public function index()
    {
        return view('experiences.index', [
            'experiences' => Experience::orderByDesc('start_year')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Experience::create($this->validated($request));
        Cache::forget('portfolio.experiences');

        return back()->with('success', 'Experience ditambahkan.');
    }

    public function update(Request $request, Experience $experience)
    {
        $experience->update($this->validated($request));
        Cache::forget('portfolio.experiences');

        return back()->with('success', 'Experience diperbarui.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();
        Cache::forget('portfolio.experiences');

        return back()->with('success', 'Experience dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'position'   => 'required|max:100',
            'company'    => 'required|max:100',
            'start_year' => 'required|integer|min:1990|max:2100',
            'end_year'   => 'nullable|integer|max:2100|gte:start_year',
        ]);
    }
}
