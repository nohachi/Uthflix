<?php

namespace Tests\IntegrationTests\UserTests;

use GuzzleHttp\Exception\GuzzleException;
use Repository\FavouritesRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__ . '/../../../repository/FavouritesRepository.php';

class GetEntryTests extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function getEntryTest(): void {
        $request = Requests::get($this->host.'/entry.php?id=3');
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );
        $body = json_decode($request->body, JSON_OBJECT_AS_ARRAY);
        self::assertEquals('Steins;Gate', $body['name'], 'Must return Steins;Gate.');
    }

    /** @test */
    public function getEntryNotFoundTest(): void {
        $request = Requests::get($this->host.'/entry.php?id=0');
        self::assertEquals(
            404,
            $request->status_code,
            'Status code should be 404'
        );
        self::assertEmpty($request->body, 'Must return empty body.');
    }

    /** @test */
    public function getMoviesTest(): void {
        $request = Requests::get($this->host.'/entry.php?type=0');
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );
        $body = json_decode($request->body, JSON_OBJECT_AS_ARRAY);
        self::assertCount(1, $body, 'Must return one movie.');
        self::assertEquals('Given Movie', $body[0]['name'], 'Entry must be Given Movie.');
    }

    /** @test */
    public function getSeriesTest(): void {
        $request = Requests::get($this->host.'/entry.php?type=1');
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );
        $body = json_decode($request->body, JSON_OBJECT_AS_ARRAY);
        self::assertCount(7, $body, 'Must return seven series.');
        self::assertEquals('Mr. Robot', $body[0]['name'], 'Entry must be Mr. Robot.');
        self::assertEquals('Nodame Cantabile', $body[6]['name'], 'Entry must be Nodame Cantabile.');
    }
}