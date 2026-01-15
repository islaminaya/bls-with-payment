<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CandidateCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $candidates = Candidate::all();
        foreach ($candidates as $candidate) {
            $candidate->courses()->attach([
                'course_id' => Course::query()->inRandomOrder()->first()->id
            ], [
                'receipt_path' => fake()->url()
            ]);
        }
    }
}
