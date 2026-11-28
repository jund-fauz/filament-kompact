<?php

namespace JundFauz\FilamentKompact\Concerns\Trait;

use Closure;
use JundFauz\EloquentKompact\Builder\Str;

trait Formattable
{
    protected static function idFormatter(): Closure
    {
        return fn (string $prefix, ?int $digit = 3) => $this->formatStateUsing(fn (string $state) => Str::of($state)->padLeft($digit, '0')->addAtStart($prefix)->value());
    }

    protected static function addressFormatter(): Closure
    {
        return fn () => $this->formatStateUsing(fn (?string $state): string => Str::of($state)->afterLast(',')->trim()->value());
    }
}