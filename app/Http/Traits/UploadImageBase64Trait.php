<?php

namespace App\Http\Traits;

use Gumlet\ImageResize;
use Gumlet\ImageResizeException;
use Illuminate\Support\Facades\Storage;

trait UploadImageBase64Trait
{
    /**
     * @throws ImageResizeException
     */
    public function uploadImageBase64Format($base64, $feature = ''): ?string
    {
        // check base 64 data
        $allowed = ['png', 'jpg', 'jpeg', 'pdf'];
        // Extract base64 data from data URI
        $base64Data = $this->extractBase64Data($base64);
        if (!$base64Data) {
            return null;
        }
        $fileInfo = finfo_open();
        $mimeType = finfo_buffer($fileInfo, $base64Data, FILEINFO_MIME_TYPE);
        finfo_close($fileInfo);
        // Handle mime type detection
        $extension = $this->mapFileMimeType($mimeType);
        if (!in_array($extension, $allowed)) {
            return null;
        }
        // set up a path to save an image
        $filename = uniqid() . '-' . time() . '.' . $extension;
        $dirSmallPath = 'uploads/' . $feature . '/' . date('Y') . '/' . date('m') . '/' . date('d') . '/';
        if (!is_dir(public_path($dirSmallPath))) {
            @mkdir(public_path($dirSmallPath), 0755, true);
        }
        $fullPath = $dirSmallPath . $filename;
        // save image
        Storage::disk('uploads')->put($fullPath, $base64Data);
        // resize image  Create ImageResize instance
        $image = new ImageResize(public_path($fullPath));
        // Resize the image to 1000 x 1000
        $image->resizeToBestFit(1000, 1000);
        // Save the image
        $image->save($fullPath);
        return $fullPath;
    }

    public function deleteImage(string $path): void
    {
        $fullPath = public_path($path);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    public function extractBase64Data(string $value): ?string
    {
        // Handle data URI format
        if (str_starts_with($value, 'data:')) {
            $parts = explode(';base64,', $value);
            $value = count($parts) === 2 ? $parts[1] : null;
        }
        // Assume it's already base64 encoded data
        $data = base64_decode($value);
        if ($data === false) {
            return null;
        }

        return $data;
    }

    public function mapFileMimeType($mimeType): string
    {
        if (str_contains($mimeType, 'jpeg')) {
            return 'jpeg';
        } elseif (str_contains($mimeType, 'jpg')) {
            return 'jpg';
        } elseif (str_contains($mimeType, 'png')) {
            return 'png';
        } elseif (str_contains($mimeType, 'pdf')) {
            return 'pdf';
        } else {
            return '';
        }
    }
}
