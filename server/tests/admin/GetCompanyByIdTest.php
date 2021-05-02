<?php

namespace Tests;

use GuzzleHttp\Client;
use Requests;
use TestClass;
use Webmozart\Assert\Assert;
use function PHPUnit\Framework\assertEquals;

include_once __DIR__.'/../TestClass.php';
include_once __DIR__.'/../test_utils.php';

class GetCompanyByIdTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getCompanyByIdTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/company.php?id=19',
            ['Authorization' => 'Bearer '.$request->body]
        );

        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200.'
        );

        $body = json_decode($request->body);

        self::assertArrayHasKey('id', (array)$body, 'Company object should have id prop.');
        self::assertArrayHasKey('username', (array)$body, 'Company object should have username prop.');
        self::assertArrayHasKey('name', (array)$body, 'Company object should have name prop.');
    }

    /** @test */
    public function getCompanyByIdInvalidTokenTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/company.php?id=19',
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
    public function getCompanyByIdSelectUserWithOtherRoleTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/company.php?id=18',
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
    public function getCompanyByIdNotFoundTest(): void {
        $data = [
            'username' => 'admin',
            'password' => 'asdasdasd',
        ];

        $request = new_session($data);

        $request = Requests::get(
            $this->host.'/admin/company.php?id=9999999',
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
}