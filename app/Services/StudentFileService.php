<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentFileService
{
    public const LEGACY_DISK = 'student_private';
    public const CLOUD_DISK = 'supabase_student';

    /**
     * NULL atau string kosong berarti file lama berada
     * pada disk student_private.
     */
    public function resolveDisk(?string $diskName): string
    {
        return filled($diskName)
            ? $diskName
            : self::LEGACY_DISK;
    }

    /**
     * Simpan file baru ke Supabase Storage.
     */
    public function store(
        UploadedFile $file,
        string $directory
    ): array {
        $diskName = self::CLOUD_DISK;

        $path = $file->store(
            $directory,
            $diskName
        );

        if (!$path) {
            throw new RuntimeException(
                'File gagal disimpan ke Supabase Storage.'
            );
        }

        return [
            'path' => $path,
            'disk' => $diskName,
        ];
    }

    /**
     * Mengambil disk sesuai metadata atau fallback.
     */
    public function disk(?string $diskName)
    {
        return Storage::disk(
            $this->resolveDisk($diskName)
        );
    }

    /**
     * Memastikan file benar-benar tersedia.
     */
    public function exists(
        ?string $path,
        ?string $diskName
    ): bool {
        if (!filled($path)) {
            return false;
        }

        return $this->disk($diskName)->exists($path);
    }

    /**
     * Menghapus file berdasarkan disk asalnya.
     */
    public function delete(
        ?string $path,
        ?string $diskName
    ): bool {
        if (!filled($path)) {
            return true;
        }

        return $this->disk($diskName)->delete($path);
    }

    /**
     * Menampilkan file secara inline melalui response privat.
     */
    /**
 * Menampilkan file secara inline melalui response privat.
 */
public function response(
    string $path,
    ?string $diskName,
    array $headers = []
): Response {
    $disk = $this->disk($diskName);

    if (!$disk->exists($path)) {
        abort(404, 'File tidak ditemukan.');
    }

    $contents = $disk->get($path);
    $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';

    $defaultHeaders = [
        'Content-Type' => $mimeType,
        'Content-Disposition' => 'inline',
        'X-Content-Type-Options' => 'nosniff',
        'Cache-Control' => 'private, no-store, max-age=0',
    ];

    return response(
        $contents,
        200,
        array_merge($defaultHeaders, $headers)
    );
}

    /**
     * Mengunduh file secara privat.
     */
    public function download(
        string $path,
        ?string $diskName,
        string $filename,
        array $headers = []
    ): StreamedResponse {
        return $this->disk($diskName)->download(
            $path,
            $filename,
            $headers
        );
    }
}