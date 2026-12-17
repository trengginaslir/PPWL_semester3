<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    public const MAX_GALLERY_IMAGES = 10;

    protected $fillable = [
        'title', 'slug', 'category_id', 'short_description', 'description',
        'status', 'project_date', 'is_featured', 'project_url',
        'repository_url', 'thumbnail',
    ];

    protected $casts = [
        'project_date' => 'date',
        'is_featured'  => 'boolean',
    ];

    public static function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'project';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class)
                    ->orderBy('sort_order');
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class)
                    ->withTimestamps();
    }

    public function technologies()
    {
        return $this->belongsToMany(Technology::class);
    }
}
