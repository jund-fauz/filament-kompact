<?php

namespace JundFauz\FilamentKompact\Helper;

use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Global configuration of the `CreateAction::convertToAdd()` macro, like {@see Filter::configureUsing()}
 */
class AddAction
{
    protected static string|BackedEnum|Htmlable|null $icon = null;

    /**
     * The icon of every `convertToAdd()` call without an icon of its own
     *
     * @param string|BackedEnum|Htmlable|null $icon Null restores the default icon
     * @return void
     */
    public static function iconUsing(string|BackedEnum|Htmlable|null $icon): void
    {
        self::$icon = $icon;
    }

    /**
     * @return string|BackedEnum|Htmlable The configured icon, otherwise `Heroicon::Plus`
     */
    public static function getIcon(): string|BackedEnum|Htmlable
    {
        return self::$icon ?? Heroicon::Plus;
    }
}