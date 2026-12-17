<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TechnologySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Laravel', 'PHP', 'Tailwind CSS', 'MySQL', 'JavaScript', 'Bootstrap', 'Kotlin', 'Java', 'Vue'] as $name) {
            Technology::updateOrCreate(['name' => $name], ['slug' => Str::slug($name)]);
        }
    }
}