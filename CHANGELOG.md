# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [2.2.0] - 2026-12-16

### Added

- Added support for Eloquent Kompact `^4.0`. Applications can continue using `^3.22`.

### Documentation

- Updated both READMEs with the supported versions and links to the Eloquent Kompact 4.0 upgrade guides.

### Tests

- Expanded the GitHub Actions test matrix to cover both Eloquent Kompact version ranges on PHP 8.3, 8.4 and 8.5.

## [2.1.0] - 2026-12-15

### Added

- `Filter::createForColumn()` now uses `Format::carat()` for option labels on direct and related columns named `carat`. For example, the label is `24 K` and the filter value stays `24`.

### Documentation

- Added an Indonesian README and documented carat filter labels in both languages.

### Tests

- Verified that `carat` and `products.carat` keep their original filter values and display formatted labels, while `min_carat` stays unchanged.

## [2.0.0] - 2026-12-12

### Changed

- **Breaking:** requires Eloquent Kompact `^3.22`; applications using an earlier Eloquent Kompact version need to upgrade it.
- Column filter availability counts now use the table query, so filters reflect the records selected for that table.
- `Filter::getCount()` ignores empty strings when counting non-empty column values.

### Tests

- Added a test verifying that column filter availability respects the table query.

## [1.2.0] - 2026-12-03

### Added

- Plural variadic variants of every `Format` method via `__callStatic()`: `Format::grams()`, `Format::pcss()`, `Format::percentages()`, `Format::carats()`, and `Format::times()`. Each formats every passed value with the corresponding singular formatter and returns an array for multiple values or a single string for one; throws `InvalidArgumentException` when called with no arguments and `BadMethodCallException` for unknown methods.

### Tests

- Added unit tests for `Format`'s plural variadic methods (`grams()`, `pcss()`, `percentages()`, `carats()`, `times()`), covering multiple values, single-value normalization, zero arguments, and unknown static methods.

## [1.1.0] - 2026-12-02

### Changed

- `Repeater::minItem()` now also accepts a `Closure` (`int|Closure $count`), evaluated dynamically via Filament's `evaluate()` for default items, minimum items, and delete button visibility.

### Tests

- Added a unit test for `Repeater::minItem()` with a `Closure`, covering dynamic default items, minimum items, and delete button visibility.

## [1.0.0] - 2026-12-02

First stable release.

### Changed

- **Breaking:** replaced `Repeater::minOneItem()` with `Repeater::minItem(int $count)`, which sets `defaultItems($count)`, `minItems($count)`, and hides the delete button while the item count is at or below `$count`. Callers using `->minOneItem()` need to update to `->minItem(1)`.

### Tests

- Updated the unit, feature, Livewire, and browser tests for `Repeater::minItem(int $count)`, including verifying default items, minimum items, and delete button visibility with `$count > 1`.

## [0.7.0] - 2026-12-01

### Changed

- **Breaking:** renamed the parameter of `Format::gram()`, `Format::pcs()`, `Format::percentage()`, `Format::carat()` (was `$num`) and `Format::time()` (was `$value`) to `$state`, so they can be passed directly to Filament's `formatStateUsing()` as first-class callables (e.g. `->formatStateUsing(Format::gram(...))`). Callers using named arguments (`num:` / `value:`) need to update to `state:`.

### Tests

- Added a test that every `Format` method works as a first-class callable in `formatStateUsing()`.

## [0.6.0] - 2026-11-29

### Added

- `AddAction::iconUsing()`: sets the icon of every `CreateAction::convertToAdd()` call without an icon of its own, like `Filter::configureUsing()`.

### Tests

- Added a test for the global icon of `convertToAdd()`.

## [0.5.0] - 2026-11-28

### Added

- Config file `filament-kompact.php` (publish tag `filament-kompact-config`) and `FilamentKompactServiceProvider::inject()`, which configures Filament components from it: automatic label translation, a default placeholder, and the `TextColumn`/`TextEntry` formatters (wrap `name`, signed `*change*` colors, badges for `enum` and `boolean` columns, `gram`/`pcs`/`percentage` formats) plus custom formatters per column name.
- `TextColumn::formatAddress()` and `TextEntry::formatAddress()`: keep the part of the state after the last comma.
- `CreateAction::convertToAdd()`: replaces `Buat` with `Tambah` in the label and sets the icon.

### Tests

- Added `InjectTest` for the injected defaults, the config keys, `formatAddress()` and `convertToAdd()`.

## [0.4.1] - 2026-11-27

### Fixed

- Checks required filter columns with Eloquent Kompact's `is_not()` helper, keeping compatibility with Eloquent Kompact `^2.0` and `^3.0`.

## [0.4.0] - 2026-11-16

### Changed

- **Breaking:** requires Eloquent Kompact `^2.0.0` instead of `^1.4.0`. An app that requires Eloquent Kompact `1.x` itself has to upgrade it too, see its [upgrade guide](https://github.com/jund-fauz/eloquent-kompact/blob/main/UPGRADE.md) (e.g. the array helpers moved to the `JundFauz\EloquentKompact\Array` namespace).
- **Breaking:** `Format::gram()`, `Format::pcs()` and `Format::percentage()` return `-` for a non-numeric string, like for `0`. Before, `Format::pcs('abc')` gave `0 pcs`, `Format::percentage('abc')` gave `abc%` and `Format::gram('abc')` threw a `NumberFormatException`. They check for zero with `same_with($num, 0.0, 'float')`, because Eloquent Kompact `2.0` removed `is_zero()`.
- `Filter::getCount()` uses `Array\flat()`, the new name of Eloquent Kompact's `array_flat()`.

### Tests

- Replaced the test for a non-numeric string in `Format::pcs()` and `Format::percentage()` by one that expects `-` from `gram()`, `pcs()` and `percentage()`.

## [0.3.1] - 2026-11-11

### Changed

- Requires Eloquent Kompact `^1.4.0` instead of `^1.0.0`.

### Fixed

- `Format::pcs()` and `Format::percentage()` take a non-numeric string again (`'abc'` gives `0 pcs` and `abc%`), as before `0.3.0`. In `0.3.0` it threw a `TypeError` from Eloquent Kompact's `is_zero()`, which accepts any value since Eloquent Kompact `1.4.0`.

### Tests

- Added a test for a non-numeric string in `Format::pcs()` and `Format::percentage()`.

## [0.3.0] - 2026-11-10

### Changed

- **Breaking:** `Format::gram()`, `Format::pcs()` and `Format::percentage()` return `-` for `0` (also `'0'` and `'0.000'`), like for a blank value. Before, they returned `0.000 gr`, `0 pcs` and `0%`. A column filter option of `0` on a `_gram`, `_pcs` or `_percentage` column is labelled `-` too. These three formatters now only take numeric values: a non-numeric string throws a `TypeError`.

### Tests

- Added Feature tests (a Filament panel requested over HTTP), Livewire tests (`Livewire::test()` on the resource pages) and browser tests (Laravel Dusk, local only) that use every macro and helper in a `ProductResource`.
- Added Unit tests for `KompactTable::configureColumnFilter()`, `getModifiedQuery()` and `$persistInSession`, and for the `_pcs`, `_percentage` and `_enum` options and the `HasMany` and other relations of `Filter::createForColumn()`.
- Updated the `Format` tests for `0`.
- Added the scripts `test:unit`, `test:feature`, `test:livewire` and `test:browser`.
- Added `orchestra/testbench-dusk` `~11.5.0` as a dev dependency. It requires `orchestra/testbench-core` 11.5, which conflicts with PHPUnit 13.4+, so the dev constraint of PHPUnit is `^13.0` (13.3) until `orchestra/testbench` 11.4 is released.

## [0.2.1] - 2026-11-10

### Fixed

- `Repeater::minOneItem()` names the parameter of its delete-button closure `$component`, which Filament injects. Before, `$repeater` could not be resolved and rendering the delete button threw a `BindingResolutionException`, so the button of the last item was never hidden.

### Tests

- Added a test that the delete button of `minOneItem()` is hidden with one item and shown with two.

## [0.2.0] - 2026-11-09

### Changed

- **Breaking:** requires Eloquent Kompact `^1.0` instead of `^0.100`. An app that requires Eloquent Kompact `0.x` itself has to upgrade it too, see its [changelog](https://github.com/jund-fauz/eloquent-kompact/blob/main/CHANGELOG.md#100---2026-11-09) (e.g. the `fillable.exclude_column_by` config).
- `Filter` uses `ColumnCheck`, the new name of Eloquent Kompact's `Checker`.

## [0.1.1] - 2026-11-09

### Fixed

- `ColumnTimestamps`, `KompactTable` and `Filter::createForColumn()` (and so `Column::createFilter()`) check `Column::hasMacro('columnFilter')` instead of whether `zvizvi/filament-column-filters` is installed. Before, a table threw a `BadMethodCallException` when the package was installed but its plugin was not registered on the panel; now the column filters are left out.

### Tests

- Added tests for tables built without the column filter plugin.

## [0.1.0] - 2026-11-09

First release.

### Added

- `KompactTable`: a base class that builds a Filament table with the timestamp columns, a `TrashedFilter`, icon-only record actions (view, edit, delete, force delete, restore) that follow the trashed state of the record, bulk actions, and a column filter for every column listed in `$statsColumns`.
- `ColumnTimestamps::tableColumns()`: sortable and toggleable `created_at`, `updated_at` and `deleted_at` columns, with a date column filter on `created_at`.
- `Filter::createForColumn()`: a select column filter whose options are the distinct values of the column, also through `BelongsTo` and `HasOne`/`HasMany` relations (`category.name`). Labels are formatted by the column token (`_gram`, `_pcs`, `_percentage`, `_enum`, `_is`).
- `Filter::getCount()`: counts the non-empty values of each column, so a column without values gets no filter.
- `Filter::configureUsing()` and `Filter::resolveOptionQueryUsing()`: global hooks for every column filter and for the options query of a relational column.
- Macros `TextColumn::formatId()`, `TextEntry::formatId()`, `TextColumn::searchSortable()`, `Repeater::minOneItem()` and `Column::createFilter()`.
- `Format`: `gram()`, `pcs()`, `percentage()`, `carat()` and `time()`, which return `-` for a blank value.

### Fixed

- `KompactTable` returns its record actions and columns with `all()` instead of `toArray()`, which serialized every action without a record and threw a `TypeError`.
- `Filter::getCount()` works with Eloquent Kompact 0.99+, where `collect()` without a value throws.
- Filter options of a decimal column keep their value (`150.5`) instead of being truncated to an `int` array key (`150`).
- `Format::gram()` keeps the decimals of a `float` (`0.5` gave `0.000 gr`).
- `ColumnTimestamps` only adds the date column filter when `zvizvi/filament-column-filters` is installed.

### Tests

- Added tests for `KompactTable`, `ColumnTimestamps`, `Filter`, the macros and `Format`, and a GitHub Actions workflow on PHP 8.3–8.5 with Laravel 13.

[Unreleased]: https://github.com/jund-fauz/filament-kompact/compare/v2.2.0...HEAD
[2.2.0]: https://github.com/jund-fauz/filament-kompact/compare/v2.1.0...v2.2.0
[2.1.0]: https://github.com/jund-fauz/filament-kompact/compare/v2.0.0...v2.1.0
[2.0.0]: https://github.com/jund-fauz/filament-kompact/compare/v1.2.0...v2.0.0
[1.2.0]: https://github.com/jund-fauz/filament-kompact/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/jund-fauz/filament-kompact/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/jund-fauz/filament-kompact/compare/v0.7.0...v1.0.0
[0.7.0]: https://github.com/jund-fauz/filament-kompact/compare/v0.6.0...v0.7.0
[0.6.0]: https://github.com/jund-fauz/filament-kompact/compare/v0.5.0...v0.6.0
[0.5.0]: https://github.com/jund-fauz/filament-kompact/compare/v0.4.1...v0.5.0
[0.4.1]: https://github.com/jund-fauz/filament-kompact/compare/v0.4.0...v0.4.1
[0.4.0]: https://github.com/jund-fauz/filament-kompact/compare/v0.3.1...v0.4.0
[0.3.1]: https://github.com/jund-fauz/filament-kompact/compare/v0.3.0...v0.3.1
[0.3.0]: https://github.com/jund-fauz/filament-kompact/compare/v0.2.1...v0.3.0
[0.2.1]: https://github.com/jund-fauz/filament-kompact/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/jund-fauz/filament-kompact/compare/v0.1.1...v0.2.0
[0.1.1]: https://github.com/jund-fauz/filament-kompact/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/jund-fauz/filament-kompact/releases/tag/v0.1.0
