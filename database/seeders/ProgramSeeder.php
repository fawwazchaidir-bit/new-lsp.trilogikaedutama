<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;
use Illuminate\Support\Str;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            [
                'title' => 'Pelatihan Instruktur',
                'content' => 'Pelatihan untuk mengembangkan kemampuan instruktur di bidang pendidikan dan training.',
                'image' => null,
                'rundown' => null,
                'status' => 'active',
                'harga' => '1500000',
                'harga_dp' => '500000',
                'link' => null,
            ],
            [
                'title' => 'Demi Chief',
                'content' => 'Program Demi Chief: pengembangan kepemimpinan dan manajemen untuk posisi menengah.',
                'image' => null,
                'rundown' => null,
                'status' => 'active',
                'harga' => '2500000',
                'harga_dp' => '750000',
                'link' => null,
            ],
            [
                'title' => 'Desa Wisata',
                'content' => 'Pelatihan pengembangan desa wisata: pengelolaan destinasi, homestay, dan pemasaran lokal.',
                'image' => null,
                'rundown' => null,
                'status' => 'inactive',
                'harga' => '1200000',
                'harga_dp' => '300000',
                'link' => null,
            ],
            [
                'title' => 'Pelatihan Dasar Kepelatihan',
                'content' => 'Program dasar untuk calon pelatih dan fasilitator.',
                'image' => null,
                'rundown' => null,
                'status' => 'active',
                'harga' => '900000',
                'harga_dp' => '300000',
                'link' => null,
            ],
        ];

        foreach ($programs as $p) {
            $program = Program::create(array_merge($p, [
                'slug' => Str::slug($p['title']) . '-' . Str::random(5),
            ]));

            // Keep programs for schedule seeder or seeder below
        }
    }
}

