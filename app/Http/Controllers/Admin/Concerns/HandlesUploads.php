<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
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

        try {
            $path = $file->store($directory, $disk);
        } catch (\Throwable $exception) {
            Log::error('Upload gambar gagal.', [
                'disk' => $disk,
                'has_key' => filled(config("filesystems.disks.{$disk}.key")),
                'has_secret' => filled(config("filesystems.disks.{$disk}.secret")),
                'has_bucket' => filled(config("filesystems.disks.{$disk}.bucket")),
                'has_endpoint' => filled(config("filesystems.disks.{$disk}.endpoint")),
                'has_env_s3_key' => filled(getenv('S3_ACCESS_KEY_ID')),
                'has_env_aws_key' => filled(getenv('AWS_ACCESS_KEY_ID')),
                'has_server_aws_key' => filled($_SERVER['AWS_ACCESS_KEY_ID'] ?? null),
                'error' => $exception->getMessage(),
            ]);

            throw $exception;
        }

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
