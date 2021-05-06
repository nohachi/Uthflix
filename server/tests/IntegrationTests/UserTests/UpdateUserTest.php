<?php

namespace Tests\IntegrationTests\UserTests;

use Repository\UserRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__.'/../../../utils.php';
include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__ . '/../../../repository/UserRepository.php';

class UpdateUserTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function updateUserTest(): void {
        $data = [
            'username' => 'lerche_2',
            'password' => 'asdasdasd',
        ];

        $newData = [
            'oldPassword' => $data['password'],
            'username' => 'new_username',
            'password' => 'asdasdasdasd',
            'name' => 'Anna',
        ];

        $request = new_session($data);

        $request = Requests::patch($this->host.'/user.php', [
            'Authorization' => 'Bearer '.$request->body,
        ], json_encode($newData));

        $result = UserRepository::getUser($this->conn, ['username' => $newData['username']]);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );
        self::assertEmpty($request->body, 'Should return empty body.');
        self::assertNotEmpty($result, 'User must exist in database.');
    }

    /** @test */
    public function updateUserUnauthorisedTokenTest(): void {
        $data = [
            'username' => 'lateen',
            'password' => 'asdasdasd',
        ];

        $newData = [
            'oldPassword' => 'asdasdasd',
            'username' => 'new_lateen',
            'password' => 'asdasdasdasd',
            'name' => 'Anna',
        ];

        $request = new_session($data);

        $request = Requests::patch($this->host.'/user.php', [
            'Authorization' => 'Bearer'.$request->body.'asdasdasd',
        ], json_encode($newData));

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
            'username' => 'healcodger',
            'password' => 'asdasdasd',
        ];

        $newData = [
            'oldPassword' => 'asdasdasdasdasd',
            'username' => 'temp_user_new',
            'password' => 'asdasdasdasd',
            'name' => 'Anna',
        ];

        $request = new_session($data);

        $request = Requests::patch($this->host.'/user.php', [
            'Authorization' => 'Bearer '.$request->body,
        ], json_encode($newData));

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
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $newData = [
            'oldPassword' => 'asdasdasd',
            'username' => 'kyotoanimation',
            'name' => 'Kyoto Animation',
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
        self::assertEmpty($request->body, 'Should return empty body.');
    }

    /** @test */
    public function updateUserBadRequestTest(): void {
        $data = [
            'username' => 'kyoto_animation',
            'password' => 'asdasdasd',
        ];

        $newData = '{"oldPassword":"asdasdasd","username":"kyotoanimation","password":"asdasdasdasd","name":"Anna"';

        $request = new_session($data);

        $request = Requests::patch($this->host.'/user.php', [
            'Authorization' => 'Bearer '.$request->body,
        ], $newData);

        self::assertEquals(
            400,
            $request->status_code,
            'Status code should be 400'
        );
        self::assertEmpty($request->body, 'Should return empty body.');
    }
}