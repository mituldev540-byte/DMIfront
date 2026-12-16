<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;


/*
|--------------------------------------------------------------------------
| Upload file (local server S3 folder — same structure as AWS bucket)
|--------------------------------------------------------------------------
*/

if (! function_exists('s3_upload')) {

    function s3_upload(
        UploadedFile $file,
        string $folder,
        string $disk = 's3'
    ): string {
        $folder = str_replace('\\', '/', $folder);
        $folder = preg_replace('#/+#', '/', $folder);
        $folder = trim($folder, '/');

        return $file->store($folder, $disk);
    }
}


/*
|--------------------------------------------------------------------------
| Public URL → https://…/S3/public/...
|--------------------------------------------------------------------------
*/

if (! function_exists('s3_public_url')) {

    function s3_public_url(?string $path): string
    {
        if (empty($path)) {
            return '';
        }

        // Already a full URL
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#/+#', '/', $path);
        $path = ltrim($path, '/');

        if (! str_starts_with($path, 'public_main/')) {
            $path = 'public_main/' . $path;
        }

        $base = rtrim((string) config('filesystems.disks.s3.url', env('S3_BASE_URL', '')), '/');

        return $base !== '' ? ($base . '/' . $path) : Storage::disk('s3')->url($path);
    }
}


/*
|--------------------------------------------------------------------------
| Private URL → authenticated Laravel route → S3/internal/...
| (replaces AWS temporary/signed URL)
|--------------------------------------------------------------------------
*/

if (! function_exists('s3_private_url')) {
    function s3_private_url(
        ?string $path,
        int $minutes = 10
    ): string {
        if (empty($path)) {
            return '';
        }

        // Keep existing full URLs unchanged
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#/+#', '/', $path);
        $path = ltrim($path, '/');

        // Ensure internal/ prefix
        if (! str_starts_with($path, 'internal/')) {
            $path = 'internal/' . $path;
        }

        $baseUrl = rtrim(env('S3_BASE_URL', 'https://domyinsurance.com/S3'), '/');

        return $baseUrl . '/' . $path;
    }
}