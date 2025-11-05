<?php

namespace App\Support;

class GptResponseParser
{
    public static function extractJson(string $response): ?array
    {
        if (preg_match('/```json\s*(.*?)\s*```/s', $response, $matches)) {
            $json = $matches[1];

            $decoded = json_decode($json, true);

            return json_last_error() === JSON_ERROR_NONE ? $decoded : [];
        }

        $start = strpos($response, '{');
        $end = strrpos($response, '}');

        if ($start !== false && $end !== false && $end > $start) {
            $json = substr($response, $start, $end - $start + 1);
            $decoded = json_decode($json, true);

            return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        return [];
    }
}
