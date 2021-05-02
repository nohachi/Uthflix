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