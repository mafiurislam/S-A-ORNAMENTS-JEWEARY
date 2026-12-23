<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaHelper
{
    public static function url(?string $path, ?string $fallback = null): ?string
    {
        if (empty($path)) {
            return $fallback;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        $clean = ltrim(str_replace('\\', '/', $path), '/');
        if (Str::startsWith($clean, 'storage/')) {
            $clean = substr($clean, 8);
        }

        if (is_file(public_path('storage/' . $clean))) {
            return asset('storage/' . $clean);
        }

        return url('/media/' . $clean);
    }

    public static function storeImage(UploadedFile $file, string $directory): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'ico'];
        if (!in_array($extension, $allowed, true)) {
            $extension = 'jpg';
        }

        $filename = Str::random(32) . '.' . $extension;
        $directory = trim($directory, '/');

        $file->storeAs($directory, $filename, 'public');

        return $directory . '/' . $filename;
    }

    public static function storeVideo(UploadedFile $file, string $directory): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'mp4');
        $allowed = ['mp4', 'webm', 'mov'];
        if (!in_array($extension, $allowed, true)) {
            $extension = 'mp4';
        }

        $filename = Str::random(32) . '.' . $extension;
        $directory = trim($directory, '/');

        $file->storeAs($directory, $filename, 'public');

        return $directory . '/' . $filename;
    }

    public static function deleteIfLocal(?string $path): void
    {
        if (empty($path) || Str::startsWith($path, ['http://', 'https://', '//'])) {
            return;
        }

        $clean = ltrim(str_replace('\\', '/', $path), '/');
        if (Str::startsWith($clean, 'storage/')) {
            $clean = substr($clean, 8);
        }

        if (Storage::disk('public')->exists($clean)) {
            Storage::disk('public')->delete($clean);
        }
    }
}
