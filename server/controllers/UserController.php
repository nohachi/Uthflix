<?php

namespace Controllers;

use DatabaseConnection;

require_once __DIR__.'/../classes/JwtHandler.php';

class UserController {
    public static function newUser(DatabaseConnection $conn, array $body): void {

        $result = $conn->selectFirstQuery(
            'SELECT id FROM users WHERE username = :username;',
            ['username' => $body['username']],
        );

        if($result) {
            http_response_code(409);
            return;
        }

        $result = $conn->insertQuery(
            'INSERT INTO users (username, password, name)'.
            'VALUES (:username, :password, :name);',
            [
                'username' => $body['username'],
                'password' => hasher($body['password']),
                'name' => $body['name'],
            ],
        );

        if(!$result) {
            http_response_code(500);
            return;
        }

        $result = $conn->selectFirstQuery(
            'SELECT id FROM users WHERE username = :username;',
            ['username' => $body['username']]
        );

        if(!$result) {
            http_response_code(500);
            return;
        }

        SessionController::newSession($conn, $body);

        http_response_code(201);
    }

    public static function getUser(DatabaseConnection $conn, string $username): void {
        $result = $conn->selectFirstQuery(
            'SELECT username, name, role FROM users WHERE username = :username;',
            ['username' => $username],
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

        $result = $conn->selectFirstQuery(
            'SELECT password FROM users WHERE id = :id;', ['id' => $id]);

        if(!$result || !password_verify($user['oldPassword'], $result['password'])) {
            http_response_code(401);
            return;
        }

        $result = $conn->updateQuery(
            'UPDATE users SET username = :username, password = :password, name = :name WHERE id = :id;',
            [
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

        $result = $conn->selectFirstQuery(
            'SELECT password FROM users WHERE id = :id', [
                'id' => $id,
            ]);

        if(!$result || !password_verify($password, $result['password'])) {
            http_response_code(401);
            return;
        }

        $result = $conn->updateQuery(
            'DELETE FROM users WHERE id = :id', [
            'id' => $id,
        ]);

        if(!$result) {
            http_response_code(500);
            return;
        }

        http_response_code(200);
    }

    public static function getSelf(DatabaseConnection $conn, int $id) {
        $result = $conn->selectFirstQuery('SELECT username, name, role FROM users WHERE id = :id;', [
            'id' => $id,
        ]);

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