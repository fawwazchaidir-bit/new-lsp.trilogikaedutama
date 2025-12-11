<?php

namespace Database\Seeders;

use App\Models\UnitKompetensi;
use App\Models\Schema as SchemaModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class UnitKompetensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Simple, easy-to-read seeder:
        // 1) load the backup file, 2) split it into JSON arrays, 3) iterate rows,
        //    track the last non-empty "Skema Pelatihan" as parent, 4) find-or-create Schema,
        //    5) insert UnitKompetensi with non-null `jenis_standar`.

        $path = database_path('seeders/backup/jsondata.json');
        if (!File::exists($path)) {
            $this->command?->info("UnitKompetensiSeeder: backup file not found: {$path}");
            return;
        }

        $text = File::get($path);

        // Split the file into chunks using a simple boundary that exists between arrays.
        $chunks = preg_split('/\]\s*[\r\n]+\s*\[/', $text);
        $arrays = [];
        foreach ($chunks as $i => $chunk) {
            $chunk = trim($chunk);
            if ($chunk === '' || $chunk === '[]') continue;
            if ($i !== 0) $chunk = '[' . $chunk;
            if ($i !== count($chunks) - 1) $chunk = $chunk . ']';
            $data = json_decode($chunk, true);
            if (is_array($data)) $arrays[] = $data;
        }

        $this->command?->info('UnitKompetensiSeeder: found ' . count($arrays) . ' array(s) in backup file.');

        // Build lookup of existing schemas keyed by normalized title
        $schemaLookup = SchemaModel::all()->keyBy(function ($s) {
            return $this->normalizeTitle($s->judul);
        })->toArray();

        $inserted = 0;
        $created = 0;

        foreach ($arrays as $rows) {
            $currentSkema = null;
            foreach ($rows as $row) {
                $skema = trim($row['Skema Pelatihan'] ?? '');
                $kode = trim($row['Kode Unit Kompetensi'] ?? '');
                $judul = trim($row['Judul Unit Kompetensi'] ?? '');

                if ($skema !== '') $currentSkema = $skema;

                // ignore empty/header rows
                if ($kode === '' && $judul === '') continue;
                if (empty($currentSkema)) continue; // no parent schema yet

                $norm = $this->normalizeTitle($currentSkema);
                $schema = $schemaLookup[$norm] ?? null;

                // loose match: try substring match
                if (!$schema) {
                    foreach ($schemaLookup as $k => $sObj) {
                        if ($k !== '' && (Str::contains($k, $norm) || Str::contains($norm, $k))) {
                            $schema = $sObj;
                            break;
                        }
                    }
                }

                // create schema when missing
                if (!$schema) {
                    $schema = SchemaModel::create([
                        'jenis' => 'Pelatihan',
                        'nomor' => $this->generateNextNomor(),
                        'judul' => $currentSkema,
                        'deskripsi' => null,
                        'status' => 'active',
                    ]);
                    $schemaLookup[$this->normalizeTitle($schema->judul)] = $schema;
                    $created++;
                }

                UnitKompetensi::create([
                    'kode' => $kode ?: null,
                    'judul' => $judul ?: null,
                    'jenis_standar' => $this->detectJenisStandard($kode),
                    // 'schema_id' => $schema->id,
                    'schema_id' => is_array($schema) ? $schema['id'] : $schema->id,
                ]);
                $inserted++;
            }
        }

        $this->command?->info("UnitKompetensiSeeder: inserted {$inserted} unit(s), created {$created} schema(s).");
    }

    /**
     * Normalize titles for lookup: lowercase, collapse whitespace
     */
    private function normalizeTitle($s)
    {
        $s = mb_strtolower(trim($s));
        $s = preg_replace('/\s+/u', ' ', $s);
        return $s;
    }

    /**
     * Generate next nomor like SCM-### based on existing nomor values.
     */
    private function generateNextNomor()
    {
        $rows = SchemaModel::whereNotNull('nomor')->pluck('nomor')->toArray();
        $max = 0;
        foreach ($rows as $r) {
            if (preg_match('/(\d+)$/', $r, $m)) {
                $n = (int)$m[1];
                if ($n > $max) $max = $n;
            }
        }
        $next = $max + 1;
        return 'SCM-'.str_pad($next, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Simple detector for `jenis_standar`. Currently defaults to 'SKKNI'.
     */
    private function detectJenisStandard($kode)
    {
        $k = strtoupper(trim((string)$kode));
        if ($k === '' || $k === null) return 'SKKNI';

        // Common prefixes (PAR, N, R, M, etc.) map to SKKNI for now
        return 'SKKNI';
    }
}
