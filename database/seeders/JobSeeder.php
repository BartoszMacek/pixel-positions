<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $tags = Tag::factory(3)->create();

        Job::factory(20)->create()->each(fn ($job) => $job->tags()->attach($tags));

        Job::inRandomOrder()->limit(3)->update(['featured' => true]);
    }
}
