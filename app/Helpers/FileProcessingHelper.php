<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class FileProcessingHelper
{
    public static function UploadFile(?UploadedFile $file, string $folderName, ?string $filePath = null): false|string
    {
        if (!$file) {
            return false;
        }

        // Store the file in storage\app\public\$folderName folder
        if ($filePath && File::exists($filePath))
        {
            File::delete($filePath);
        }

        return $file->store('uploads/'.$folderName, 'public');
    }

    public static function DeleteFile(string $path): bool
    {
        if (File::exists($path)) {
            return File::delete($path);
        }

        return false;
    }
}
