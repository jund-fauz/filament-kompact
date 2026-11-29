<?php

namespace JundFauz\FilamentKompact\Actions;

use BackedEnum;
use Filament\Actions\CreateAction;
use Illuminate\Contracts\Support\Htmlable;
use JundFauz\EloquentKompact\Builder\Str;
use JundFauz\FilamentKompact\Helper\AddAction;

/**
 * @internal
 */
final class CreateActionMacros
{
    public static function convertToAdd(): void
    {
        CreateAction::macro(__FUNCTION__, function (string|BackedEnum|Htmlable|null $icon = null) {
            $currentLabel = $this->getLabel();

            /** @var CreateAction $this */
            return $this
                ->label(fn () => Str::of($currentLabel)->concat($this->getModelLabel())->replace('Buat', 'Tambah')->value())
                ->icon($icon ?? AddAction::getIcon());
        });
    }
}