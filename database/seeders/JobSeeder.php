<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;
use Illuminate\Support\Str;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        for ($i=1; $i<=10; $i++){
            Job::create([
                'title' => "Dev Flutter $i",
                'company' => "Beltech $i",
                'location' => 'Cotonou',
                'description' => Str::random(120),
                'salary_min' => 300 + $i * 10,
                'salary_max' => 500 + $i * 10,
                'published_at' => now(),
            ]);
        }
    }
}
