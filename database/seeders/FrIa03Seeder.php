<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UnitKompetensi;
use App\Models\FrIa03Pertanyaan;

class FrIa03Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = UnitKompetensi::all();

        foreach ($units as $unit) {
            // Delete existing just in case
            FrIa03Pertanyaan::where('unit_kompetensi_id', $unit->id)->delete();

            // Create dummy questions per unit
            FrIa03Pertanyaan::create([
                'unit_kompetensi_id' => $unit->id,
                'urutan' => 1,
                'pertanyaan' => 'Bagaimana Anda menentukan elemen desain yang sesuai untuk Desain Tersebut? (Referensi UK.1)',
            ]);
            FrIa03Pertanyaan::create([
                'unit_kompetensi_id' => $unit->id,
                'urutan' => 2,
                'pertanyaan' => 'Apakah Anda dapat menjelaskan proses pemilihan warna, tipografi, dan tata letak yang digunakan dalam desain ini? (Referensi UK.1)',
            ]);
            FrIa03Pertanyaan::create([
                'unit_kompetensi_id' => $unit->id,
                'urutan' => 3,
                'pertanyaan' => 'Apakah ada kendala dalam memenuhi design brief, dan bagaimana Anda mengatasinya? (Referensi UK.3)',
            ]);
            FrIa03Pertanyaan::create([
                'unit_kompetensi_id' => $unit->id,
                'urutan' => 4,
                'pertanyaan' => 'Bagaimana proses Anda dalam mengembangkan konsep awal hingga menciptakan karya desain akhir? (Referensi UK.4)',
            ]);
        }
    }
}
