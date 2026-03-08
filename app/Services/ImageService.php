<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    /**
     * Store book cover image with proper naming
     * Uses built-in PHP functions to avoid external dependencies
     */
    public static function storeBookCover(UploadedFile $file): string
    {
        // Generate unique filename
        $filename = 'cover_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = 'covers';

        // Store the file directly to public disk
        // The file is already optimized by the browser
        $storedPath = $file->storeAs($path, $filename, 'public');

        return $storedPath;
    }

    /**
     * Delete book cover
     */
    public static function deleteBookCover(?string $imagePath = null): void
    {
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }

    /**
     * Get placeholder image URL (using data URI with SVG)
     */
    public static function getPlaceholder(): string
    {
        return 'data:image/svg+xml;base64,' . base64_encode('
            <svg xmlns="http://www.w3.org/2000/svg" width="300" height="450" viewBox="0 0 300 450">
                <defs>
                    <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#667eea;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#764ba2;stop-opacity:1" />
                    </linearGradient>
                </defs>
                <rect width="300" height="450" fill="url(#grad)"/>
                <g transform="translate(150, 225)">
                    <path d="M -20 -80 L 20 -80 L 20 80 L -20 80 Z" fill="white" opacity="0.3"/>
                    <path d="M -30 -50 L 30 -50 L 25 50 L -25 50 Z" fill="white" opacity="0.5" transform="rotate(-10)"/>
                    <text x="0" y="110" font-size="16" fill="white" text-anchor="middle" opacity="0.7">No Image</text>
                </g>
            </svg>
        ');
    }

    /**
     * Get image or placeholder
     */
    public static function getImageOrPlaceholder(?string $imagePath): string
    {
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            return asset('storage/' . $imagePath);
        }
        return self::getPlaceholder();
    }
}

