<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Image;

trait ImageUploadTrait
{
    private const ALLOWED_IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    /**
     * Validate that an uploaded file is a genuine safe image.
     */
    private function validateUploadedImage(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, self::ALLOWED_IMAGE_EXTENSIONS, true)) {
            abort(400, 'Invalid and disallowed file extension.');
        }

        $realPath = $file->getRealPath();
        $imageInfo = $realPath ? @getimagesize($realPath) : false;
        $mime = $imageInfo['mime'] ?? $file->getMimeType();

        if (!$imageInfo || !in_array(strtolower((string) $mime), self::ALLOWED_MIME_TYPES, true)) {
            abort(400, 'Uploaded file is not a valid image.');
        }

        return $ext;
    }

    /**
     * New image upload
     * @param $file,$folderName,$width,$height
     * @return string|null
     */
    protected function imageUpload($file, $folderName, $width, $height)
    {
        if (!$file instanceof UploadedFile) {
            return null;
        }

        $ext = $this->validateUploadedImage($file);
        $safeFolder = trim(preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $folderName), '/');
        $folder = 'uploads/' . ($safeFolder !== '' ? $safeFolder . '/' : '');
        $publicFolder = public_path($folder);

        if (!File::exists($publicFolder)) {
            File::makeDirectory($publicFolder, 0755, true, true);
        }

        $rawBase = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeBase = Str::slug(substr($rawBase, 0, 50)) ?: 'file';
        $image = $safeBase . '_' . time() . '_' . random_int(100, 999) . '.' . $ext;

        if ($width != null && $height != null && class_exists('Image')) {
            Image::make($file)->resize($width, $height)->save($publicFolder . $image);
        } else {
            $file->move($publicFolder, $image);
        }

        $path = $folder . $image;

        // Sync to base_path folder if it is separate from public_path
        $baseFolder = base_path($folder);
        if ($baseFolder !== $publicFolder) {
            if (!File::exists($baseFolder)) {
                @File::makeDirectory($baseFolder, 0755, true, true);
            }
            @File::copy($publicFolder . $image, $baseFolder . $image);
        }

        return $path;
    }

    protected function imageUploadWithCrop($file, $folderName, $width, $height)
    {
        if (!$file instanceof UploadedFile) {
            return null;
        }

        $imageExtension = $this->validateUploadedImage($file);
        $safeFolder = trim(preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $folderName), '/');
        $folder = 'uploads/' . ($safeFolder !== '' ? $safeFolder . '/' : '');
        $publicFolder = public_path($folder);

        if (!File::exists($publicFolder)) {
            File::makeDirectory($publicFolder, 0755, true, true);
        }

        $imageName = Str::uuid() . '.' . $imageExtension;

        if ($width != null && $height != null && class_exists('Image')) {
            Image::make($file)->resize($width, $height)->save($publicFolder . $imageName);
        } else {
            $file->move($publicFolder, $imageName);
        }

        $path = $folder . $imageName;

        $baseFolder = base_path($folder);
        if ($baseFolder !== $publicFolder) {
            if (!File::exists($baseFolder)) {
                @File::makeDirectory($baseFolder, 0755, true, true);
            }
            @File::copy($publicFolder . $imageName, $baseFolder . $imageName);
        }

        return $path;
    }

    protected function imageDelete($oldImage)
    {
        if (empty($oldImage) || !is_string($oldImage)) {
            return false;
        }

        $normalized = ltrim(str_replace('\\', '/', $oldImage), '/');
        if (str_contains($normalized, '..') || str_contains($normalized, "\0")) {
            return false;
        }

        // Only allow deleting files inside uploads/ directories
        if (!str_starts_with($normalized, 'uploads/') && !str_starts_with($normalized, 'public/uploads/')) {
            return false;
        }

        $relative = str_starts_with($normalized, 'public/') ? substr($normalized, 7) : $normalized;
        $deleted = false;

        foreach ([public_path($relative), base_path($relative)] as $candidate) {
            if (file_exists($candidate) && is_file($candidate)) {
                @unlink($candidate);
                $deleted = true;
            }
        }

        return $deleted;
    }

    protected function duplicatePublicFile(?string $relativePath): ?string
    {
        if (!$relativePath) {
            return null;
        }

        $src = public_path($relativePath);
        if (!File::exists($src)) {
            return $relativePath;
        }

        $dirRelative = dirname($relativePath);
        $dir = public_path($dirRelative);

        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true, true);
        }

        $base = pathinfo($relativePath, PATHINFO_FILENAME);
        $ext = pathinfo($relativePath, PATHINFO_EXTENSION);
        $newName = $base . '_' . Str::random(6) . ($ext ? '.' . $ext : '');
        $dest = $dir . DIRECTORY_SEPARATOR . $newName;

        File::copy($src, $dest);

        return trim($dirRelative, '/\\') . '/' . $newName;
    }
}
