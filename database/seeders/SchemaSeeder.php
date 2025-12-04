<?php

namespace Database\Seeders;

use App\Models\Schema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class SchemaSeeder extends Seeder
{
    
    public function run(): void
    {
        $json = File::get(database_path('seeders/backup/schema.json'));
        $schemas = json_decode($json, true);

        foreach ($schemas as $schema) {
            
            Schema::create($schema);
        }
    }
}

// use Illuminate\Database\Seeder;
// use App\Models\Schema;

//     class SchemaSeeder extends Seeder
//     {
//         public function run()
//         {
//             Schema::create([
//                 'code' => 'TOT-LV4',
//                 'title' => 'Training of Trainers Metodologi Pelatihan',
//                 'subtitle' => 'KKNI Level 4 – Instruktur',
//                 'description' => 'Pelatihan berbasis kompetensi untuk calon instruktur profesional.',
//                 'reference' => 'SKKNI Nomor 333 Tahun 2020',
//                 'total_hours' => 16,
//             ]);
//         }
//     }
