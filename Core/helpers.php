<?php

declare(strict_types=1);

/**
 * Resolves a room image path stored in the database into a usable <img src>.
 * Admin-uploaded images are stored as relative paths like "uploads/xyz.jpg"
 * and live under /assets/images/. Seeded demo images are stored as full
 * external URLs (Pexels) and are used exactly as-is.
 */
function asset_image(?string $path): string
{
    if ($path === null || $path === '') {
        return BASE_URL . '/assets/images/placeholder-room.jpg';
    }

    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }

    return BASE_URL . '/assets/images/' . $path;
}
