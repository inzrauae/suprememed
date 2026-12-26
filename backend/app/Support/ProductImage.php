<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Turns an uploaded photo into the three WebP sizes the site uses. */
class ProductImage
{
    private const DIR = 'uploads/';

    private const SIZES = ['' => 1254, '-sm' => 720, '-xs' => 160];

    public function store(UploadedFile $file, string $slug, string $folder = 'products'): string
    {
        if (! function_exists('imagewebp')) {
            $this->fail('This server cannot process images. Enable the PHP "gd" extension in cPanel (Select PHP Version).');
        }

        // Decoding needs about 5 bytes per pixel, so refuse images that would exhaust memory.
        [$width, $height] = getimagesize($file->getRealPath()) ?: [0, 0];
        if (! $width || ! $height || $width * $height > 25_000_000) {
            $this->fail('Use a photo of 25 megapixels or less (for example 5000 x 5000).');
        }

        $source = @imagecreatefromstring($file->getContent());
        if (! $source) {
            $this->fail('This image could not be read. Try saving it again as JPG or PNG.');
        }

        File::ensureDirectoryExists(public_path(self::DIR.$folder));
        $base = self::DIR.$folder.'/'.$slug.'-'.Str::lower(Str::random(8));

        foreach (self::SIZES as $suffix => $max) {
            $scale = min(1, $max / max($width, $height));
            $w = max(1, (int) round($width * $scale));
            $h = max(1, (int) round($height * $scale));
            $canvas = imagecreatetruecolor($w, $h);
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagecopyresampled($canvas, $source, 0, 0, 0, 0, $w, $h, $width, $height);
            if (! imagewebp($canvas, public_path($base.$suffix.'.webp'), 82)) {
                $this->fail('The image could not be saved. Check that the uploads folder is writable.');
            }
        }

        return $base;
    }

    /** Removes uploaded sizes; the photos shipped with the site are never touched. */
    public function delete(?string $base): void
    {
        if ($base && str_starts_with($base, self::DIR)) {
            foreach (array_keys(self::SIZES) as $suffix) {
                File::delete(public_path($base.$suffix.'.webp'));
            }
        }
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['photo' => $message]);
    }
}
