<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Web Application', 'Mobile App', 'Game', 'Desktop App', 'REST API'] as $name) {
            Category::updateOrCreate(['name' => $name], ['slug' => Str::slug($name)]);
        }
    }
}