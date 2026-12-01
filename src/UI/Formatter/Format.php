<?php

namespace JundFauz\FilamentKompact\UI\Formatter;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use function JundFauz\EloquentKompact\same_with;

class Format
{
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
