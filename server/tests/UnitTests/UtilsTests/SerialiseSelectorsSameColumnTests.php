<?php

namespace Tests\UnitTests\UtilsTests;

use PHPUnit\Framework\TestCase;

require_once __DIR__.'/../../../utils/serialisers.php';
require_once __DIR__.'/../../../utils/utils.php';

class SerialiseSelectorsSameColumnTests extends TestCase {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function serialiseSelectorsSameColumnTest(): void {
        $array = [
            [
                'category_id' => 3,
            ],
            [
                'category_id' => 6,
            ],
        ];

        $result = serialise_selectors_same_column($array, 'id');
        self::assertEquals('id = 3 OR id = 6', $result, 'Must be serialised as id.');
    }
}