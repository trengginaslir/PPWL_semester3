<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
            $table->string('short_description')->nullable()->after('slug');
            $table->date('project_date')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('project_url')->nullable();
            $table->string('repository_url')->nullable();
        });

        $used = [];
        foreach (DB::table('projects')->orderBy('id')->get(['id', 'title']) as $row) {
            $base = Str::slug($row->title) ?: 'project';
            $slug = $base;
            $i = 2;
            while (in_array($slug, $used)) {
                $slug = $base . '-' . $i++;
            }
            $used[] = $slug;
            DB::table('projects')->where('id', $row->id)->update(['slug' => $slug]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']); 
            $table->dropColumn([
                'slug', 'short_description', 'project_date',
                'is_featured', 'project_url', 'repository_url',
            ]);
        });
    }
};
