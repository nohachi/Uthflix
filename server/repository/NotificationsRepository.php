<?php


namespace Repository;

use DatabaseConnection;

require_once __DIR__.'/Repository.php';
require_once __DIR__.'/../utils/utils.php';

class NotificationsRepository extends Repository {
    private const table = 'notifications';

    public static function getNotifications(
        DatabaseConnection $conn, array $selectors, array $columns = ['*']
    ): array {

        return self::selectQuery($conn, self::table, $selectors, $columns);
    }

    public static function getNotificationById(
        DatabaseConnection $conn, int $id, array $select = ['*']
    ): ?array {

        return self::getNotifications($conn, ['id' => $id], $select)[0] ?? null;
    }

    public static function getNotificationsByUserId(
        DatabaseConnection $conn, int $user_id, array $select = ['*']
    ): array {

        return self::getNotifications($conn, ['user_id' => $user_id], $select);
    }

    public static function addNotification(
        DatabaseConnection $conn, array $data
    ): bool {

        return self::insertQuery($conn, self::table, $data);
    }

    public static function updateNotification(
        DatabaseConnection $conn, array $selectors, array $data
    ): bool {

        return self::updateQuery($conn, self::table, $selectors, $data);
    }

    public static function deleteNotification(
        DatabaseConnection $conn, array $selectors
    ): bool {

        return self::deleteQuery($conn, self::table, $selectors);
    }
}