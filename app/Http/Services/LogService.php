<?php

namespace App\Http\Services;

use App\Models\Log;

class LogService
{
    public static function AddLog(?int $ID_admin, string $message): void
    {
        Log::create([
            'ID_admin' => $ID_admin,
            'log_description' => $message
        ])->ID;
    }
}
