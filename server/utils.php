<?php

require_once __DIR__.'/Config.php';

function match_regex(string $var, string $regex_name): bool {
    $regex = '/'.Config::$regex[$regex_name] . '/i';
    return (bool)preg_match($regex, $var);
}

function hasher(string $password): string {
    $options = [
        'cost' => 12,
    ];

    return password_hash($password, PASSWORD_BCRYPT, $options);
}

function serialise_table_columns($columns): ?string {
    if(!count($columns)) {
        return null;
    }

    if($columns[0] != '*') {
        $string = '';
        foreach($columns as $key) {
            $string = $string.$key.', ';
        }
        return substr($string, 0, -2);
    }

    return '*';
}

function serialise_selectors($selectors): ?string {
    if(!count($selectors)) {
        return null;
    }

    $string = '';
    foreach($selectors as $key => $value) {
        $string = $string.$key.' = :'.$key.' AND ';
    }
    return substr($string, 0, -5);
}

function serialise_setters($setters): ?string {
    if(!count($setters)) {
        return null;
    }

    $string = '';
    foreach($setters as $key => $value) {
        $string = $string.$key.' = :'.$key.', ';
    }

    return substr($string, 0, -2);
}

function serialise_values($values): ?string {
    if(!count($values)) {
        return null;
    }

    $string = '';
    foreach($values as $value) {
        $string = $string.':'.$value.', ';
    }
    return substr($string, 0, -2);
}

function debug_print($output): void {
    fwrite(STDERR, print_r($output, TRUE));
}