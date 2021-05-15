<?php

namespace Tests\IntegrationTests\UserTests;

use Config;
use GuzzleHttp\Exception\GuzzleException;
use Repository\NotificationsRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../../Config.php';
include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__ . '/../../../repository/NotificationsRepository.php';

class UpcomingNotificationsTests extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getUpcomingNotificationsTest(): void {
        $data = [
            'username' => '_zabra',
            'password' => 'asdasdasd',
        ];

        $body = [
            'user_id' => 6,
            'entry_id' => 7,
            'watch_date' => time() + Config::$upcomingNotificationsMaxTime - 60,
        ];

        NotificationsRepository::addNotification($this->conn, $body);

        $request = new_session($data);
        $request = Requests::get(
            $this->host.'/upcoming.php',
            ['Authorization' => 'Bearer '.$request->body]
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $body = json_decode($request->body, JSON_OBJECT_AS_ARRAY);
        self::assertCount(1, $body, 'Must return 1 result.');
        self::assertEquals('Nodame Cantabile', $body[0]['entry']['name'], 'Favourite must be Nodame Cantabile.');
    }

    /** @test */
    public function getUpcomingNotificationsMoreThanConfigTimeTest(): void {
        $data = [
            'username' => '_zabra',
            'password' => 'asdasdasd',
        ];

        $body = [
            'user_id' => 6,
            'entry_id' => 7,
            'watch_date' => time() + Config::$upcomingNotificationsMaxTime + 60,
        ];

        NotificationsRepository::addNotification($this->conn, $body);

        $request = new_session($data);
        $request = Requests::get(
            $this->host.'/upcoming.php',
            ['Authorization' => 'Bearer '.$request->body]
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $body = json_decode($request->body, JSON_OBJECT_AS_ARRAY);
        self::assertCount(0, $body, 'Must return 1 result.');
    }
}