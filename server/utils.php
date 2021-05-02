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

function get_token(array $headers): ?string {
    if(
        array_key_exists('Authorization', $headers) &&
        !empty(trim(headers['Authorization']))
    ) {
        return explode(' ', trim($headers['Authorization']))[1];
    }

    return null;
}