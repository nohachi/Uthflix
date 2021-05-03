<?php
namespace Controllers;

use JwtHandler;
use Repository\UserRepository;

require_once __DIR__.'/../classes/JwtHandler.php';
require_once __DIR__.'/../repository/UserRepository.php';

class SessionController {
    public static function newSession($conn, $body) {
        $result = UserRepository::getUserByUsername($conn, $body['username'], ['id', 'username', 'password']);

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