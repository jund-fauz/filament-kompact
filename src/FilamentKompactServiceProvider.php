<?php

namespace JundFauz\FilamentKompact;

use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Infolists\Components\Entry;
use Filament\Infolists\Components\TextEntry;
use Filament\Support\Colors\Color;
use Filament\Support\Contracts\HasColor;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\ServiceProvider;
use JundFauz\EloquentKompact\Builder\Str;
use JundFauz\EloquentKompact\Column\ColumnCheck;
use JundFauz\EloquentKompact\Column\Convert;
use JundFauz\FilamentKompact\Internal\ConfigKey\FormatterConfigKey;
use JundFauz\FilamentKompact\Internal\ConfigKey\MainConfigKey;
use JundFauz\FilamentKompact\Internal\Path;
use JundFauz\FilamentKompact\UI\Formatter\Format;
use ReflectionClass;
use ReflectionException;
use UnitEnum;
use function JundFauz\EloquentKompact\Array\get;
use function JundFauz\EloquentKompact\Array\get_array_list;
use function JundFauz\EloquentKompact\Array\is_count_zero;
use function JundFauz\EloquentKompact\Array\merge;
use function JundFauz\EloquentKompact\is_not_null;
use function JundFauz\EloquentKompact\not;
use function JundFauz\EloquentKompact\relation_concat;
use function JundFauz\EloquentKompact\same_with;

class FilamentKompactServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(Path::fileConfig(), 'filament-kompact');
    }

    /**
     * @throws ReflectionException
     */
    public function boot(): void
    {
        $this->publish();
        $this->applyMacros();
        $this->inject();
    }

    public function publish(): void
    {
        $this->publishes([
            Path::fileConfig() => config_path('filament-kompact.php')
        ], 'filament-kompact-config');
    }

    /**
     * @throws ReflectionException
     */
    public function applyMacros(): void
    {
        foreach (Macros::lists as $macroClass) {
            foreach ((new ReflectionClass($macroClass))->getMethods() as $method) {
                if ($method->isStatic() && $method->isPublic() && $method->getDeclaringClass()->getName() === $macroClass) {
                    $macroClass::{$method->getName()}();
                }
            }
        }
    }

    public function inject(): void
    {
        $config = config('filament-kompact');
        if (same_with(get($config[MainConfigKey::translate], false), true)) {
            /** @var class-string<Action, Field, Column, Entry> $component */
            foreach ([Action::class, Field::class, Column::class, Entry::class] as $component) {
                $component::configureUsing(fn (Action|Field|Column|Entry $componentInstance) => $componentInstance->translateLabel());
            }
        }

        if (is_not_null($placeholder = get($config[MainConfigKey::placeholder])) && ! is_count_zero($applier = $config[MainConfigKey::placeholderApplier])) {
            $plainApplier = get_array_list($applier);
            $applyOn = merge($plainApplier, array_filter(array_keys($applier), 'is_string'));

            if (in_array('column', $applyOn)) {
                Column::configureUsing(function (Column $column) use ($placeholder, $plainApplier, $applier) {
                    if (in_array('column', $plainApplier) || same_with($applier['column'], $column->getName())) {
                        $column->placeholder($placeholder);
                    }
                });
            }

            if (in_array('entry', $applyOn)) {
                Entry::configureUsing(function (Entry $entry) use ($placeholder, $plainApplier, $applier) {
                    if (in_array('entry', $plainApplier) || same_with($applier['entry'], $entry->getName())) {
                        $entry->placeholder($placeholder);
                    }
                });
            }
        }

        if (same_with(get($config[MainConfigKey::formatter], false), true)) {
            $appliedFormat = get($config[MainConfigKey::appliedFormat], []);
            $applied = fn (string $format): bool => in_array($format, $appliedFormat, true);

            /** @var class-string<TextColumn|TextEntry> $component */
            foreach ([TextColumn::class, TextEntry::class] as $component) {
                $component::configureUsing(function (TextColumn|TextEntry $column) use ($config, $applied) {
                    $columnName = $column->getName();

                    if ($applied(FormatterConfigKey::attributes) && $columnName === 'attributes') {
                        $column
                            ->state(fn ($record) => $record->attributesSummary())
                            ->listWithLineBreaks()
                            ->wrap();
                    }

                    if ($applied(FormatterConfigKey::wrapName) && $columnName === 'name') {
                        $column->wrap();
                    }

                    if ($applied(FormatterConfigKey::signedChange) && Str::of($columnName)->contains('change')) {
                        $column
                            ->prefix(fn ($state) => (is_numeric($state) && $state > 0) ? '+' : null)
                            ->color(fn ($state) => is_numeric($state) ? ($state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray')) : null);
                    }

                    switch (true) {
                        case $applied(FormatterConfigKey::enum) && ColumnCheck::isEnum($columnName):
                            $column
                                ->badge()
                                ->color(function ($state) {
                                    if ($state instanceof HasColor || not($state instanceof UnitEnum)) {
                                        return null;
                                    }

                                    $cases = $state::cases();
                                    $index = array_search($state, $cases, true);

                                    if (count($cases) === 2) {
                                        return $index === 0 ? 'danger' : 'success';
                                    }

                                    $colors = ['#3B82F6', '#F59E0B', '#22C55E', '#F59E0B', '#EF4444', '#71717A', '#904EE2'];

                                    return Color::generatePalette($colors[$index % count($colors)]);
                                });
                            break;
                        case $applied(FormatterConfigKey::boolean) && ColumnCheck::isBoolean($columnName):
                            [$falseValue, $trueValue] = Convert::booleanToString($columnName);

                            $column
                                ->formatStateUsing(fn ($state): string => $state ? $trueValue : $falseValue)
                                ->badge()
                                ->color(fn ($state): string => $state ? 'success' : 'danger');
                            break;
                        case $applied(FormatterConfigKey::gram) && ColumnCheck::isGram($columnName):
                            $column->formatStateUsing(fn ($state) => Format::gram($state));
                            break;
                        case $applied(FormatterConfigKey::pcs) && ColumnCheck::isPcs($columnName):
                            $column->formatStateUsing(fn ($state) => Format::pcs($state));
                            break;
                        case $applied(FormatterConfigKey::percentage) && ColumnCheck::isPercentage($columnName):
                            $column->formatStateUsing(fn ($state) => Format::percentage($state));
                            break;
                    }

                    $customFormatters = data_get($config, relation_concat(
                        MainConfigKey::customFormatter,
                        $column instanceof TextColumn ? FormatterConfigKey::textColumn : FormatterConfigKey::textEntry
                    ), []);

                    foreach ($customFormatters as $customFormatColumnName => $formatter) {
                        if (same_with($columnName, $customFormatColumnName)) {
                            $formatter($column);
                        }
                    }
                });
            }
        }    }
}