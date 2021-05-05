<?php

namespace Controllers;

use DatabaseConnection;
use Repository\UserRepository;

require_once __DIR__.'/SessionController.php';
require_once __DIR__.'/../classes/JwtHandler.php';

class UserController {
    public static function newUser(DatabaseConnection $conn, array $body): void {
        $result = UserRepository::insertUser($conn,  [
            'username' => $body['username'],
            'password' => hasher($body['password']),
            'name' => $body['name'],
        ]);

        if(!$result) {
            http_response_code(409);
            return;
        }

        $result = UserRepository::getUserByUsername($conn, $body['username'], ['id']);

        if(!$result) {
            http_response_code(500);
            return;
        }

        SessionController::newSession($conn, $body);
    }

    public static function getUser(DatabaseConnection $conn, string $username): void {

        $result = UserRepository::getUserByUsername(
            $conn, $username, ['username', 'name', 'role']
        );

        if(!$result) {
            http_response_code(404);
            return;
        }

        if($result['role'] == 1) {
            $result['username'] = $result['name'];
        }

        echo json_encode([
            'username' => $result['username'],
            'role' => $result['role'],
        ]);
    }

    public static function updateUser(DatabaseConnection $conn, int $id, array $user): void {
        $result = UserRepository::getUserById($conn, $id, ['password']);

        if(!$result || !password_verify($user['oldPassword'], $result['password'])) {
            http_response_code(401);
            return;
        }

        $result = UserRepository::updateUserById($conn, $id, [
            'username' => $user['username'],
            'password' => hasher($user['password']),
            'name' => $user['name'],
            'id' => $id,
        ]);

        if(!$result) {
            http_response_code(404);
            return;
        }

        http_response_code(200);
    }

    public static function deleteUser(DatabaseConnection $conn, int $id, string $password) {
        $result = UserRepository::getUserById($conn, $id, ['password']);

        if(!$result || !password_verify($password, $result['password'])) {
            http_response_code(401);
            return;
        }

        $result = UserRepository::deleteUserById($conn, $id);

        if(!$result) {
            http_response_code(500);
            return;
        }

        http_response_code(200);
    }

    public static function getSelf(DatabaseConnection $conn, int $id) {
        $result = UserRepository::getUserById($conn, $id, ['username', 'name', 'role']);

        if(!$result) {
            /*
             * Not 404 because the client must not know that the auth token was
             * valid. Although this case is already handled in the authenticator,
             * the user may get deleted after the authentication process and
             * right before the above query.
             */
            http_response_code(401);
        }

        echo json_encode($result);
    }
}