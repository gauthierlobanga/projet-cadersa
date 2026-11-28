<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class ErrorPagesSettings extends Settings
{
    /**
     * @var string[]
     *
     * @phpstan-var array<string, array<string, mixed>>
     */
    public array $pages = [];

    public static function group(): string
    {
        return 'error_pages';
    }
}
