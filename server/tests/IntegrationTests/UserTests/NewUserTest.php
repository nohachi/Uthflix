<?php

namespace Tests\IntegrationTests\UserTests;

use Requests;
use Tests\IntegrationTests\TestClass;

include_once __DIR__.'/../TestClass.php';
include_once __DIR__.'/../test_utils.php';

class NewUserTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function newUserTest(): void {
        $data = [
            'username' => 'temp_user_9999',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        delete_user($data);

        $request = Requests::post($this->host.'/user.php', [], json_encode($data));

        self::assertEquals(
            201,
            $request->status_code,
            'Status code should be 201'
        );

        self::assertNotEmpty($request->body, 'Should return auth token.');

        delete_user($data);
    }

    /** @test */
    public function newUserEmptyNameTest(): void {
        $data = [
            'username' => 'temp_user_22222',
            'password' => 'asdasdasd',
            'name' => '',
        ];

        delete_user($data);

        $request = Requests::post($this->host.'/user.php', [], json_encode($data));;

        delete_user($data);

        self::assertEquals(
            201,
            $request->status_code,
            'Status code should be 201'
        );

        self::assertNotEmpty($request->body, 'Should return auth token.');

        delete_user($data);
    }

    /** @test */
    public function newUserMissingDataTest(): void {
        $request = Requests::post($this->host.'/user.php', [], json_encode([
            'username' => 'temp_user_252525',
            'password' => 'asdasdasd',
        ]));

        self::assertEquals(
            422,
            $request->status_code,
            'Status code should be 422'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function newUserInvalidDataTest(): void {
        $request = Requests::post($this->host.'/user.php', [], json_encode([
            'username' => '0temp_user',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ]));

        self::assertEquals(
            422,
            $request->status_code,
            'Status code should be 422'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function newUserConflictTest(): void {
        $request = Requests::post($this->host.'/user.php', [], json_encode([
            'username' => 'admin',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ]));

        self::assertEquals(
            409,
            $request->status_code,
            'Status code should be 409'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
    }
}