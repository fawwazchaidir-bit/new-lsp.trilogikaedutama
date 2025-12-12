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
                'registration_start' => now()->toDateString(),
                'registration_end' => now()->addDays(10)->toDateString(),
                'event_start' => now()->addDays(14)->toDateString(),
                'event_end' => now()->addDays(16)->toDateString(),
                'quota' => rand(10, 30),
                'status' => 'open',
            ]);

            $program->schedules()->create([
                'registration_start' => now()->addWeeks(1)->toDateString(),
                'registration_end' => now()->addWeeks(1)->addDays(7)->toDateString(),
                'event_start' => now()->addWeeks(2)->toDateString(),
                'event_end' => now()->addWeeks(2)->addDays(2)->toDateString(),
                'quota' => rand(10, 30),
                'status' => 'open',
            ]);
        }
    }
}
