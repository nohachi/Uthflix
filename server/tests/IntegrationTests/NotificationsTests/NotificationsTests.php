<?php

namespace Tests\IntegrationTests\UserTests;

use GuzzleHttp\Exception\GuzzleException;
use Repository\NotificationsRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__ . '/../../../repository/NotificationsRepository.php';

class NotificationsTests extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getNotificationsTest(): void {
        $data = [
            'username' => 'factory_jazzy',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);
        $request = Requests::get(
            $this->host.'/notifications.php',
            ['Authorization' => 'Bearer '.$request->body]
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $body = json_decode($request->body, JSON_OBJECT_AS_ARRAY);
        self::assertCount(1, $body, 'Must return 1 result.');
        self::assertEquals('K-On!', $body[0]['entry']['name'], 'Favourite must be K-On!.');
    }

    /** @test */
    public function addNotificationTest(): void {
        $data = [
            'username' => 'factory_jazzy',
            'password' => 'asdasdasd',
        ];

        $body = [
            'entry_id' => 7,
            'watch_date' => 1626056944,
        ];

        $request = new_session($data);
        $request = Requests::post(
            $this->host.'/notifications.php',
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($body)
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $result = NotificationsRepository::getNotifications(
            $this->conn, ['watch_date' => $body['watch_date']]
        );
        self::assertCount(1, $result, 'Must return 1 result.');
        self::assertEquals($body['watch_date'], $result[0]['watch_date'], 'Entry must exist in the database.');
    }

    /** @test */
    public function updateNotificationTest(): void {
        $data = [
            'username' => 'factory_jazzy',
            'password' => 'asdasdasd',
        ];

        $notification_id = 2;

        $body = [
            'watch_date' => 1622446944,
        ];

        $request = new_session($data);
        $request = Requests::patch(
            $this->host.'/notifications.php?id='.$notification_id,
            ['Authorization' => 'Bearer '.$request->body],
            json_encode($body)
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $result = NotificationsRepository::getNotificationById(
            $this->conn, $notification_id
        );
        self::assertEquals($body['watch_date'], $result['watch_date'], 'Entry must\'ve been updated.');
    }

    /** @test */
    public function deleteNotificationTest(): void {
        $data = [
            'username' => 'factory_jazzy',
            'password' => 'asdasdasd',
        ];

        $notification_id = 2;

        $request = new_session($data);
        $request = Requests::delete(
            $this->host.'/notifications.php?id='.$notification_id,
            ['Authorization' => 'Bearer '.$request->body]
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $result = NotificationsRepository::getNotificationById(
            $this->conn, $notification_id
        );
        self::assertNull($result, 'Row must not exist in the database.');
    }
}