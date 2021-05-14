<?php


namespace Tests\UnitTests\RepositoryTests;

use Repository\NotificationsRepository;
use Tests\TestClass;

require_once __DIR__.'/../../TestClass.php';
require_once __DIR__ . '/../../../repository/NotificationsRepository.php';

class NotificationsRepositoryTests extends TestClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getNotificationsTest(): void {
        $result = NotificationsRepository::getNotificationsByUserId($this->conn, 3);
        self::assertCount(1, $result, 'One result must be returned.');
        self::assertEquals(1626097994, $result[0]['watch_date'], 'Watch date must be 1626097994');
    }

    /** @test */
    public function addNotificationTest(): void {
        $data = [
            'user_id' => 4,
            'entry_id' => 7,
            'watch_date' => 1626395994
        ];

        $result = NotificationsRepository::addNotification($this->conn, $data);
        self::assertTrue($result, 'Query must be successful.');
        $result = NotificationsRepository::getNotificationsByUserId($this->conn, $data['user_id']);
        self::assertCount(1, $result, 'Row must exist in the database.');
        self::assertEquals($data['watch_date'], $result[0]['watch_date'], 'Watch date must be '.$data['watch_date'].'.');
    }

    /** @test */
    public function updateNotificationTest(): void {
        $notification_id = 1;

        $data = [
            'user_id' => 4,
            'entry_id' => 7,
            'watch_date' => 1626395994
        ];

        $result = NotificationsRepository::updateNotification($this->conn, ['id' => $notification_id], $data);
        self::assertTrue($result, 'Query must be successful.');
        $result = NotificationsRepository::getNotificationsByUserId($this->conn, $data['user_id']);
        self::assertCount(1, $result, 'Row must exist in the database.');
        self::assertEquals($data['watch_date'], $result[0]['watch_date'], 'Watch date must be '.$data['watch_date'].'.');
    }

    /** @test */
    public function deleteNotificationTest(): void {
        $notification_id = 1;

        $result = NotificationsRepository::deleteNotification($this->conn, ['id' => $notification_id]);
        self::assertTrue($result, 'Query must be successful.');
        $result = NotificationsRepository::getNotificationById($this->conn, $notification_id);
        self::assertNull($result, 'Row must not exist in the database.');
    }
}