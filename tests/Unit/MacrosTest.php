<?php

namespace JundFauz\FilamentKompact\Tests\Unit;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use JundFauz\FilamentKompact\FilamentKompactServiceProvider;
use JundFauz\FilamentKompact\Macros;
use JundFauz\FilamentKompact\Table\TextColumnMacros;
use JundFauz\FilamentKompact\Tests\Fixtures\FormComponent;
use JundFauz\FilamentKompact\Tests\Fixtures\TableComponent;
use JundFauz\FilamentKompact\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;
use Zvizvi\FilamentColumnFilters\FilamentColumnFilters;
use Zvizvi\FilamentColumnFilters\Filters\SelectColumnFilter;

class MacrosTest extends TestCase
{
    #[Test]
    public function the_service_provider_registers_every_macro(): void
    {
        $this->assertTrue(TextColumn::hasMacro('formatId'));
        $this->assertTrue(TextColumn::hasMacro('searchSortable'));
        $this->assertTrue(TextEntry::hasMacro('formatId'));
        $this->assertTrue(Repeater::hasMacro('minItem'));
        $this->assertTrue(Column::hasMacro('createFilter'));
    }

    #[Test]
    public function only_public_static_methods_declared_on_the_macro_class_are_called(): void
    {
        TextColumn::flushMacros();

        (new FilamentKompactServiceProvider($this->app))->applyMacros();

        $this->assertTrue(TextColumn::hasMacro('formatId'));
        $this->assertTrue(TextColumn::hasMacro('searchSortable'));
        $this->assertContains(TextColumnMacros::class, Macros::lists);
    }

    #[Test]
    public function text_column_format_id_pads_the_state_and_adds_the_prefix(): void
    {
        $this->assertSame('INV-005', TextColumn::make('id')->formatId('INV-')->formatState('5'));
        $this->assertSame('P-00042', TextColumn::make('id')->formatId('P-', 5)->formatState('42'));
        $this->assertSame('X-1234', TextColumn::make('id')->formatId('X-')->formatState('1234'));
    }

    #[Test]
    public function text_entry_format_id_pads_the_state_and_adds_the_prefix(): void
    {
        $entry = TextEntry::make('id')->formatId('INV-');
        $entry->container(Schema::make(new TableComponent()));

        $this->assertSame('INV-007', $entry->formatState('7'));
    }

    #[Test]
    public function search_sortable_makes_the_column_searchable_and_sortable(): void
    {
        $column = TextColumn::make('name')->searchSortable();

        $this->assertTrue($column->isSearchable());
        $this->assertTrue($column->isSortable());
    }

    #[Test]
    public function search_sortable_accepts_separate_conditions(): void
    {
        $column = TextColumn::make('name')->searchSortable(sortableCondition: false);

        $this->assertTrue($column->isSearchable());
        $this->assertFalse($column->isSortable());

        $column = TextColumn::make('name')->searchSortable(searchableCondition: false);

        $this->assertFalse($column->isSearchable());
        $this->assertTrue($column->isSortable());
    }

    #[Test]
    public function repeater_min_item_sets_default_and_minimum_items(): void
    {
        $repeater = Repeater::make('items')->minItem(2);

        $this->assertSame(2, $repeater->getMinItems());
        $this->assertCount(2, $repeater->getDefaultState());
    }

    #[Test]
    public function repeater_min_item_hides_the_delete_button_at_or_below_the_minimum(): void
    {
        $livewire = new FormComponent();
        $repeater = Repeater::make('items')->schema([TextInput::make('name')])->minItem(2);
        Schema::make($livewire)->statePath('data')->components([$repeater])->getComponents();

        $hidden = ['style' => 'visibility: hidden;', 'tabindex' => '-1', 'aria-hidden' => 'true'];

        $livewire->data = ['items' => ['a' => ['name' => 'Apple']]];
        $this->assertSame($hidden, $repeater->getAction('delete')->getExtraAttributes());

        $livewire->data = ['items' => ['a' => ['name' => 'Apple'], 'b' => ['name' => 'Bread']]];
        $this->assertSame($hidden, $repeater->getAction('delete')->getExtraAttributes());

        $livewire->data = ['items' => ['a' => ['name' => 'Apple'], 'b' => ['name' => 'Bread'], 'c' => ['name' => 'Cola']]];
        $this->assertSame([], $repeater->getAction('delete')->getExtraAttributes());
    }

    #[Test]
    public function repeater_min_item_accepts_a_closure(): void
    {
        $livewire = new FormComponent();
        $livewire->data = ['min' => 2];

        $repeater = Repeater::make('items')
            ->schema([TextInput::make('name')])
            ->minItem(fn (Get $get): int => (int) $get('min'));

        Schema::make($livewire)->statePath('data')->components([
            TextInput::make('min'),
            $repeater,
        ])->getComponents();

        $this->assertSame(2, $repeater->getMinItems());
        $this->assertCount(2, $repeater->getDefaultState());

        $hidden = ['style' => 'visibility: hidden;', 'tabindex' => '-1', 'aria-hidden' => 'true'];

        $livewire->data = ['min' => 2, 'items' => ['a' => ['name' => 'Apple'], 'b' => ['name' => 'Bread']]];
        $this->assertSame($hidden, $repeater->getAction('delete')->getExtraAttributes());

        $livewire->data = ['min' => 1, 'items' => ['a' => ['name' => 'Apple'], 'b' => ['name' => 'Bread']]];
        $this->assertSame([], $repeater->getAction('delete')->getExtraAttributes());
    }

    #[Test]
    public function column_create_filter_attaches_a_select_column_filter(): void
    {
        $column = TextColumn::make('name')->createFilter();

        $this->assertInstanceOf(SelectColumnFilter::class, FilamentColumnFilters::getColumnFilter($column));
    }

    #[Test]
    public function column_create_filter_skips_a_column_with_an_empty_count(): void
    {
        $column = TextColumn::make('name')->createFilter((object) ['name_count' => 0]);

        $this->assertNull(FilamentColumnFilters::getColumnFilter($column));
    }
}
