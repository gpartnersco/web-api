<?php

namespace App\Helpers;

class ArrayProcessingHelper
{
    public static function ConvertBoolToInt(array $input): array
    {
        foreach ($input as $key => $value) {
            if ($value === 'true' || $value === '1') $input[$key] = 1;
            elseif ($value === 'false' || $value === '0') $input[$key] = 0;
        }

        return $input;
    }
}
