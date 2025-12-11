<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;

class ProgramScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = Program::all();

        foreach ($programs as $program) {
            // create 2 schedules per program as example
            $program->schedules()->create([
                'batch' => 'Batch A',
                'registration_start' => now()->toDateString(),
                'registration_end' => now()->addDays(10)->toDateString(),
                'start_date' => now()->addDays(14)->toDateString(),
                'end_date' => now()->addDays(16)->toDateString(),
                'quota' => rand(10, 30),
            ]);

            $program->schedules()->create([
                'batch' => 'Batch B',
                'registration_start' => now()->addWeeks(1)->toDateString(),
                'registration_end' => now()->addWeeks(1)->addDays(7)->toDateString(),
                'start_date' => now()->addWeeks(2)->toDateString(),
                'end_date' => now()->addWeeks(2)->addDays(2)->toDateString(),
                'quota' => rand(10, 30),
            ]);
        }
    }
}
