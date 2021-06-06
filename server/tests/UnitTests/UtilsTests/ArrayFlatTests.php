<?php

namespace Tests\UnitTests\UtilsTests;

use PHPUnit\Framework\TestCase;

require_once __DIR__.'/../../../utils/utils.php';

class ArrayFlatTests extends TestCase {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function arrayFlatTest(): void {
        $array = [
            'episodes' => 37,
            'seasons' => 3,
            'ins' => [
                'name' => 'Marika'
            ]
        ];

        $result = array_flat($array);

        self::assertArrayHasKey('name', $result, 'Must have name key.');
        self::assertArrayNotHasKey('ins', $result, 'Must have ins key.');
    }
}