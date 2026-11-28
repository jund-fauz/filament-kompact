<?php

use JundFauz\FilamentKompact\Internal\ConfigKey\FormatterConfigKey;
use JundFauz\FilamentKompact\Internal\ConfigKey\MainConfigKey;

return [
    MainConfigKey::translate => true,
    MainConfigKey::placeholder => '-',
    MainConfigKey::placeholderApplier => [],
    MainConfigKey::formatter => true,
    MainConfigKey::appliedFormat => [
        FormatterConfigKey::wrapName,
        FormatterConfigKey::signedChange,
        FormatterConfigKey::enum,
        FormatterConfigKey::boolean,
        FormatterConfigKey::gram,
        FormatterConfigKey::pcs,
        FormatterConfigKey::percentage,
    ],
    MainConfigKey::customFormatter => [
        // FormatterConfigKey::textColumn => ['column_name' => fn (TextColumn $column) => $column->...],
        // FormatterConfigKey::textEntry => ['entry_name' => fn (TextEntry $entry) => $entry->...],
    ],
];