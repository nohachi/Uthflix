<?php
namespace Controllers;

use DatabaseConnection;
use JwtHandler;
use Repository\UserRepository;

require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/../classes/JwtHandler.php';
require_once __DIR__.'/../repository/UserRepository.php';

class SessionController {
    public static function newSession(DatabaseConnection $conn, array $body): void {
        $result = UserRepository::getUserByUsername(
            $conn, $body['username'], ['id', 'username', 'password', 'banned']
        );

        if(!$result || !password_verify($body['password'], $result['password'])) {
            http_response_code(401);
            return;
        }

        if($result['banned'] == 1) {
            http_response_code(403);
            return;
        }

        $jwt = new JwtHandler();
        $token = $jwt->jwtEncodeData(['id' => $result['id']]);

        header("Content-Type: text/plain; charset=UTF-8");

        echo $token;
        http_response_code(201);
    }
}