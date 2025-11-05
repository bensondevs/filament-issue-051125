<?php

namespace App\Services\Midtrans\Core;

use App\Services\Midtrans\Core\Concerns\HasMode;

class Endpoint
{
    use HasMode;

    public static function apiUrl(string $uri = ''): string
    {
        $mode = self::mode();

        $baseUrl = config("services.midtrans.$mode.api_url");

        return $baseUrl . $uri;
    }

    public static function transactionUrl(): string
    {
        return self::apiUrl('v2/transactions');
    }

    public static function snapUrl(string $uri = ''): string
    {
        $mode = self::mode();

        $baseUrl = config("services.midtrans.$mode.snap_url");

        return $baseUrl . $uri;
    }

    public static function snapTransactionUrl(): string
    {
        return self::snapUrl('v1/transactions');
    }
}
