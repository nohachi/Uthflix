<?php

namespace Tests\IntegrationTests\AdminTests;

use Requests;
use Tests\IntegrationTests\TestClass;

include_once __DIR__.'/../TestClass.php';
include_once __DIR__.'/../test_utils.php';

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
            'username' => 'temp_user99999222',
            'password' => 'asdasdasd',
            'name' => 'Temp Name',
            'role' => 0,
        ];

        $request = new_session($admin_data);

        $token = $request->body;

        setup_account($user_data);

        $request = Requests::get($this->host.'/admin/user.php?role=0',
            ['Authorization' => 'Bearer '.$token]
        );

        $body = json_decode($request->body);

        $user_get = null;
        foreach($body as $user) {
            if($user->username == $user_data['username']) {
                $user_get = $user;
                break;
            }
        }

        $request = Requests::patch(
            $this->host.'/admin/user.php?id='.$user_get->id,
            ['Authorization' => 'Bearer '.$token], json_encode([
                'adminPassword' => $admin_data['password'],
                'data' => [
                    'username' => $user_data['username'],
                    'password' => $user_data['password'].'52222',
                    'name' => $user_data['name'].' 2',
                    'role' => $user_data['role'],
                ]
            ])
        );

        $request2 = delete_user([
            'username' => $user_data['username'],
            'password' => $user_data['password'].'52222',
        ]);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        self::assertEmpty($request->body, 'Should return empty body.');

        /* It means the password has been updated because the user logged in and deleted themselves. */
        self::assertEquals(200, $request2['code'], 'Must be 200.');
    }

    /** @test */
    public function updateUserNoPasswordTest(): void {
        $admin_data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $user_data = [
            'username' => 'temp_user99999222',
            'password' => 'asdasdasd',
            'name' => 'Temp Name',
            'role' => 0,
        ];

        $request = new_session($admin_data);

        $token = $request->body;

        setup_account($user_data);

        $request = Requests::get($this->host.'/admin/user.php?role=0',
            ['Authorization' => 'Bearer '.$token]
        );

        $body = json_decode($request->body);

        $user_get = null;
        foreach($body as $user) {
            if($user->username == $user_data['username']) {
                $user_get = $user;
                break;
            }
        }

        $request = Requests::patch(
            $this->host.'/admin/user.php?id='.$user_get->id,
            ['Authorization' => 'Bearer '.$token], json_encode([
                'adminPassword' => $admin_data['password'],
                'data' => [
                    'username' => $user_data['username'],
                    'name' => $user_data['name'].' 2',
                    'role' => $user_data['role'],
                ]
            ])
        );

        $request2 = delete_user([
            'username' => $user_data['username'],
            'password' => $user_data['password'],
        ]);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        self::assertEmpty($request->body, 'Should return empty body.');

        /* It means the password hasn't been updated because the user logged in and deleted themselves. */
        self::assertEquals(200, $request2['code'], 'Must be 200.');
    }

    /** @test */
    public function getUserByIdInvalidTokenTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/user.php?id=19',
            ['Authorization' => 'Bearer '.$request->body.'asd']
        );

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );

        $body = json_decode($request->body);

        self::assertEmpty($body, 'Body should be empty.');
    }

    /** @test */
    public function getUserByIdNotFoundTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/user.php?id=9999999',
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404.'
        );

        $body = json_decode($request->body);

        self::assertEmpty($body, 'Body should be empty.');
    }

    /** @test */
    public function updateUserInvalidDataTest(): void {
        $admin_data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $user_data = [
            'username' => 'temp_user',
            'password' => 'asdasdasd',
            'name' => 'Temp Name',
            'role' => 0,
        ];

        $request = new_session($admin_data);

        $token = $request->body;

        setup_account($user_data);

        $request = Requests::get($this->host.'/admin/user.php?role=0',
            ['Authorization' => 'Bearer '.$token]
        );

        $body = json_decode($request->body);

        $user_get = null;
        foreach($body as $user) {
            if($user->username == $user_data['username']) {
                $user_get = $user;
                break;
            }
        }

        $request = Requests::patch(
            $this->host.'/admin/user.php?id='.$user_get->id,
            ['Authorization' => 'Bearer '.$token], json_encode([
                'adminPassword' => $admin_data['password'],
                'data' => [
                    'username' => $user_data['username'],
                    'name' => $user_data['name'].' 2',
                ]
            ])
        );

        delete_user($user_data);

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

        $user_data = [
            'username' => 'temp_user',
            'password' => 'asdasdasd',
            'name' => 'Temp Name',
            'role' => 0,
        ];

        $request = new_session($admin_data);

        $token = $request->body;

        setup_account($user_data);

        $request = Requests::get($this->host.'/admin/user.php?role=0',
            ['Authorization' => 'Bearer '.$token]
        );

        $body = json_decode($request->body);

        $user_get = null;
        foreach($body as $user) {
            if($user->username == $user_data['username']) {
                $user_get = $user;
                break;
            }
        }

        $request = Requests::patch(
            $this->host.'/admin/user.php?id='.$user_get->id,
            ['Authorization' => 'Bearer '.$token], 'asd{');

        delete_user($user_data);

        self::assertEquals(
            401,
            $request->status_code,
            'Status code should be 401.'
        );

        self::assertEmpty($request->body, 'Should return empty body.');
    }
}