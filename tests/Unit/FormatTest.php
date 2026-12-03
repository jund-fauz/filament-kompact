<?php

namespace JundFauz\FilamentKompact\Tests\Unit;

use BadMethodCallException;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use InvalidArgumentException;
use JundFauz\FilamentKompact\Tests\Fixtures\TableComponent;
use JundFauz\FilamentKompact\Tests\TestCase;
use JundFauz\FilamentKompact\UI\Formatter\Format;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class FormatTest extends TestCase
{
    public static function blankValues(): array
    {
        return [
            'null' => [null],
            'empty string' => [''],
            'whitespace' => ['   '],
        ];
    }

    #[Test]
    #[DataProvider('blankValues')]
    public function every_formatter_returns_a_dash_for_a_blank_value(mixed $value): void
    {
        $this->assertSame('-', Format::gram($value));
        $this->assertSame('-', Format::pcs($value));
        $this->assertSame('-', Format::percentage($value));
        $this->assertSame('-', Format::carat($value));
        $this->assertSame('-', Format::time($value));
    }

    #[Test]
    public function gram_has_three_decimals_rounded_up(): void
    {
        $this->assertSame('12.000 gr', Format::gram(12));
        $this->assertSame('1.235 gr', Format::gram('1.2341'));
        $this->assertSame('0.500 gr', Format::gram(0.5));
        $this->assertSame('0.001 gr', Format::gram('0.0001'));
    }

    public static function zeroValues(): array
    {
        return [
            'int' => [0],
            'float' => [0.0],
            'string' => ['0'],
            'decimal string' => ['0.000'],
        ];
    }

    #[Test]
    #[DataProvider('zeroValues')]
    public function gram_pcs_and_percentage_return_a_dash_for_zero(mixed $value): void
    {
        $this->assertSame('-', Format::gram($value));
        $this->assertSame('-', Format::pcs($value));
        $this->assertSame('-', Format::percentage($value));
    }

    #[Test]
    public function gram_pcs_and_percentage_return_a_dash_for_a_non_numeric_string(): void
    {
        $this->assertSame('-', Format::gram('abc'));
        $this->assertSame('-', Format::pcs('abc'));
        $this->assertSame('-', Format::percentage('abc'));
    }

    #[Test]
    public function carat_keeps_zero(): void
    {
        $this->assertSame('0 K', Format::carat(0));
    }

    #[Test]
    public function pcs_is_an_integer_with_thousand_separators(): void
    {
        $this->assertSame('1,234,567 pcs', Format::pcs(1234567));
        $this->assertSame('12 pcs', Format::pcs('12.9'));
    }

    #[Test]
    public function percentage_and_carat_append_their_unit(): void
    {
        $this->assertSame('12.5%', Format::percentage(12.5));
        $this->assertSame('24 K', Format::carat(24));
    }

    #[Test]
    public function time_keeps_hours_and_minutes(): void
    {
        $this->assertSame('08:30', Format::time('08:30:59'));
        $this->assertSame('08:30', Format::time('08:30'));
    }

    #[Test]
    public function every_formatter_can_be_passed_as_a_first_class_callable_to_format_state_using(): void
    {
        $this->assertSame('1.235 gr', TextColumn::make('weight')->formatStateUsing(Format::gram(...))->formatState('1.2341'));
        $this->assertSame('1,200 pcs', TextColumn::make('stock')->formatStateUsing(Format::pcs(...))->formatState(1200));
        $this->assertSame('12.5%', TextColumn::make('tax')->formatStateUsing(Format::percentage(...))->formatState(12.5));
        $this->assertSame('24 K', TextColumn::make('purity')->formatStateUsing(Format::carat(...))->formatState(24));
        $this->assertSame('08:30', TextColumn::make('shift')->formatStateUsing(Format::time(...))->formatState('08:30:59'));

        $entry = TextEntry::make('weight')->formatStateUsing(Format::gram(...));
        $entry->container(Schema::make(new TableComponent()));

        $this->assertSame('1.235 gr', $entry->formatState('1.2341'));
    }

    #[Test]
    public function plural_methods_format_multiple_values_as_an_array(): void
    {
        $this->assertSame(['1.235 gr', '0.500 gr', '-'], Format::grams('1.2341', 0.5, 0));
        $this->assertSame(['1,200 pcs', '12 pcs', '-'], Format::pcss(1200, '12.9', null));
        $this->assertSame(['12.5%', '50%', '-'], Format::percentages(12.5, 50, '0'));
        $this->assertSame(['24 K', '0 K', '-'], Format::carats(24, 0, ''));
        $this->assertSame(['08:30', '14:05', '-'], Format::times('08:30:59', '14:05:00', null));
    }

    #[Test]
    public function plural_methods_return_a_string_for_a_single_value(): void
    {
        $this->assertSame('1.235 gr', Format::grams('1.2341'));
        $this->assertSame('1,200 pcs', Format::pcss(1200));
        $this->assertSame('12.5%', Format::percentages(12.5));
        $this->assertSame('24 K', Format::carats(24));
        $this->assertSame('08:30', Format::times('08:30:59'));
    }

    #[Test]
    public function plural_methods_throw_when_called_without_arguments(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Format::grams();
    }

    #[Test]
    public function unknown_static_method_throws_bad_method_call_exception(): void
    {
        $this->expectException(BadMethodCallException::class);

        Format::unknown(1);
    }
}
