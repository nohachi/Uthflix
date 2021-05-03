<?php

namespace Controllers\AdminController;

use DatabaseConnection;

class AdminUserController {
    public static function getUsersByRole(DatabaseConnection $conn, int $role) {
        $result = $conn
            ->selectQuery('SELECT id, username, name FROM users WHERE role = :role', [
                'role' => $role,
            ]);

        echo json_encode($result);
    }

    public static function getUserById(DatabaseConnection $conn, int $id) {
        $result = $conn->selectFirstQuery('SELECT id, username, name FROM users WHERE id = :id;', [
            'id' => $id
        ]);

        if(!$result) {
            http_response_code(404);
            return;
        }

        echo json_encode($result);
    }

    public static function updateUser(DatabaseConnection $conn, int $admin_id, int $user_id, array $body) {
        $user = $body['data'];
        $admin_password = $body['adminPassword'];

        $result = $conn->selectFirstQuery(
            'SELECT password FROM users WHERE id = :id;', ['id' => $admin_id]);

        if(!$result || !password_verify($admin_password, $result['password'])) {
            http_response_code(404);
            return;
        }

        $result = $conn->updateQuery(
            'UPDATE users SET username = :username, password = :password, name = :name WHERE id = :id;', [
                'username' => $user['username'],
                'password' => hasher($user['password']),
                'name' => $user['name'],
                'id' => $user_id,
            ]);

        if(!$result) {
            http_response_code(404);
            return;
        }

        http_response_code(200);
    }
}