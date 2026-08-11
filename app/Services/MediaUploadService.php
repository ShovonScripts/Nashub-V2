<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaUploadService
{
    public function upload(UploadedFile $file, string $type, int $userId, ?int $profileId = null): Media
    {
        $config = config("nashub.media.{$type}");

        if (!$config) {
            throw new \InvalidArgumentException("Invalid media type: {$type}");
        }

        $extension = $file->getClientOriginalExtension();
        if (!in_array(strtolower($extension), $config['types'])) {
            throw new \InvalidArgumentException("Invalid file type. Allowed: " . implode(', ', $config['types']));
        }

        if ($file->getSize() > $config['max'] * 1024) {
            throw new \InvalidArgumentException("File too large. Max: {$config['max']}KB");
        }

        $fileName = Str::uuid() . '.' . $extension;
        $path = $file->storeAs("users/{$userId}/{$type}", $fileName, 'public');

        return Media::create([
            'user_id' => $userId,
            'profile_id' => $profileId,
            'file_path' => $path,
            'file_type' => $type,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);
    }

    public function delete(Media $media): bool
    {
        Storage::disk('public')->delete($media->file_path);
        return $media->delete();
    }

    public function getUserAvatars(int $userId)
    {
        return Media::where('user_id', $userId)
            ->where('file_type', 'avatar')
            ->latest()
            ->get();
    }

    public function getUserCvs(int $userId)
    {
        return Media::where('user_id', $userId)
            ->where('file_type', 'cv')
            ->latest()
            ->get();
    }
}
