<?php

namespace Database\Seeders;

use App\Models\Asesmen;
use App\Models\AsesmenDetailKuk;
use App\Models\DataSertifikasi;
use App\Models\Schema;
use App\Models\User;
use App\Models\UserData;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UserAsesmenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Data CONTOH untuk pengembangan; tidak pernah dijalankan di production.
     *
     * @return void
     */
    public function run()
    {
        if (app()->isProduction()) {
            $this->command?->warn('UserAsesmenSeeder dilewati: data contoh tidak dibuat di production.');

            return;
        }

        $faker = Faker::create('id_ID');

        // Pastikan role asesor dan guest ada
        Role::firstOrCreate(['name' => 'asesor']);
        Role::firstOrCreate(['name' => 'guest']);

        // Password asesor contoh: dari SEED_ASESOR_PASSWORD, atau acak dan dicetak sekali.
        $passwordAsesor = (string) config('seeding.passwords.asesor');
        $passwordAcak = trim($passwordAsesor) === '';
        if ($passwordAcak) {
            $passwordAsesor = Str::random(20);
        }

        // Buat 2 Asesor Simulasi
        $asesors = collect();
        $asesorBaru = [];
        for ($i = 1; $i <= 2; $i++) {
            $user = User::firstOrCreate(
                ['email' => "asesor{$i}@gmail.com"],
                [
                    'name' => 'Asesor ' . $i,
                    'email_verified_at' => now(),
                    'password' => Hash::make($passwordAsesor),
                    'remember_token' => Str::random(10)
                ]
            );

            if ($user->wasRecentlyCreated) {
                $asesorBaru[] = $user->email;
            }

            // Bypass existing role if assigned
            if (!$user->hasRole('asesor')) {
                $user->assignRole('asesor');
            }

            $asesors->push($user);
        }

        if ($passwordAcak && $asesorBaru !== []) {
            $this->command?->warn('Password acak asesor contoh, dicetak SEKALI ini saja: ' . $passwordAsesor);
        }

        // Ambil Skema yang aktif (termasuk relasinya)
        $schemas = Schema::with('unitKompetensis.elemenKompetensis.kriteriaUnjukKerjas')->get();

        if ($schemas->isEmpty()) {
            $this->command->info('Tidak ada Skema untuk dihubungkan. Jalankan SchemaSeeder dkk terlebih dahulu.');
            return;
        }

        $this->command->info('Mulai membuat 15 Peserta (APL-01 dan APL-02)...');

        // Buat 15 Peserta (Guest) secara massal beserta APL-01 & APL-02 nya
        for ($i = 1; $i <= 15; $i++) {
            $user = User::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'email_verified_at' => now(),
                // Peserta contoh tidak dipakai untuk login (pakai akun guest dari UserSeeder).
                'password' => Hash::make(Str::random(32)),
                'remember_token' => Str::random(10)
            ]);
            $user->assignRole('guest');

            // Data Pribadi Peserta
            UserData::create([
                'user_id' => $user->id,
                'nama' => $user->name,
                'alamat' => $faker->address,
                'telepon' => $faker->phoneNumber,
                'provinsi' => $faker->state,
                'kabupaten' => $faker->city,
                'kecamatan' => $faker->citySuffix,
                'kalurahan' => $faker->streetName,
                'kode_pos' => $faker->postcode,
                'pendidikan' => $faker->randomElement(['SMA', 'D3', 'S1', 'S2']),
                'nama_sekolah' => 'Universitas ' . $faker->word,
                'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                'tempat_lahir' => $faker->city,
                'tanggal_lahir' => $faker->date('Y-m-d', '2000-01-01'),
                'warga_negara' => 'Indonesia',
                'nik' => $faker->numerify('################'),
            ]);

            // APL-01: Pendaftaran Sertifikasi
            $schema = $schemas->random();
            $statusSertifikasi = $faker->randomElement(['diterima', 'daftar', 'tidak diterima']);

            $dataSertifikasi = DataSertifikasi::create([
                'user_id' => $user->id,
                'schema_id' => $schema->id,
                'tujuan' => 'Sertifikasi',
                'status' => $statusSertifikasi,
            ]);

            // APL-02: Jika APL-01 diterima, maka buat APL-02 (Asesmen Mandiri)
            if ($statusSertifikasi === 'diterima') {
                $asesor = $asesors->random();
                $isSubmitted = $faker->boolean(80); // 80% asesi sudah men-submit APL-02
                
                $asesmen = Asesmen::create([
                    'user_id' => $user->id,
                    'schema_id' => $schema->id,
                    'asesor_id' => $asesor->id,
                    'tgl_asesi_setuju' => $isSubmitted ? now()->subDays(rand(1, 5)) : null,
                    'tgl_asesor_setuju' => null, // Kosong agar asesor betulan bisa mereview
                    'hasil_asesmen' => null,
                    'catatan_asesor' => null,
                ]);

                // Isi KUK di APL-02
                foreach ($schema->unitKompetensis as $unit) {
                    foreach ($unit->elemenKompetensis as $elemen) {
                        foreach ($elemen->kriteriaUnjukKerjas as $kuk) {
                            AsesmenDetailKuk::create([
                                'asesmen_id' => $asesmen->id,
                                'kriteria_unjuk_kerja_id' => $kuk->id,
                                'status_kompeten' => $isSubmitted ? $faker->randomElement(['K', 'K', 'K', 'BK']) : null, // Sengaja byk K
                                'bukti_pendukung' => $isSubmitted ? 'Link_bukti_valid.pdf' : null,
                            ]);
                        }
                    }
                }
            }
        }

        $this->command->info('Berhasil membuat dummy User, UserData, APL-01 (Data Sertifikasi), dan APL-02 (Asesmen) dengan KUK-nya.');
    }
}
