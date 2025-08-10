<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \App\Services\GeminiService
 */
class GeminiService extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \App\Services\GeminiService::class;
    }
}
