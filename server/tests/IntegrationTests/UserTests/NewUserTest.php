<?php

namespace Tests\IntegrationTests\UserTests;

use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';

class NewUserTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function newUserTest(): void {
        $data = [
            'username' => 'dummy_user',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        $request = Requests::post($this->host.'/user.php', [], json_encode($data));

        self::assertEquals(
            201,
            $request->status_code,
            'Status code should be 201'
        );
        self::assertNotEmpty($request->body, 'Should return an auth token.');
    }

    /** @test */
    public function newUserEmptyNameTest(): void {
        $data = [
            'username' => 'dummy_user_no_name',
            'password' => 'asdasdasd',
            'name' => '',
        ];

        $request = Requests::post($this->host.'/user.php', [], json_encode($data));;

        self::assertEquals(
            201,
            $request->status_code,
            'Status code should be 201'
        );
        self::assertNotEmpty($request->body, 'Should return auth token.');
    }

    /** @test */
    public function newUserMissingDataTest(): void {
        $data = [
            'username' => 'temp_user',
            'password' => 'asdasdasd',
        ];

        $request = Requests::post($this->host.'/user.php', [], json_encode($data));

        self::assertEquals(
            422,
            $request->status_code,
            'Status code should be 422'
        );
        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function newUserInvalidDataTest(): void {
        $data = [
            'username' => '0_temp_user',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        $request = Requests::post($this->host.'/user.php', [], json_encode($data));

        self::assertEquals(
            422,
            $request->status_code,
            'Status code should be 422'
        );
        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function newUserConflictTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        $request = Requests::post($this->host.'/user.php', [], json_encode($data));

        self::assertEquals(
            409,
            $request->status_code,
            'Status code should be 409'
        );
        self::assertEmpty($request->body, 'Should return empty body.');
    }
}