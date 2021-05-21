<?php

require_once __DIR__.'/Config.php';
require_once __DIR__.'/classes/DatabaseConnection.php';

function match_regex(string $var, string $regex_name): bool {
    $regex = '/'.Config::$regex[$regex_name] . '/i';
    return (bool)preg_match($regex, $var);
}

function hasher(string $password): string {
    $options = [
        'cost' => $_ENV['HASH_ROUNDS'],
    ];

    return password_hash($password, PASSWORD_BCRYPT, $options);
}

function serialise_table_columns(array $columns): ?string {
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

function serialise_selectors(array $selectors): ?string {
    if(!count($selectors)) {
        return null;
    }

    $string = '';
    foreach($selectors as $key => $value) {
        $string = $string.$key.' = :'.$key.' AND ';
    }
    return substr($string, 0, -5);
}

function serialise_selectors_same_column(array $selectors, string $selector_id): ?string {
    $serialised = '';
    foreach($selectors as $value) {
        foreach($value as $v) {
            $serialised .= $selector_id.' = '.$v.' OR ';
        }
    }
    return substr($serialised, 0, -4);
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

function serialise_values(array $values): ?string {
    if(!count($values)) {
        return null;
    }

    $string = '';
    foreach($values as $value) {
        $string = $string.':'.$value.', ';
    }
    return substr($string, 0, -2);
}

/* https://stackoverflow.com/a/9546302 */
function array_flat(array $array): array {
    $result = array();

    foreach($array as $key => $value)  {
        if(is_array($value)) {
            $result = array_merge($result, array_flat($value));
        } else {
            $result[$key] = $value;
        }
    }

    return $result;
}

function authRole(DatabaseConnection $conn, ?int $id, int $role): bool {
    return (bool)$conn->selectQuery(
        'SELECT role FROM users WHERE id = :id AND role = :role', [
            'id' => $id,
            'role' => $role,
        ]
    );
}

function print_json($output, bool $pretty = true): void {
    debug_print(json_encode($output, JSON_PRETTY_PRINT));
}

function debug_print($output): void {
    fwrite(STDERR, print_r($output.PHP_EOL, TRUE));
}