<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SchemaSeeder extends Seeder
{
    public function run()
    {
        DB::table('schemas')->insert([
            [
                'jenis' => 'Pelatihan',
                'nomor' => 'SCM-001',
                'judul' => 'Junior Web Developer',
                'deskripsi' => 'Pelatihan pengembangan aplikasi web dasar.',
                'gelar_non_akademik' => 'Junior Web Developer',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis' => 'Pelatihan',
                'nomor' => 'SCM-002',
                'judul' => 'Digital Marketing Specialist',
                'deskripsi' => 'Pelatihan pemasaran digital dan strategi media sosial.',
                'gelar_non_akademik' => 'Digital Marketing Specialist',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis' => 'Sertifikasi',
                'nomor' => 'SCM-003',
                'judul' => 'Network Administrator',
                'deskripsi' => 'Sertifikasi administrasi jaringan komputer.',
                'gelar_non_akademik' => 'Network Administrator',
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis' => 'Sertifikasi',
                'nomor' => 'SCM-004',
                'judul' => 'Graphic Designer',
                'deskripsi' => 'Sertifikasi desain grafis dan multimedia.',
                'gelar_non_akademik' => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis' => 'Pelatihan',
                'nomor' => 'SCM-005',
                'judul' => 'Mobile App Developer',
                'deskripsi' => 'Pelatihan pembuatan aplikasi mobile Android/iOS.',
                'gelar_non_akademik' => 'Mobile App Developer',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Tambahkan data dari backup JSON (jika ada)
        $jsonPath = database_path('seeders/backup/jsondata.json');
        if (file_exists($jsonPath)) {
            $content = file_get_contents($jsonPath);

            // Cari semua nilai dari kunci "Skema Pelatihan" dalam file
            $matches = [];
            preg_match_all('/"Skema Pelatihan"\s*:\s*"([^"]*)"/i', $content, $matches);

            if (!empty($matches[1])) {
                $titles = array_unique(array_map('trim', $matches[1]));

                // Start numbering after the current number of records to avoid NULL for 'nomor'
                $next = DB::table('schemas')->count();

                foreach ($titles as $title) {
                    if ($title === '') continue; // lompat jika kosong

                    // Cek apakah sudah ada di tabel
                    $exists = DB::table('schemas')->where('judul', $title)->exists();
                    if ($exists) continue;

                    // Generate a non-null nomor in format SCM-###
                    $next++;
                    $nomor = 'SCM-'.str_pad($next, 3, '0', STR_PAD_LEFT);

                    DB::table('schemas')->insert([
                        'jenis' => 'Pelatihan',
                        'nomor' => $nomor,
                        'judul' => $title,
                        'deskripsi' => null,
                        'gelar_non_akademik' => null,
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
