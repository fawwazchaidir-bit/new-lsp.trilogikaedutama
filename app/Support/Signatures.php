<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Satu pintu penyimpanan tanda tangan (peserta, asesor, admin). File baru selalu di disk
 * private. File lama di disk public masih terbaca sampai dipindahkan dengan
 * `php artisan signatures:move-to-private`.
 */
final class Signatures
{
    public const DIRECTORY = 'signatures';

    private const IMAGE_TYPES = ['image/png', 'image/jpeg', 'image/gif'];

    /** @param string $png biner dari SignatureImage::toPng() */
    public static function store(string $png): string
    {
        $path = self::DIRECTORY.'/'.Str::random(40).'.png';
        Storage::disk('private')->put($path, $png);

        return $path;
    }

    public static function delete(?string $path): void
    {
        if (self::isValidPath($path)) {
            Storage::disk('private')->delete($path);
            Storage::disk('public')->delete($path);
        }
    }

    /** Disk tempat file gambar itu berada, atau null bila tidak ada / bukan gambar. */
    public static function disk(?string $path): ?Filesystem
    {
        if (! self::isValidPath($path)) {
            return null;
        }

        foreach (['private', 'public'] as $name) {
            $disk = Storage::disk($name);
            if ($disk->exists($path) && in_array($disk->mimeType($path), self::IMAGE_TYPES, true)) {
                return $disk;
            }
        }

        return null;
    }

    /** Data URI untuk disisipkan ke PDF (DomPDF tidak perlu mengambil URL). */
    public static function dataUri(?string $path): ?string
    {
        $disk = self::disk($path);

        return $disk ? 'data:'.$disk->mimeType($path).';base64,'.base64_encode($disk->get($path)) : null;
    }

    private static function isValidPath(?string $path): bool
    {
        return $path !== null && str_starts_with($path, self::DIRECTORY.'/') && ! str_contains($path, '..');
    }
}
