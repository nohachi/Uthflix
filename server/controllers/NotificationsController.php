<?php

namespace Controllers;

use Config;
use DatabaseConnection;
use Repository\NotificationsRepository;
use Repository\EntryRepository;

require_once __DIR__.'/../Config.php';
require_once __DIR__.'/../repository/NotificationsRepository.php';
require_once __DIR__.'/../repository/EntryRepository.php';

class NotificationsController {
    public static function addNotification(
        DatabaseConnection $conn, int $user_id, array $body
    ): void {

        $body['user_id'] = $user_id;

        if(!NotificationsRepository::addNotification($conn, $body)) {
            http_response_code(500);
        }
    }

    public static function getNotifications(
        DatabaseConnection $conn, int $user_id
    ): void {

        $result = NotificationsRepository::getNotificationsByUserId(
            $conn, $user_id, ['id', 'entry_id', 'watch_date']
        );

        foreach($result as $k => $v) {
            $entry = EntryRepository::getEntryById($conn, $v['entry_id'], ['id', 'name']);
            unset($result[$k]['entry_id']);
            $result[$k]['entry'] = $entry;
        }

        echo json_encode($result);
    }

    public static function getById(
        DatabaseConnection $conn, int $id
    ): void {

        $result = NotificationsRepository::getNotifications(
            $conn,
            ['entry_id' => $id],
            ['id', 'entry_id', 'watch_date']
        );

        foreach($result as $k => $v) {
            $entry = EntryRepository::getEntryById($conn, $v['entry_id'], ['id', 'name']);
            unset($result[$k]['entry_id']);
            $result[$k]['entry'] = $entry;
        }

        echo json_encode($result);
    }

    public static function getUpcomingNotifications(
        DatabaseConnection $conn, int $user_id
    ) {

        /* Upcoming notifications are less than 15 minutes. */
        $result = $conn->selectQuery('
            SELECT id, entry_id, watch_date 
            FROM notifications 
            WHERE user_id = :user_id AND (watch_date - :current_time) <= :max_time;
        ', [
            'user_id' => $user_id,
            'current_time' => time(),
            'max_time' => Config::$upcomingNotificationsMaxTime
        ]);

        foreach($result as $k => $v) {
            $entry = EntryRepository::getEntryById($conn, $v['entry_id'], ['id', 'name']);
            unset($result[$k]['entry_id']);
            $result[$k]['entry'] = $entry;
        }

        echo json_encode($result);
    }

    public static function updateNotification(
        DatabaseConnection $conn, int $user_id, int $notification_id, array $body
    ): void {

        $result = NotificationsRepository::updateNotification($conn, [
                'id' => $notification_id,
                'user_id' => $user_id,
            ],
            $body
        );

        if(!$result) {
            http_response_code(404);
        }
    }

    public static function deleteNotification(
        DatabaseConnection $conn, int $user_id, int $notification_id
    ): void {

        if(!NotificationsRepository::deleteNotification($conn, [
            'id' => $notification_id,
            'user_id' => $user_id,
        ])) {

            http_response_code(404);
        }
    }
}