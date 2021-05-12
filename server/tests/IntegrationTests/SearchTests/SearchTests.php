<?php

namespace Tests\IntegrationTests\UserTests;

use GuzzleHttp\Exception\GuzzleException;
use Repository\FavouritesRepository;
use Requests;
use Tests\TestClass;

include_once __DIR__ . '/../../TestClass.php';
include_once __DIR__.'/../test_utils.php';
include_once __DIR__ . '/../../../repository/FavouritesRepository.php';

class SearchTests extends TestClass {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function searchQueryTest(): void {
        $request = Requests::get(
            $this->host.'/search.php?q=experiments lain'
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );
        $body = json_decode($request->body, JSON_OBJECT_AS_ARRAY);
        self::assertCount(1, $body, 'Must return one result.');
        self::assertEquals('Serial Experiments Lain', $body[0]['name'], 'Result must be Serial Experiments Lain.');
    }

    /** @test */
    public function searchQueryMiscParamsTest(): void {
        $request = Requests::get(
            $this->host.'/search.php?cat[]=1&cat[]=2&cat[]=5&con[]=1&con[]=2&con[]=3&con[]=4&con[]=5&start=1950&end=2021'
        );
        self::assertEquals(
            200,
            $request->status_code,
            'Status code should be 200'
        );
        $body = json_decode($request->body, JSON_OBJECT_AS_ARRAY);
        self::assertNotEmpty($body, 'Must return results.');
        self::assertIsArray($body, 'Body must be array.');
    }
}