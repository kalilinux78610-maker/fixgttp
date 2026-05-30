<?php

namespace App\Filament\Support;

final class FileUploadLimits
{
    /** Max image size in kilobytes (2 MB). */
    public const IMAGE_KB = 2048;

    /** Max PDF size in kilobytes (10 MB). */
    public const PDF_KB = 10240;

    public static function imageMaxMessage(): string
    {
        return 'The uploaded image exceeds the maximum allowed size of 2 MB.';
    }

    public static function pdfMaxMessage(): string
    {
        return 'The uploaded PDF exceeds the maximum allowed file size of 10 MB.';
    }

    public static function uploadFailedMessage(): string
    {
        return 'The file could not be uploaded. Please check the file size and format, then try again.';
    }

    /**
     * @return array<string, string>
     */
    public static function imageMessages(): array
    {
        return [
            'max' => self::imageMaxMessage(),
            'uploaded' => self::uploadFailedMessage(),
            'image' => 'Only image files are allowed.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function pdfMessages(): array
    {
        return [
            'max' => self::pdfMaxMessage(),
            'uploaded' => self::uploadFailedMessage(),
            'mimes' => 'Only PDF files are allowed.',
        ];
    }
}
