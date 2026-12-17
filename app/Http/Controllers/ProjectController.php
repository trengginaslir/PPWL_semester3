<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::with('category', 'technologies')
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")))
            ->when(in_array($request->status, ['draft', 'published']), fn ($q) =>
                $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create', [
            'categories'   => Category::orderBy('name')->get(),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        $technologyIds = $validated['technologies'] ?? [];

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        $project = Project::create([
            'title'             => $validated['title'],
            'slug'              => Project::makeUniqueSlug($validated['title']),
            'short_description' => $validated['short_description'] ?? null,
            'description'       => $validated['description'],
            'category_id'       => $validated['category_id'],
            'status'            => $validated['status'],
            'project_date'      => $validated['project_date'] ?? null,
            'is_featured'       => $request->boolean('is_featured'),
            'project_url'       => $validated['project_url'] ?? null,
            'repository_url'    => $validated['repository_url'] ?? null,
            'thumbnail'         => $validated['thumbnail'] ?? null,
        ]);

        $project->technologies()->attach($technologyIds);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $image) {
                $path = $image->store('projects/gallery', 'public');

                $project->images()->create([
                    'image'      => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        Cache::forget('portfolio.featured');

        return redirect()
            ->route('post.projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    public function show(Project $project)
    {
        $project->load(['category', 'images', 'technologies']);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $project->load('images', 'technologies');

        return view('projects.edit', [
            'project'      => $project,
            'categories'   => Category::orderBy('name')->get(),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $validated = $this->validated($request, $project);

        $technologyIds = $validated['technologies'] ?? [];

        if ($request->hasFile('gallery')) {
            $sisaSlot = Project::MAX_GALLERY_IMAGES - $project->images()->count();

            if (count($request->file('gallery')) > $sisaSlot) {
                return back()
                    ->withErrors([
                        'gallery' => 'Gallery project maksimal ' . Project::MAX_GALLERY_IMAGES
                            . ' gambar. Sisa slot saat ini: ' . max($sisaSlot, 0) . '.',
                    ])
                    ->withInput();
            }
        }

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }

            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        $slug = ($project->title !== $validated['title'] || ! $project->slug)
            ? Project::makeUniqueSlug($validated['title'], $project->id)
            : $project->slug;

        $project->update([
            'title'             => $validated['title'],
            'slug'              => $slug,
            'short_description' => $validated['short_description'] ?? null,
            'description'       => $validated['description'],
            'category_id'       => $validated['category_id'],
            'status'            => $validated['status'],
            'project_date'      => $validated['project_date'] ?? null,
            'is_featured'       => $request->boolean('is_featured'),
            'project_url'       => $validated['project_url'] ?? null,
            'repository_url'    => $validated['repository_url'] ?? null,
            'thumbnail'         => $validated['thumbnail'] ?? $project->thumbnail,
        ]);

        $project->technologies()->sync($technologyIds);

        if ($request->hasFile('gallery')) {
            $currentOrder = $project->images()->max('sort_order') ?? -1;

            foreach ($request->file('gallery') as $index => $image) {
                $path = $image->store('projects/gallery', 'public');

                $project->images()->create([
                    'image'      => $path,
                    'sort_order' => $currentOrder + $index + 1,
                ]);
            }
        }

        Cache::forget('portfolio.featured');
        return redirect()
            ->route('post.projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->delete();

        Cache::forget('portfolio.featured');

        return redirect()
            ->route('post.projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }

    private function validated(Request $request, ?Project $project = null): array
    {
        return $request->validate([
            'title' => [
                'required', 'max:200',
                Rule::unique('projects', 'title')->ignore($project?->id),
            ],
            'short_description' => 'nullable|max:255',
            'description'       => 'required',
            'category_id'       => 'required|exists:categories,id',
            'status'            => 'required|in:draft,published',
            'project_date'      => 'nullable|date',
            'is_featured'       => 'nullable|boolean',
            'project_url'       => 'nullable|url|max:255',
            'repository_url'    => 'nullable|url|max:255',

            'technologies'   => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',

            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:min_width=400,min_height=300',
            ],

            'gallery'   => 'nullable|array|max:' . Project::MAX_GALLERY_IMAGES,
            'gallery.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
                'dimensions:min_width=800',
            ],
        ], [
            'gallery.max'          => 'Gambar gallery maksimal ' . Project::MAX_GALLERY_IMAGES . ' per project.',
            'gallery.*.dimensions' => 'Lebar gambar gallery minimal 800 px.',
        ]);
    }
}