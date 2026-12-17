<div>
    <x-input-label for="title" value="Title" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
        :value="old('title', $project->title ?? '')" />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="5"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $project->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="category_id" value="Kategori" />
    <select id="category_id" name="category_id"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <option value="">Pilih kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $project->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="status" value="Status" />
    <select id="status" name="status"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <option value="published" @selected(old('status', $project->status ?? 'published') === 'published')>
            Published
        </option>
        <option value="draft" @selected(old('status', $project->status ?? 'published') === 'draft')>
            Draft
        </option>
    </select>
    <x-input-error :messages="$errors->get('status')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="short_description" value="Deskripsi Singkat" />
    <x-text-input id="short_description" name="short_description" type="text" class="mt-1 block w-full"
        :value="old('short_description', $project->short_description ?? '')" />
    <x-input-error :messages="$errors->get('short_description')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="project_date" value="Tanggal Project" />
    <x-text-input id="project_date" name="project_date" type="date" class="mt-1 block w-full"
        :value="old('project_date', isset($project) ? $project->project_date?->format('Y-m-d') : '')" />
    <x-input-error :messages="$errors->get('project_date')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="project_url" value="URL Project" />
    <x-text-input id="project_url" name="project_url" type="url" class="mt-1 block w-full"
        :value="old('project_url', $project->project_url ?? '')" />
    <x-input-error :messages="$errors->get('project_url')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="repository_url" value="URL Repository" />
    <x-text-input id="repository_url" name="repository_url" type="url" class="mt-1 block w-full"
        :value="old('repository_url', $project->repository_url ?? '')" />
    <x-input-error :messages="$errors->get('repository_url')" class="mt-2" />
</div>

<div class="mt-4">
    <label class="inline-flex items-center gap-2">
        <input type="hidden" name="is_featured" value="0">
        <input type="checkbox" name="is_featured" value="1"
               class="rounded border-gray-300"
               @checked(old('is_featured', $project->is_featured ?? false))>
        <span class="text-sm text-gray-700">Project unggulan (featured)</span>
    </label>
</div>

<div class="mt-4">
    <x-input-label value="Technologies" />
    @php
        $selectedTech = old('technologies', isset($project) ? $project->technologies->pluck('id')->all() : []);
    @endphp
    <div class="mt-2 grid grid-cols-2 sm:grid-cols-3 gap-2">
        @foreach ($technologies as $tech)
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="technologies[]" value="{{ $tech->id }}"
                       class="rounded border-gray-300"
                       @checked(in_array($tech->id, $selectedTech))>
                <span>{{ $tech->name }}</span>
            </label>
        @endforeach
    </div>
    <x-input-error :messages="$errors->get('technologies')" class="mt-2" />
</div>

<div class="mb-4">
    <label for="gallery" class="block font-medium text-sm text-gray-700">
        Gallery Project
    </label>

    <input
        type="file"
        name="gallery[]"
        id="gallery"
        multiple
        accept="image/*"
        class="mt-1 block w-full"
    >

    <p class="text-sm text-gray-500 mt-1">
        Pilih beberapa gambar sekaligus. Maksimal 10 gambar per project,
        lebar minimal 800 px.
    </p>

    @foreach ($errors->get('gallery') as $message)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @endforeach
    @foreach ($errors->get('gallery.*') as $messages)
        @foreach ($messages as $message)
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @endforeach
    @endforeach
</div>