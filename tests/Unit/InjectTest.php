<?php

namespace JundFauz\FilamentKompact\Tests\Unit;

use Filament\Actions\CreateAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\ServiceProvider;
use JundFauz\FilamentKompact\FilamentKompactServiceProvider;
use JundFauz\FilamentKompact\Helper\AddAction;
use JundFauz\FilamentKompact\Internal\ConfigKey\FormatterConfigKey;
use JundFauz\FilamentKompact\Internal\ConfigKey\MainConfigKey;
use JundFauz\FilamentKompact\Tests\Fixtures\TableComponent;
use JundFauz\FilamentKompact\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class InjectTest extends TestCase
{
    private function inject(array $config): void
    {
        config(['filament-kompact' => [...config('filament-kompact'), ...$config]]);

        (new FilamentKompactServiceProvider($this->app))->inject();
    }

    private function entry(string $name): TextEntry
    {
        $entry = TextEntry::make($name);
        $entry->container(Schema::make(new TableComponent()));

        return $entry;
    }

    #[Test]
    public function the_config_is_merged_and_publishable(): void
    {
        $this->assertTrue(config('filament-kompact.' . MainConfigKey::translate));
        $this->assertSame('-', config('filament-kompact.' . MainConfigKey::placeholder));
        $this->assertArrayHasKey(FilamentKompactServiceProvider::class, ServiceProvider::$publishes);
    }

    #[Test]
    public function the_formatter_formats_columns_by_the_column_naming_convention(): void
    {
        $this->assertSame('150.500 gr', TextColumn::make('weight_gram')->formatState('150.5'));
        $this->assertSame('-', TextColumn::make('weight_gram')->formatState('0'));
        $this->assertSame('1,200 pcs', TextColumn::make('stock_pcs')->formatState('1200'));
        $this->assertSame('5.5%', TextColumn::make('tax_percentage')->formatState('5.5'));
        $this->assertSame('Acme', TextColumn::make('brand')->formatState('Acme'));
    }

    #[Test]
    public function the_formatter_formats_entries_too(): void
    {
        $this->assertSame('150.500 gr', $this->entry('weight_gram')->formatState('150.5'));
        $this->assertSame('3 pcs', $this->entry('stock_pcs')->formatState('3'));
    }

    #[Test]
    public function the_formatter_turns_boolean_and_enum_columns_into_badges(): void
    {
        $this->assertTrue(TextColumn::make('active_is')->isBadge());
        $this->assertTrue(TextColumn::make('status_enum')->isBadge());
        $this->assertFalse(TextColumn::make('brand')->isBadge());
    }

    #[Test]
    public function the_formatter_wraps_name_and_colors_a_signed_change(): void
    {
        $this->assertTrue(TextColumn::make('name')->canWrap());
        $this->assertFalse(TextColumn::make('brand')->canWrap());

        $change = TextColumn::make('stock_change');
        $this->assertSame('+', $change->getPrefix(5));
        $this->assertNull($change->getPrefix(-5));
        $this->assertSame('success', $change->getColor(5));
        $this->assertSame('danger', $change->getColor(-5));
        $this->assertSame('gray', $change->getColor(0));
    }

    #[Test]
    public function a_custom_formatter_applies_on_the_column_with_that_name(): void
    {
        $this->inject([MainConfigKey::customFormatter => [
            FormatterConfigKey::textColumn => ['brand' => fn (TextColumn $column) => $column->formatStateUsing(fn ($state) => strtoupper($state))],
            FormatterConfigKey::textEntry => ['brand' => fn (TextEntry $entry) => $entry->formatStateUsing(fn ($state) => "entry:$state")],
        ]]);

        $this->assertSame('ACME', TextColumn::make('brand')->formatState('Acme'));
        $this->assertSame('Acme', TextColumn::make('name')->formatState('Acme'));
        $this->assertSame('entry:Acme', $this->entry('brand')->formatState('Acme'));
    }

    #[Test]
    public function the_default_placeholder_applies_only_where_the_applier_says(): void
    {
        $this->assertNull(TextColumn::make('brand')->getPlaceholder());

        $this->inject([MainConfigKey::placeholderApplier => ['column']]);

        $this->assertSame('-', TextColumn::make('brand')->getPlaceholder());
        $this->assertNull($this->entry('brand')->getPlaceholder());
    }

    #[Test]
    public function the_default_placeholder_can_apply_on_one_named_column(): void
    {
        $this->inject([MainConfigKey::placeholderApplier => ['column' => 'brand', 'entry']]);

        $this->assertSame('-', TextColumn::make('brand')->getPlaceholder());
        $this->assertNull(TextColumn::make('name')->getPlaceholder());
        $this->assertSame('-', $this->entry('name')->getPlaceholder());
    }

    #[Test]
    public function format_address_keeps_the_part_after_the_last_comma(): void
    {
        $this->assertTrue(TextColumn::hasMacro('formatAddress'));
        $this->assertTrue(TextEntry::hasMacro('formatAddress'));
        $this->assertSame('Bandung', TextColumn::make('address')->formatAddress()->formatState('Jl. Merdeka 1, Bandung'));
        $this->assertSame('Bandung', $this->entry('address')->formatAddress()->formatState('Jl. Merdeka 1,  Bandung '));
        $this->assertSame('Bandung', TextColumn::make('address')->formatAddress()->formatState('Bandung'));
    }

    #[Test]
    public function create_action_convert_to_add_replaces_buat_with_tambah_and_sets_the_icon(): void
    {
        $this->assertTrue(CreateAction::hasMacro('convertToAdd'));

        $action = CreateAction::make()->label('Buat ')->modelLabel('Produk')->convertToAdd();

        $this->assertSame('Tambah Produk', $action->getLabel());
        $this->assertNotNull($action->getIcon());

        $custom = CreateAction::make()->convertToAdd('heroicon-o-plus-circle');
        $this->assertSame('heroicon-o-plus-circle', $custom->getIcon());
    }

    #[Test]
    public function convert_to_add_uses_the_globally_configured_icon(): void
    {
        $this->assertSame(Heroicon::Plus, CreateAction::make()->convertToAdd()->getIcon());

        AddAction::iconUsing('heroicon-o-plus-circle');

        try {
            $this->assertSame('heroicon-o-plus-circle', CreateAction::make()->convertToAdd()->getIcon());
            $this->assertSame('heroicon-o-bolt', CreateAction::make()->convertToAdd('heroicon-o-bolt')->getIcon());
        } finally {
            AddAction::iconUsing(null);
        }

        $this->assertSame(Heroicon::Plus, CreateAction::make()->convertToAdd()->getIcon());
    }
}