<?php

namespace Controllers;

use DatabaseConnection;
use Repository\UserRepository;

require_once __DIR__ . '/../repository/UserRepository.php';

class AdminUserController {
    public static function getUsersByRole(DatabaseConnection $conn, int $role): void {
        $result = UserRepository::getUsersByRole(
            $conn, $role, ['id', 'username', 'name', 'banned']
        );

        echo json_encode($result);
    }

    public static function getUserById(DatabaseConnection $conn, int $id): void {
        $result = UserRepository::getUserById(
            $conn, $id, ['id', 'username', 'name', 'role', 'banned']
        );

        if(!$result) {
            http_response_code(404);
            return;
        }

        echo json_encode($result);
    }

    public static function updateUser(
        DatabaseConnection $conn, int $admin_id, int $user_id, array $body
    ): void {
        $user = $body['data'];
        $admin_password = $body['adminPassword'];

        $result = UserRepository::getUserById($conn, $admin_id, ['password']);

        if(!$result || !password_verify($admin_password, $result['password'])) {
            http_response_code(404);
            return;
        }

        $data = [
            'username' => $user['username'],
            'name' => $user['name'],
            'role' => $user['role'],
            'banned' => $user['banned'],
        ];

        if(array_key_exists('password', $user)) {
            $data['password'] = hasher($user['password']);
        }

        $result = UserRepository::updateUserById($conn, $user_id, $data);

        if(!$result) {
            http_response_code(404);
            return;
        }

        http_response_code(200);
    }

    public static function deleteUser(
        DatabaseConnection $conn, int $admin_id, int $user_id, array $body
    ): void {

        $admin_password = $body['adminPassword'];

        $result = UserRepository::getUserById($conn, $admin_id, ['password']);

        if(!$result || !password_verify($admin_password, $result['password'])) {
            http_response_code(404);
            return;
        }

        $result = UserRepository::deleteUserById($conn, $user_id);

        if(!$result) {
            http_response_code(404);
            return;
        }

        http_response_code(200);
    }
}