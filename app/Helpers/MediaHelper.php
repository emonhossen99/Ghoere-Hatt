<?php

namespace App\Helpers;

class MediaHelper
{
    public const DEFAULT_IMAGE = 'public/uploads/default/no-image.png';
    public const DEFAULT_AVATAR = 'public/uploads/default/avatar.png';

    /**
     * Return a valid asset URL or an appropriate placeholder when missing on disk.
     */
    public static function url(?string $path, string $type = 'image'): string
    {
        $clean = ltrim(trim((string) $path), '/');
        if ($clean !== '') {
            $stripped = preg_replace('#^public/#', '', $clean);
            if (is_file(base_path($clean)) || is_file(public_path($stripped))) {
                return asset($clean);
            }
        }

        $fallback = $type === 'avatar' ? self::DEFAULT_AVATAR : self::DEFAULT_IMAGE;
        return asset($fallback);
    }
}
