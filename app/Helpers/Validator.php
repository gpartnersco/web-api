<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class Validator
{
    public static function CheckRestrictedParameter(array $input, array $whitelist): ?JsonResponse
    {
        // all global whitelisted items
        $whitelist[] = '_method';

        $extraKeys = array_diff(array_keys($input), $whitelist);
        if (count($extraKeys) > 0) {
            $value = array_values($extraKeys)[0];
            return ResponseMessage::Send("$value is an unknown parameter", 400);
        }

        return null;
    }
}
