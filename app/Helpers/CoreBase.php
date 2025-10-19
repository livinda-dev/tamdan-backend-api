<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class CoreBase
{
    public static function formatPhoneNumber(String | null $phoneNumber): ?string
    {
        if (!$phoneNumber)
        {
            return $phoneNumber;
        }
        if (str_starts_with($phoneNumber, "855") && strlen($phoneNumber) > 9)
        {
            $phoneNumber = "0" . substr($phoneNumber, 3);
        }
        else if (str_starts_with($phoneNumber, "+855"))
        {
            $phoneNumber = "0" . substr($phoneNumber, 4);
        }
        else if (!str_starts_with($phoneNumber, 0))
        {
            $phoneNumber = "0" . $phoneNumber;
        }

        return $phoneNumber;
    }

    public static function getGender($gender): string
    {
        if (str_starts_with($gender, 'M') || str_starts_with($gender, 'm'))
        {
            return 'male';
        }
        return 'female';
    }

    public static function isUrl($value): bool
    {
        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    public static function isBase64($value): bool
    {
        return str_contains($value, 'base64');
    }

    public static function generateVerificationCode($length = 6): string
    {
        return str_pad(random_int(0, 999999), $length, '0', STR_PAD_LEFT);
    }

    public static function generateToken($length = 32): string
    {
        return bin2hex(random_bytes($length / 2));
    }

    public static function generateInvoiceNumber($id): string
    {
        $prefix = 'INV';
        $date = now()->format('Ymd');
        $id = str_pad($id, 5, '0', STR_PAD_LEFT);
        $string = Str::random(6);

        return "{$prefix}-{$string}-{$date}-{$id}";
    }
}
