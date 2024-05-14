<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $json = File::get(database_path('seeders/backup/programs.json'));
        $programs = json_decode($json, true);
        
        foreach ($programs as $program) {
            // Lakukan sesuatu, misalnya menyimpan ke dalam basis data
            Program::create($program);
        }
       
    }
}
