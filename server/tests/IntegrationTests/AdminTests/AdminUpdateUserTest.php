<?php

namespace Tests\IntegrationTests\AdminTests;

use Repository\UserRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__ . '/../../../repository/UserRepository.php';

class AdminUpdateUserTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function updateUserTest(): void {
        $admin_data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $user_data = [
            'username' => 'dummy',
            'password' => 'asdasdasd',
            'name' => 'Temp Name',
            'role' => 0,
        ];

        $request = new_session($admin_data);

        $result = UserRepository::getUser($this->conn, ['username' => 'coffeehouse'], ['id']);

        $request = Requests::patch(
            $this->host.'/admin/user.php?id='.$result['id'],
            ['Authorization' => 'Bearer '.$request->body], json_encode([
                'adminPassword' => $admin_data['password'],
                'data' => $user_data,
            ])
        );

        $result = UserRepository::getUserById($this->conn, $result['id'], ['username']);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
        self::assertEquals($user_data['username'], $result['username'], 'Username must be '.$user_data['username'].'.');
    }

    /** @test */
    public function updateUserNoPasswordTest(): void {
        $admin_data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $user_data = [
            'username' => 'dummy_new_username',
            'name' => 'Dummy Name',
            'role' => 0,
        ];

        $request = new_session($admin_data);

        $result = UserRepository::getUser($this->conn, ['username' => 'healcodger'], ['id']);

        $request = Requests::patch(
            $this->host.'/admin/user.php?id='.$result['id'],
            ['Authorization' => 'Bearer '.$request->body], json_encode([
                'adminPassword' => $admin_data['password'],
                'data' => $user_data,
            ])
        );

        $result = UserRepository::getUserById($this->conn, $result['id'], ['username']);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
        self::assertEquals($user_data['username'], $result['username'], 'Username must be '.$user_data['username'].'.');
    }

    /** @test */
    public function getUserByIdInvalidTokenTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/user.php?id=4',
            ['Authorization' => 'Bearer '.$request->body.'asd']
        );

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );
        self::assertEmpty($request->body, 'Body should be empty.');
    }

    /** @test */
    public function getUserByIdNotFoundTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/user.php?id=0',
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );
        self::assertEmpty($request->body, 'Body should be empty.');
    }

    /** @test */
    public function updateUserInvalidDataTest(): void {
        $admin_data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $user_data = [
            'username' => 'temp_user',
            'name' => 'Temp Name',
        ];

        $request = new_session($admin_data);

        $result = UserRepository::getUser($this->conn, ['username' => '_zabra'], ['id']);

        $token = $request->body;

        $request = Requests::patch(
            $this->host.'/admin/user.php?id='.$result['id'],
            ['Authorization' => 'Bearer '.$token], json_encode([
                'adminPassword' => $admin_data['password'],
                'data' => $user_data,
            ])
        );

        self::assertEquals(
            422,
            $request->status_code,
            'Status code should be 422.'
        );
        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function updateUserBadRequestTest(): void {
        $admin_data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $result = UserRepository::getUser($this->conn, ['username' => 'factory_jazzy_2'], ['id']);

        $request = new_session($admin_data);

        $request = Requests::patch(
            $this->host.'/admin/user.php?id='.$result['id'],
            ['Authorization' => 'Bearer '.$request->body], 'asd{');

        self::assertEquals(
            401,
            $request->status_code,
            'Status code should be 401.'
        );
        self::assertEmpty($request->body, 'Should return empty body.');
    }
}