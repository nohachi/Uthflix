<?php


namespace Repository;

use DatabaseConnection;

require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/Repository.php';
require_once __DIR__.'/../utils.php';

class UserRepository extends Repository {
    private const table = 'users';

    public static function getUser(
        DatabaseConnection $conn, array $selectors, array $columns = ['*']
    ): ?array {

        return self::selectFirstQuery($conn, self::table, $selectors, $columns);
    }

    public static function getUserById(
        DatabaseConnection $conn, int $id, array $select = ['*']
    ): ?array {

        return self::getUser($conn, ['id' => $id], $select);
    }

    public static function getUsers(
        DatabaseConnection $conn, array $selectors, array $columns = ['*']
    ): ?array {

        return self::selectQuery($conn, self::table, $selectors, $columns);
    }

    public static function getUsersByRole(
        DatabaseConnection $conn, int $role, array $select = ['*']
    ): ?array {

        return self::getUsers($conn, ['role' => $role], $select);
    }

    public static function getUserByUsername(
        DatabaseConnection $conn, string $username, array $select = ['*']
    ): ?array {

        return self::getUser($conn, ['username' => $username], $select);
    }

    public static function updateUser(
        DatabaseConnection $conn, array $selectors, array $values
    ): bool {

        return self::updateQuery($conn, self::table, $selectors, $values);
    }

    public static function updateUserById(
        DatabaseConnection $conn, int $id, array $values
    ): bool {

        return self::updateQuery($conn, self::table, ['id' => $id], $values);
    }

    public static function deleteUser(
        DatabaseConnection $conn, array $selectors

    ): bool {

        return self::deleteQuery($conn, self::table, $selectors);
    }

    public static function deleteUserById(
        DatabaseConnection $conn, int $id

    ): bool {
        return self::deleteQuery($conn, self::table, ['id' => $id]);
    }

    public static function insertUser(
        DatabaseConnection $conn, array $data
    ): bool {

        return self::insertQuery($conn, self::table, $data);
    }
}