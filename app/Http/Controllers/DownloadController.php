<?php

namespace App\Http\Controllers;

use App\Models\DownloadToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    public function download(Request $request, string $token): StreamedResponse
    {
        $hash = hash('sha256', $token);
        $record = DownloadToken::with('orderItem.product')
            ->where('token_hash', $hash)
            ->firstOrFail();

        abort_if($record->expires_at->isPast(), 410, 'Token unduhan sudah kedaluwarsa.');
        abort_if($record->used_count >= $record->max_uses, 429, 'Batas unduhan token tercapai.');

        $product = $record->orderItem->product;
        abort_if(! $product || ! $product->download_file_path, 404, 'File produk belum tersedia.');
        abort_if(! Storage::disk('downloads')->exists($product->download_file_path), 404, 'File ZIP produk tidak ditemukan di storage.');

        $record->increment('used_count');
        $record->update([
            'last_used_at' => now(),
            'last_ip'      => $request->ip(),
        ]);

        $product->increment('downloads_count');

        $filename = $product->slug.'.zip';

        return response()->streamDownload(function () use ($product) {
            $stream = Storage::disk('downloads')->readStream($product->download_file_path);
            if ($stream) {
                fpassthru($stream);
                fclose($stream);
            }
        }, $filename, [
            'Content-Type'        => 'application/zip',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Content-Length'      => Storage::disk('downloads')->size($product->download_file_path),
            'Cache-Control'       => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'              => 'no-cache',
            'Referrer-Policy'     => 'no-referrer',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
