# Filament Kompact

[English](README.md)

Kumpulan fungsi dan makro untuk membangun aplikasi Laravel dengan Filament. Paket ini menggunakan [Eloquent Kompact](https://github.com/jund-fauz/eloquent-kompact) dan [konvensi penamaan kolomnya](https://github.com/jund-fauz/eloquent-kompact#column-naming-convention).

```bash
composer require jund-fauz/filament-kompact
```

Gunakan PHP 8.3+, Laravel 13, Filament 5, dan Eloquent Kompact `^3.22` atau `^4.0`. Laravel mendaftarkan service provider secara otomatis melalui package discovery.

Jika aplikasi Anda memanggil fungsi bantuan Eloquent Kompact secara langsung, baca [panduan migrasi 4.0](https://github.com/jund-fauz/eloquent-kompact/blob/v4.0.0/UPGRADE.id.md) sebelum beralih ke 4.x.

Untuk menggunakan filter kolom, pasang [zvizvi/filament-column-filters](https://github.com/zvizvi/filament-column-filters) dan daftarkan pluginnya pada panel. Jika plugin belum terpasang atau terdaftar, tabel tetap berfungsi tanpa filter kolom.

```bash
composer require zvizvi/filament-column-filters
```

```php
use Zvizvi\FilamentColumnFilters\FilamentColumnFiltersPlugin;

public function panel(Panel $panel): Panel
{
    return $panel->plugin(FilamentColumnFiltersPlugin::make());
}
```

- [Latar belakang](#latar-belakang)
- [Versi](#versi)
- [KompactTable](#kompacttable)
- [Kolom waktu](#kolom-waktu)
- [Filter kolom](#filter-kolom)
- [Konfigurasi](#konfigurasi)
- [Makro](#makro)
- [Format](#format)
- [Pengujian](#pengujian)

## Latar belakang

Filament Kompact berasal dari aplikasi ERP yang juga melahirkan Eloquent Kompact. Setelah model mengikuti konvensi penamaan kolom, banyak resource Filament menggunakan definisi kolom waktu, filter, dan format yang sama. `KompactTable` dan makro dalam paket ini menerapkan pengaturan tersebut berdasarkan nama kolom.

Paket ini hanya memuat fungsi umum. Aturan bisnis, data, dan kredensial tetap berada di aplikasi masing-masing.

## Versi

Paket ini mengikuti [Semantic Versioning](https://semver.org). Versi mayor menandai perubahan yang memutus kompatibilitas, versi minor menambahkan fitur yang kompatibel, dan versi patch memperbaiki bug. Kelas dan metode bertanda `@internal` dapat berubah di rilis mana pun.

## KompactTable

Turunkan kelas tabel dari `KompactTable`, lalu panggil `static::table()` dari `configure()`.

```php
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use JundFauz\FilamentKompact\Concerns\KompactTable;

class ProductsTable extends KompactTable
{
    protected static array $statsColumns = ['name', 'brand', 'category.name'];

    public static function configure(Table $table): Table
    {
        return static::table($table);
    }

    protected static function getColumns(): array
    {
        return [
            TextColumn::make('name')->searchSortable(),
            TextColumn::make('brand'),
            TextColumn::make('category.name'),
        ];
    }
}
```

Di resource Filament, gunakan kelas tabel tadi.

```php
// ProductResource
public static function table(Table $table): Table
{
    return ProductsTable::configure($table);
}
```

Secara bawaan, tabel menyertakan fitur berikut.

- [Kolom waktu](#kolom-waktu) setelah kolom yang Anda tentukan.
- [Filter kolom](#filter-kolom) untuk setiap kolom di `$statsColumns` yang memiliki nilai.
- `TrashedFilter` untuk memfilter data yang sudah dihapus.
- Aksi edit dan hapus berupa ikon dengan tooltip. Untuk data yang sudah dihapus, tersedia aksi hapus permanen dan pulihkan. Aksi lihat disembunyikan dengan CSS.
- Aksi massal untuk menghapus, menghapus permanen, dan memulihkan data.
- Penyimpanan filter, urutan, dan pencarian dalam sesi.

### Opsi

| Properti | Nilai awal | Fungsi |
|---|---|---|
| `$statsColumns` | `[]` | Menentukan kolom yang mendapat filter |
| `$recordActionOnlyShowIcon` | `true` | Menampilkan aksi sebagai ikon dengan tooltip |
| `$showTimestamps` | `true` | Menambahkan kolom waktu |
| `$showDeletedAt` | `true` | Menambahkan kolom `deleted_at` |
| `$persistInSession` | `true` | Menyimpan filter, urutan, dan pencarian dalam sesi |

### Metode yang dapat disesuaikan

| Metode | Perilaku bawaan |
|---|---|
| `getColumns()` | `[]` |
| `getStatsColumn()` | `$statsColumns` |
| `getFilters()` | `[TrashedFilter::make()]` |
| `getRecordActions()` | Edit, hapus, hapus permanen, dan pulihkan |
| `getToggledViewAction()` | `true` menambahkan aksi lihat yang tersembunyi |
| `getToolbarActions()` | Hapus, hapus permanen, dan pulihkan secara massal |
| `configureColumnFilter(ColumnFilter $filter, Column $column)` | Tanpa penyesuaian. Gunakan `$column->getName()` untuk mengatur filter per kolom |
| `getModifiedQuery()` | Mengembalikan kueri semula |

## Kolom waktu

```php
use JundFauz\FilamentKompact\Table\ColumnTimestamps;

$table->columns([
    TextColumn::make('name'),
    ...ColumnTimestamps::tableColumns(),        // created_at, updated_at, deleted_at
    // ...ColumnTimestamps::tableColumns(false) // tanpa deleted_at
]);
```

Kolom waktu memakai format `d-m-Y, H:i`. Pengguna dapat mengurutkan data dan mengatur visibilitas kolom. Awalnya `updated_at` dan `deleted_at` tersembunyi. Jika plugin filter kolom terdaftar pada panel, `created_at` juga mendapat filter tanggal.

## Filter kolom

`Filter::createForColumn()` menambahkan filter pilihan yang berisi nilai unik dan tidak kosong dari kolom.

```php
use JundFauz\FilamentKompact\Helper\Filter;

Filter::createForColumn(TextColumn::make('brand'));
TextColumn::make('brand')->createFilter(); // versi makro
```

| Kolom | Pilihan filter |
|---|---|
| `active_is` | `Not active` dan `Active` |
| `weight_gram`, `stock_pcs`, `tax_percentage` | Label mengikuti [Format](#format) |
| `carat`, `products.carat` | [Format::carat()](#format) menampilkan `24` sebagai `24 K`. Nilai filter tetap `24`. Nama kolom terakhir harus persis `carat`. |
| `status_enum` | Nilai enum |
| `category.name` | Nama kategori yang digunakan oleh data tabel melalui relasi `BelongsTo`, `HasOne`, atau `HasMany` |

`Filter::getCount()` menghitung nilai yang tidak kosong untuk beberapa kolom dalam satu kueri. Teruskan hasilnya ke `createFilter()` agar kolom kosong tidak mendapat filter.

```php
$stats = Filter::getCount(Product::class, 'brand', 'name');

TextColumn::make('brand')->createFilter($stats);
```

| Parameter lain pada `createForColumn()` | Fungsi |
|---|---|
| `$searchable` | Mengaktifkan pencarian pada kolom |
| `$customConfiguration` | Mengatur filter melalui `fn (ColumnFilter $filter, Column $column)` |
| `$customFilterOptionConfiguration` | Menyesuaikan kueri pilihan filter untuk kolom relasi |

### Konfigurasi global

Untuk menerapkan pengaturan pada setiap filter kolom, daftarkan callback di service provider.

```php
Filter::configureUsing(function (ColumnFilter $filter, Column $column) {
    $filter->multiple();
});
```

Untuk mengubah kueri pilihan filter pada kolom relasi, terima `$query` dan `$relationNames` sebagai referensi lalu ganti nilainya sesuai kebutuhan. Fungsi `$walk` menelusuri relasi dengan aturan bawaan.

```php
Filter::resolveOptionQueryUsing(function (&$query, &$relationNames, string $columnName, Closure $walk) {
    if ($columnName === 'category.name') {
        $query = Product::query()->where('active_is', true);
    }
});
```

## Konfigurasi

Service provider memuat `config/filament-kompact.php`. Untuk mengubah pengaturan bawaan, salin berkas konfigurasi ke aplikasi dengan perintah berikut.

```bash
php artisan vendor:publish --tag=filament-kompact-config
```

| Kunci | Fungsi |
|---|---|
| `auto-translate` | Memanggil `translateLabel()` pada setiap aksi, field, kolom, dan entri |
| `default-placeholder` | Menentukan teks pengganti untuk komponen yang dipilih melalui `applying-placeholder-on`. Gunakan `null` untuk menonaktifkannya |
| `applying-placeholder-on` | Gunakan `'column'` atau `'entry'` untuk semua komponen jenis tersebut, atau `'column' => 'name'` untuk kolom tertentu |
| `use-formatter` | Mengaktifkan pemformatan `TextColumn` dan `TextEntry` |
| `applying-format-on` | Memilih format dari `FormatterConfigKey`, yaitu `wrapName`, `attributes`, `signedChange`, `enum`, `boolean`, `gram`, `pcs`, dan `percentage` |
| `custom-formatter` | Memetakan `FormatterConfigKey::textColumn` atau `textEntry` ke `['column_name' => fn ($column) => ...]` |

Format `gram`, `pcs`, `percentage`, `enum`, dan `boolean` mengikuti konvensi penamaan kolom seperti `weight_gram` dan `active_is`. Aktifkan `attributes` hanya untuk model yang memiliki metode `attributesSummary()`.

## Makro

| Makro | Fungsi |
|---|---|
| `TextColumn::formatId(string $prefix, ?int $digit = 3)` | Menambahkan nol di depan angka dan memberi awalan, misalnya `5` menjadi `INV-005` |
| `TextEntry::formatId(string $prefix, ?int $digit = 3)` | Memformat ID pada infolist dengan cara yang sama |
| `TextColumn::formatAddress()` / `TextEntry::formatAddress()` | Mengambil bagian setelah koma terakhir, misalnya `Jl. Merdeka 1, Bandung` menjadi `Bandung` |
| `CreateAction::convertToAdd($icon = null)` | Mengganti `Buat` dengan `Tambah` pada label. Prioritas ikon dimulai dari argumen, lalu `AddAction::iconUsing()`, lalu `Heroicon::Plus` |
| `TextColumn::searchSortable($sortableCondition = true, $searchableCondition = true)` | Mengatur `sortable()` dan `searchable()` dengan argumen masing-masing |
| `Repeater::minItem(int\|Closure $count)` | Menetapkan jumlah awal dan minimum item ke `$count`, lalu menyembunyikan tombol hapus saat jumlah item mencapai batas minimum atau kurang |
| `Column::createFilter(?object $stats = null)` | Memanggil `Filter::createForColumn()` jika plugin filter kolom terdaftar |

```php
TextColumn::make('id')->formatId('INV-');
TextColumn::make('code')->formatId('P-', 5); // 42 → P-00042
```

Atur ikon bawaan untuk semua pemanggilan `convertToAdd()` di metode `boot()` pada service provider.

```php
AddAction::iconUsing(FontAwesomeIcon::Plus);
```

## Format

Semua metode mengembalikan `-` untuk nilai kosong. Metode `gram()`, `pcs()`, dan `percentage()` juga mengembalikan `-` untuk nol dan string nonnumerik.

| Metode | Contoh |
|---|---|
| `Format::gram()` | `1.2341` → `1.235 gr` (tiga angka desimal, dibulatkan ke atas) |
| `Format::pcs()` | `1234567` → `1,234,567 pcs` |
| `Format::percentage()` | `12.5` → `12.5%` |
| `Format::carat()` | `24` → `24 K` |
| `Format::time()` | `08:30:59` → `08:30` |

Nama parameter setiap metode adalah `$state`, sehingga Anda dapat meneruskan metode langsung ke `formatStateUsing()`.

```php
TextColumn::make('weight')->formatStateUsing(Format::gram(...));
```

Tambahkan `s` pada nama metode untuk memformat beberapa nilai sekaligus. Metode `grams()`, `pcss()`, `percentages()`, `carats()`, dan `times()` mengembalikan array untuk beberapa argumen atau satu string untuk satu argumen.

```php
Format::grams('1.2341', 0.5, 0); // ['1.235 gr', '0.500 gr', '-']
Format::pcss(1200);              // '1,200 pcs'
```

## Pengujian

```bash
composer test           # Unit, Feature, dan Livewire seperti di CI
composer test:unit      # Makro dan fungsi bantuan
composer test:feature   # Halaman panel Filament melalui HTTP
composer test:livewire  # Halaman panel melalui Livewire::test()
composer test:browser   # Panel di Chrome dengan Laravel Dusk, hanya lokal
```

Tes Feature, Livewire, dan Browser menggunakan panel Filament dengan `ProductResource` di `tests/Fixtures/Filament`.

Tes Browser memerlukan Google Chrome dan ChromeDriver yang sesuai. Jalankan `vendor/bin/dusk-updater detect --auto-update` untuk memasang driver. Atur `DUSK_HEADED=1` untuk menampilkan jendela Chrome selama pengujian. CI tidak menjalankan tes Browser.

## Lisensi

MIT. Lihat [LICENSE](LICENSE).
