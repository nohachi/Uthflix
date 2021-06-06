<?php

function serialise_key_value(string $seperator, string $k_v_seperator, array $array) {
    return implode($seperator, array_map(function($v) use($seperator, $k_v_seperator) {
        return $v.$k_v_seperator.$v;
    }, $array));
}

function serialise_table_columns(array $columns): ?string {
    return $columns[0] == '*' ? '*' : implode(', ', $columns);
}

function serialise_selectors(array $selectors): ?string {
    return count($selectors)
        ? serialise_key_value(' AND ', ' = :', array_keys($selectors))
        : null;
}

function serialise_selectors_same_column(array $selectors, string $selector_id): ?string {
    return implode(' OR ', array_map(function($v) use($selector_id) {
        return $selector_id.' = '.array_values($v)[0];
    }, $selectors));
}

function serialise_setters(array $setters): ?string {
    return count($setters)
        ? serialise_key_value(', ', ' = :', array_keys($setters))
        : null;
}

function serialise_values(array $values): ?string {
    return ':'.implode(', :', $values);
}