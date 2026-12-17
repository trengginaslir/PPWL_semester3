<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class SkillController extends Controller
{
    public function index()
    {
        return view('skills.index', [
            'skills' => Skill::withCount('projects')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('skills', 'name'),
            ],
        ], [
            'name.required' => 'Nama skill wajib diisi.',
            'name.max'      => 'Nama skill maksimal 100 karakter.',
            'name.unique'   => 'Nama skill sudah digunakan.',
        ]);

        Skill::create($validated);

        Cache::forget('portfolio.skills');

        return redirect()
            ->route('post.skills.index')
            ->with('success', 'Skill berhasil ditambahkan.');
    }

    public function edit(Skill $skill)
    {
        return view('skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        // 1. Validasi
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('skills', 'name')->ignore($skill->id),
            ],
        ], [
            'name.required' => 'Nama skill wajib diisi.',
            'name.max'      => 'Nama skill maksimal 100 karakter.',
            'name.unique'   => 'Nama skill sudah digunakan.',
        ]);

        // 2. Simpan ke database
        $skill->update($validated);

        // 3. Hapus cache lama
        Cache::forget('portfolio.skills');

        return redirect()
            ->route('post.skills.index')
            ->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill)
    {
        // Relasi di tabel project_skill ikut terhapus (cascadeOnDelete di migration).
        $skill->delete();

        Cache::forget('portfolio.skills');

        return redirect()
            ->route('post.skills.index')
            ->with('success', 'Skill berhasil dihapus.');
    }
}
