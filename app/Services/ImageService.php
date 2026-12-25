<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class ImageService
{
    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver);
    }

    /**
     * Simpan gambar ke disk tertentu dengan nama acak dan re-encode ke WebP.
     * Re-encode membuang metadata berbahaya dan menghentikan polyglot exploit.
     * SVG ditolak di layer validasi controller (mimes:jpg,jpeg,png,webp).
     *
     * @param  string  $disk  'public' untuk thumbnail produk (boleh publik)
     */
    public function store(UploadedFile $file, string $directory = 'products', string $disk = 'public'): string
    {
        $filename = Str::random(40).'.webp';
        $path     = $directory.'/'.$filename;

        $encoded = $this->manager
            ->decode($file->getRealPath())
            ->encode(new WebpEncoder(quality: 88));

        Storage::disk($disk)->put($path, (string) $encoded);

        return $path;
    }

    /**
     * Simpan gambar responsif (3 ukuran) ke disk publik.
     */
    public function storeResponsive(UploadedFile $file, string $directory = 'products'): string
    {
        $filename  = Str::random(40);
        $basePath  = $directory.'/'.$filename;
        $image     = $this->manager->decode($file->getRealPath());
        $origWidth = $image->width();

        $variants = [
            'master' => min(1600, $origWidth),
            '800w'   => min(800, $origWidth),
            '400w'   => min(400, $origWidth),
        ];

        foreach ($variants as $suffix => $width) {
            $clone = clone $image;
            if ($width < $origWidth) {
                $clone->scaleDown(width: $width);
            }
            $encoded = $clone->encode(new WebpEncoder(quality: 88));
            Storage::disk('public')->put("{$basePath}-{$suffix}.webp", (string) $encoded);
        }

        return $basePath;
    }

    public function deleteResponsive(?string $basePath): void
    {
        if (! $basePath) {
            return;
        }

        foreach (['master', '800w', '400w'] as $suffix) {
            Storage::disk('public')->delete("{$basePath}-{$suffix}.webp");
        }
    }
}
