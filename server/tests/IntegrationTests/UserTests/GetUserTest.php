<?php

namespace Tests\IntegrationTests\UserTests;

use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__ . '/../../../repository/UserRepository.php';

class GetUserTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getUserTest(): void {
        $username = 'coffeehouse';

        $request = Requests::get($this->host.'/user.php?username='.$username);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $body = (array)json_decode($request->body);

        self::assertEquals($username, $body['username'], 'Should be '.$username.'.');
        self::assertArrayHasKey('role', $body, 'Role must exist.');

        self::assertArrayNotHasKey('id', $body, 'ID must exist.');
        self::assertArrayNotHasKey('password', $body, 'Password must not exist.');
        self::assertArrayNotHasKey('name', $body, 'Name not must exist.');
        self::assertArrayNotHasKey('0', $body, '0 index must not exist.');
        self::assertArrayNotHasKey('1', $body, '1 index must not exist.');
        self::assertArrayNotHasKey('2', $body, '2 index must not exist.');
        self::assertArrayNotHasKey('3', $body, '3 index must not exist.');
    }

    /** @test */
    public function getUserAsCompanyTest(): void {
        $username = 'kyoto_animation';

        $request = Requests::get($this->host.'/user.php?username='.$username);

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );

        $body = (array)json_decode($request->body);

        self::assertEquals('Kyoto Animation', $body['username'], 'Username must be Kyoto Animation.');
        self::assertEquals('1', $body['role'], 'Role must be company.');
    }

    /** @test */
    public function getUserNotFoundTest(): void {
        $username = 'this_username_does_not_exist';

        $request = Requests::get($this->host.'/user.php?username='.$username);

        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404'
        );
        self::assertEmpty($request->body, 'Should return empty body.');
    }
}