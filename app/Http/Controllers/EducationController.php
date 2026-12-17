<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EducationController extends Controller
{
    public function index()
    {
        return view('educations.index', [
            'educations' => Education::orderByDesc('start_year')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Education::create($this->validated($request));
        Cache::forget('portfolio.educations');

        return back()->with('success', 'Pendidikan ditambahkan.');
    }

    public function update(Request $request, Education $education)
    {
        $education->update($this->validated($request));
        Cache::forget('portfolio.educations');

        return back()->with('success', 'Pendidikan diperbarui.');
    }

    public function destroy(Education $education)
    {
        $education->delete();
        Cache::forget('portfolio.educations');

        return back()->with('success', 'Pendidikan dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'school'     => 'required|max:150',
            'major'      => 'nullable|max:150',
            'start_year' => 'required|integer|min:1990|max:2100',
            'end_year'   => 'nullable|integer|max:2100|gte:start_year',
        ]);
    }
}
