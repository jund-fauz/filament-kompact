<?php

namespace JundFauz\FilamentKompact\Form;

use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;

/**
 * @internal
 */
final class RepeaterMacros extends Repeater
{
    public static function minItem(): void
    {
        Repeater::macro('minItem', function (int|Closure $count) {
            return $this
                ->defaultItems($count)
                ->minItems($count)
                ->deleteAction(fn (Action $action) => $action->extraAttributes(
                    fn (Repeater $component) => count($component->getState() ?? []) <= $this->evaluate($count)
                        ? [
                            'style' => 'visibility: hidden;',
                            'tabindex' => '-1',
                            'aria-hidden' => 'true'
                        ]
                        : []
                ));
        });
    }
}