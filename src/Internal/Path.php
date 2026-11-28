<?php

namespace JundFauz\FilamentKompact\Internal;

use function JundFauz\EloquentKompact\path_concat;

/**
 * @internal
 */
class Path
{
    public static function fileConfig(): string
    {
        return path_concat(dirname(__DIR__, 2), 'config', 'filament-kompact.php');
    }
}