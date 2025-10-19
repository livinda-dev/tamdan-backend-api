<?php

namespace App\Rules;

use App\Http\Traits\UploadImageBase64Trait;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class CustomBase64ValidationRule implements ValidationRule
{
    use UploadImageBase64Trait;
    /**
     * Run the validation rule.
     *
     * @param Closure(string, ?string=): PotentiallyTranslatedString $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Check if the value is a valid URL
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return;
        }
        // Check if the value is a valid base64 string
        if (!is_string($value)) {
            $fail('The :attribute must be a valid base64 string or URL.');
            return;
        }
        $allowed = ['png', 'jpg', 'jpeg', 'pdf'];
        // Extract base64 data from data URI
        $base64Data = $this->extractBase64Data($value);
        if (!$base64Data) {
            $fail('The :attribute must be a valid base64 document.');
            return;
        }

        $fileInfo = finfo_open();
        $mimeType = finfo_buffer($fileInfo, $base64Data, FILEINFO_MIME_TYPE);
        finfo_close($fileInfo);

        // Handle mime type detection
        $extension = $this->mapFileMimeType($mimeType);

        if (!in_array($extension, $allowed)) {
            $fail('The :attribute must be a valid document type (' . implode(', ', $allowed) . ').');
        }
    }
}
