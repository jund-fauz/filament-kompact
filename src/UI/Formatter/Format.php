<?php

namespace JundFauz\FilamentKompact\UI\Formatter;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Str;
use InvalidArgumentException;
use JundFauz\EloquentKompact\Helper\Error\ErrorThrow;
use function JundFauz\EloquentKompact\Array\is_count_zero;
use function JundFauz\EloquentKompact\Array\normalize;
use function JundFauz\EloquentKompact\is_not;
use function JundFauz\EloquentKompact\same_with;

/**
 * @method static mixed grams(...$state)
 * @method static mixed pcss(...$state)
 * @method static mixed percentages(...$state)
 * @method static mixed carats(...$state)
 * @method static mixed times(...$state)
 */
class Format
{
    use ErrorThrow;

    /**
     * @param string $name
     * @param array $arguments
     * @return mixed
     */
    public static function __callStatic(string $name, array $arguments): mixed
    {
        $function = Str::chopEnd($name, 's');
        if (is_not('method_exists', static::class, $function)) {
            self::methodNotFound($name);
        }
        if (is_count_zero($arguments)) {
            throw new InvalidArgumentException('Argument must be at least one passed.');
        }
        $result = [];
        foreach ($arguments as $argument) {
            $result[] = static::{$function}($argument);
        }
        return normalize($result);
    }

    public static function gram(mixed $state): string
    {
        if (blank($state) || same_with($state, 0.0, 'float')) {
            return '-';
        }

        return BigDecimal::of((string) $state)->toScale(3, RoundingMode::Ceiling) . ' gr';
    }

    public static function pcs(mixed $state): string
    {
        if (blank($state) || same_with($state, 0.0, 'float')) {
            return '-';
        }

        return number_format((int)$state) . ' pcs';
    }

    public static function percentage(mixed $state): string
    {
        if (blank($state) || same_with($state, 0.0, 'float')) {
            return '-';
        }

        return "$state%";
    }

    public static function carat(mixed $state): string
    {
        if (blank($state)) {
            return '-';
        }

        return "$state K";
    }

    public static function time(mixed $state): string
    {
        if (blank($state)) {
            return '-';
        }

        return substr($state, 0, 5);
    }
}
