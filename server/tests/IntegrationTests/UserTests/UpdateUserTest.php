<?php

namespace Tests\IntegrationTests\UserTests;

use Requests;
use Tests\IntegrationTests\TestClass;

include_once __DIR__.'/../../../utils.php';
include_once __DIR__.'/../TestClass.php';
include_once __DIR__.'/../test_utils.php';

class UpdateUserTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function updateUserTest(): void {
        $data = [
            'username' => 'temp_user_23',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        $newData = [
            'oldPassword' => 'asdasdasd',
            'username' => 'temp_user_new',
            'password' => 'asdasdasdasd',
            'name' => 'Anna Anna',
        ];

        setup_account($data);
        $request = new_session($data);

        $request = Requests::patch($this->host.'/user.php', [
            'Authorization' => 'Bearer '.$request->body,
        ], json_encode($newData));

        delete_user($newData);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function updateUserUnauthorisedTokenTest(): void {
        $data = [
            'username' => 'temp_user',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        $newData = [
            'oldPassword' => 'asdasdasd',
            'username' => 'temp_user_new',
            'password' => 'asdasdasdasd',
            'name' => 'Anna Anna',
        ];

        setup_account($data);
        $request = new_session($data);

        $request = Requests::patch($this->host.'/user.php', [
            'Authorization' => 'Bearer'.$request->body,
        ], json_encode($newData));

        delete_user($data);

        self::assertEquals(
            401,
            $request->status_code,
            'Status code should be 401'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function updateUserUnauthorisedPasswordTest(): void {
        $data = [
            'username' => 'temp_user',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        $newData = [
            'oldPassword' => 'asdasdasd',
            'username' => 'temp_user_new',
            'password' => 'asdasdasdasd',
            'name' => 'Anna Anna',
        ];

        setup_account($data);
        $request = new_session($data);

        $request = Requests::patch($this->host.'/user.php', [
            'Authorization' => 'Bearer '.$request->body,
        ], json_encode([
            'oldPassword' => $newData['oldPassword'].'asd',
            'username' => $newData['username'],
            'password' => $newData['password'],
            'name' => $newData['name'],
        ]));

        delete_user($data);

        self::assertEquals(
            401,
            $request->status_code,
            'Status code should be 401'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function updateUserMissingDataTest(): void {
        $data = [
            'username' => 'temp_user_test',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        $newData = [
            'oldPassword' => 'asdasdasd',
            'username' => 'temp_user_new',
            'name' => 'Anna Anna',
        ];

        setup_account($data);
        $request = new_session($data);

        $request = Requests::patch($this->host.'/user.php', [
            'Authorization' => 'Bearer '.$request->body,
        ], json_encode($newData));

        self::assertEquals(
            422,
            $request->status_code,
            'Status code should be 422'
        );

        delete_user($data);

        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function updateUserBadRequestTest(): void {
        $data = [
            'username' => 'temp_user',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        $newData = '{"oldPassword":"asdasdasd","username":"temp_user_new","password":"asdasdasdasd","name":"Anna Anna"';

        setup_account($data);
        $request = new_session($data);

        $request = Requests::patch($this->host.'/user.php', [
            'Authorization' => 'Bearer '.$request->body,
        ], $newData);

        delete_user($data);

        self::assertEquals(
            400,
            $request->status_code,
            'Status code should be 400'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
    }
}