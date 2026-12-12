<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project; 

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    Project::create([
        'title' => 'Aplikasi Kasir',
        'slug' => 'aplikasi-kasir',
        'description' => 'Sistem kasir berbasis web untuk UMKM.',
        'tech_stack' => 'Laravel, MySQL, Tailwind',
        'demo_url' => 'https://example.com',
        'repo_url' => 'https://github.com/username/kasir',
    ]);
}
}
