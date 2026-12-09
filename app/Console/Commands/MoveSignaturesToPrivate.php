<?php

namespace App\Console\Commands;

use App\Support\Signatures;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Pindahkan tanda tangan lama dari disk public ke private. Dijalankan sekali saat deploy,
 * aman diulang. File yang bukan gambar (misalnya .php) dipindahkan ke folder karantina
 * di disk private sebagai barang bukti, bukan dihapus.
 */
class MoveSignaturesToPrivate extends Command
{
    private const QUARANTINE = 'karantina-signatures';

    protected $signature = 'signatures:move-to-private';

    protected $description = 'Pindahkan file tanda tangan dari folder publik ke disk private';

    public function handle(): int
    {
        $public = Storage::disk('public');
        $private = Storage::disk('private');
        $moved = 0;
        $quarantined = [];

        foreach ($public->allFiles(Signatures::DIRECTORY) as $path) {
            $content = $public->get($path);
            $isImage = preg_match('/\.(png|jpe?g|gif)$/i', $path) === 1 && @getimagesizefromstring($content) !== false;
            $target = $isImage ? $path : self::QUARANTINE.'/'.basename($path);

            if (! $private->put($target, $content) && ! $private->exists($target)) {
                $this->error("Gagal menyalin {$path}; file dibiarkan di tempatnya.");

                return self::FAILURE;
            }

            $public->delete($path);
            $isImage ? $moved++ : $quarantined[] = $path;
        }

        $this->info("Dipindahkan ke disk private: {$moved} file.");

        if ($quarantined !== []) {
            $this->error('PERINGATAN: ada file BUKAN gambar di folder tanda tangan publik. Laporkan sebagai insiden:');
            foreach ($quarantined as $path) {
                $this->line("  {$path} -> storage/app/private/".self::QUARANTINE.'/'.basename($path));
            }

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
