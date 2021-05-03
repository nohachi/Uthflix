<?php

namespace Tests\IntegrationTests\UserTests;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Tests\IntegrationTests\TestClass;

include_once __DIR__.'/../TestClass.php';
include_once __DIR__.'/../test_utils.php';

class DeleteUserTest extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function deleteUserTest(): void {
        $data = [
            'username' => 'temp_user_9912',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        setup_account($data);

        $request = delete_user($data);

        self::assertEquals(
            200,
            $request->getStatusCode(),
            'Status code should be 200'
        );

        self::assertEquals('', $request->getBody(), 'Should return empty body.');
    }

    /** @test */
    public function deleteUserUnauthorisedTokenTest(): void {
        $data = [
            'username' => 'temp_user_000_000_000',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        setup_account($data);

        $request = new_session($data, $this->host);

        $client = new Client(['base_url' => $this->host]);
        try {
            $request = $client->request('DELETE', $this->host.'/user.php', [
                'headers' => ['Authorization' => 'Bearer'.$request->body],
                'body' => json_encode($data),
            ]);

            $statusCode = $request->getStatusCode();

        } catch (GuzzleException $e) {
            $statusCode = $e->getCode();
        }

        delete_user($data);

        self::assertEquals(
            401,
            $statusCode,
            'Status code should be 401'
        );
    }

    /** @test */
    public function deleteUserInvalidPasswordTest(): void {
        $data = [
            'username' => 'temp_user_000_000',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        setup_account($data);

        $request = new_session($data, $this->host);

        $client = new Client(['base_url' => $this->host]);
        try {
            $request = $client->request('DELETE', $this->host.'/user.php', [
                'headers' => ['Authorization' => 'Bearer'.$request->body],
                'body' => json_encode([
                    'username' => $data['username'],
                    'password' => $data['password'].'asd',
                ]),
            ]);

            $statusCode = $request->getStatusCode();

        } catch (GuzzleException $e) {
            $statusCode = $e->getCode();
        }

        delete_user($data);

        self::assertEquals(
            401,
            $statusCode,
            'Status code should be 401'
        );
    }

    /** @test */
    public function deleteUserNotFoundTest(): void {
        $data = [
            'username' => 'temp_user_000',
            'password' => 'asdasdasd',
            'name' => 'Anna',
        ];

        setup_account($data);

        $request = new_session($data, $this->host);

        delete_user($data);

        $client = new Client(['base_url' => $this->host]);
        try {
            $request = $client->request('DELETE', $this->host.'/user.php', [
                'headers' => ['Authorization' => 'Bearer'.$request->body],
                'body' => json_encode([
                    'username' => $data['username'],
                    'password' => $data['password'].'asd',
                ]),
            ]);

            $statusCode = $request->getStatusCode();

        } catch (GuzzleException $e) {
            $statusCode = $e->getCode();
        }

        delete_user($data);

        self::assertEquals(
            401,
            $statusCode,
            'Status code should be 401'
        );
    }
}