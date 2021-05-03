<?php
namespace Controllers;

use JwtHandler;

require_once __DIR__.'/../classes/JwtHandler.php';

class SessionController {
    public static function newSession($conn, $body) {
        $result = $conn->selectFirstQuery(
            'SELECT id, username, password, role FROM users WHERE username = :username;',
            ['username' => $body['username']],
        );

        if(!$result || !password_verify($body['password'], $result['password'])) {
            http_response_code(401);
            return;
        }

        $jwt = new JwtHandler();
        $token = $jwt->jwtEncodeData(['id' => $result['id']]);

        header("Content-Type: text/plain; charset=UTF-8");

        echo $token;
        http_response_code(201);
    }
}