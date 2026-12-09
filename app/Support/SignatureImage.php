<?php

namespace App\Support;

/**
 * Tanda tangan dikirim browser sebagai data URL. MIME dan nama dari klien tidak dipercaya:
 * isinya harus benar-benar gambar, lalu digambar ulang sebagai PNG di server (muatan lain
 * yang menumpang di dalam file ikut terbuang).
 */
final class SignatureImage
{
    /** Batas panjang data URL yang diterima (kira-kira 1,5 MB gambar). */
    public const MAX_LENGTH = 2_000_000;

    private const MAX_SIDE = 4000;

    /** @return string|null biner PNG, atau null bila isi bukan gambar yang sah */
    public static function toPng(?string $dataUrl): ?string
    {
        if ($dataUrl === null || ! preg_match('#^data:[^,;]*;base64,#i', $dataUrl, $match)) {
            return null;
        }

        $binary = base64_decode(substr($dataUrl, strlen($match[0])), true);
        $size = $binary ? @getimagesizefromstring($binary) : false;

        if ($size === false || max($size[0], $size[1]) > self::MAX_SIDE) {
            return null;
        }

        $image = @imagecreatefromstring($binary);

        if ($image === false) {
            return null;
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        imagepng($image);

        return ob_get_clean() ?: null;
    }
}
