<?php

use JetBrains\PhpStorm\ArrayShape;

require_once __DIR__.'/../../utils/utils.php';

const HOST = 'http://localhost:8000';

function parse_session_cookie(string $raw): string {
    preg_match('/PHPSESSID=[a-z0-9]+(?=;)/', $raw, $matches);
    return $matches[0];
}

function new_session(array $data, string $host = HOST): string {
    $request = Requests::post($host.'/session.php', [], json_encode($data));
    return parse_session_cookie($request->raw);
}

function setup_account(array $data, $host = HOST): string {
    $request = Requests::post($host.'/user.php', [], json_encode($data));
    return parse_session_cookie($request->raw);
}

#[ArrayShape(['body' => "int", 'code' => "int"])]
function delete_request(string $path, array $headers, $body = ''): array {
    $url = $path;
    $ch = curl_init();

    $headers_list = [];
    foreach($headers as $key => $value) {
        array_push($headers_list, $key.': '.$value);
    }

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers_list);
    $result = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $body = json_decode($result);
    curl_close($ch);

    return [
        'body' => $body,
        'code' => $http_code,
    ];
}

#[ArrayShape(['body' => "int", 'code' => "int"])]
function delete_user(array $data, string $host = HOST): array {
    $session = new_session($data, $host);

    return delete_request($host.'/user.php',
        ['Cookie' => $session],
        json_encode(['password' => $data['password']],
    ));
}

#[ArrayShape(['body' => "int", 'code' => "int"])]
function admin_delete_user(array $admin_creds, int $user_id, string $host = HOST): array {
    $session = new_session($admin_creds, $host);

    return delete_request($host.'/admin/user.php?id='.$user_id,
        ['Cookie' => $session],
        json_encode(['adminPassword' => $admin_creds['password']],
    ));
}