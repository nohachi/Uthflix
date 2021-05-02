<?php

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;

const HOST = 'http://localhost:8000';

function new_session($data, $host = HOST): Requests_Response {
    return Requests::post($host.'/session.php', [], json_encode($data));
}

function setup_account($data, $host = HOST) {
    Requests::post($host.'/user.php', [], json_encode($data));
}

function delete_user($data, $host = HOST){
    $request = new_session($data, $host);

    $client = new Client(['base_url' => $host]);
    try {
        $request = $client->request('DELETE', $host.'/user.php', [
            'headers' => ['Authorization' => 'Bearer '.$request->body],
            'body' => json_encode($data),
        ]);
    } catch (GuzzleException $e) { }
    return $request;
}

function generateRandomString($length = 10): string {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}