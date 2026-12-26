<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesUploads
{
    /**
     * Simpan gambar ke disk default (public di lokal, s3 di produksi).
     */
    protected function storeUploadedImage(?UploadedFile $file, string $directory, ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $disk = config('filesystems.default');
        $path = $file->store($directory, $disk);

        if ($path === false || blank($path)) {
            throw new \RuntimeException("Gagal mengunggah gambar ke disk [{$disk}].");
        }

        if ($oldPath && $oldPath !== $path) {
            $this->deleteUploadedImage($oldPath);
        }

        return $path;
    }

    /**
     * Hapus gambar dari disk default. Aset bawaan public/images tidak dihapus.
     */
    protected function deleteUploadedImage(?string $path): void
    {
        if (blank($path) || str_starts_with($path, 'images/') || str_starts_with($path, 'http')) {
            return;
        }

        Storage::disk(config('filesystems.default'))->delete($path);
    }
}
