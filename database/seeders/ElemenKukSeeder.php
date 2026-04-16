<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UnitKompetensi;
use App\Models\ElemenKompetensi;
use App\Models\KriteriaUnjukKerja;
use Faker\Factory as Faker;

class ElemenKukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('id_ID');

        $units = UnitKompetensi::all();

        if ($units->isEmpty()) {
            $this->command->info('Tidak ada Unit Kompetensi. Silakan jalankan UnitKompetensiSeeder terlebih dahulu atau buat Skema & Unit.');
            return;
        }

        foreach ($units as $unit) {
            $this->command->info("Membuat Elemen untuk Unit: {$unit->kode} - {$unit->judul}");
            
            // Randomly create 3-6 Elemen for each Unit
            $elemenCount = rand(3, 6);
            for ($i = 1; $i <= $elemenCount; $i++) {
                $elemen = ElemenKompetensi::create([
                    'unit_kompetensi_id' => $unit->id,
                    'judul' => 'Elemen ' . $i . ': ' . ucfirst($faker->words(rand(3, 6), true)),
                ]);

                // Randomly create 2-5 KUK for each Elemen
                $kukCount = rand(2, 5);
                for ($j = 1; $j <= $kukCount; $j++) {
                    KriteriaUnjukKerja::create([
                        'elemen_kompetensi_id' => $elemen->id,
                        'pernyataan' => 'Mampu ' . $faker->words(rand(4, 8), true) . ' dengan standar ' . $faker->word,
                    ]);
                }
            }
        }

        $this->command->info('Berhasil melakukan generate data Elemen & KUK dengan jumlah banyak.');
    }
}
