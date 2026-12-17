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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        Schema::table('technologies', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        $this->fillSlugs('categories');
        $this->fillSlugs('technologies');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });

        Schema::table('technologies', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }

    private function fillSlugs(string $tableName): void
    {
        $used = [];
        foreach (DB::table($tableName)->orderBy('id')->get(['id', 'name']) as $row) {
            $base = Str::slug($row->name) ?: 'item';
            $slug = $base;
            $i = 2;
            while (in_array($slug, $used)) {
                $slug = $base . '-' . $i++;
            }
            $used[] = $slug;

            DB::table($tableName)->where('id', $row->id)->update(['slug' => $slug]);
        }
    }
};
