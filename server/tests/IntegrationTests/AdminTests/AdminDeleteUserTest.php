<?php

namespace Tests\IntegrationTests\AdminTests;

use Requests;
use Tests\IntegrationTests\TestClass;

include_once __DIR__.'/../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__.'/../../../utils.php';

class AdminDeleteUserTestUserTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function deleteUserTest(): void {
        $admin_data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $user_data = [
            'username' => 'temp_as36222',
            'password' => 'asdasdasd',
            'name' => 'Temp Name',
        ];

        setup_account($user_data);

        $request = new_session($admin_data);

        $token = $request->body;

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

        $request = admin_delete_user($admin_data, $user_get->id);

        self::assertEquals(
            200,
            $request['code'],
            'Status code should be 200.'
        );

        self::assertEmpty($request['body'], 'Should return empty body.');
    }

    /** @test */
    public function deleteUserNotFoundTest(): void {
        $admin_data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = admin_delete_user($admin_data, 99999999999999);

        self::assertEquals(
            404,
            $request['code'],
            'Status code should be 404.'
        );

        self::assertEmpty($request['body'], 'Should return empty body.');
    }
}