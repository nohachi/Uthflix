<?php


namespace Tests\UnitTests\RepositoryTests;

use Repository\CategoryRepository;
use Tests\TestClass;

require_once __DIR__.'/../../TestClass.php';
require_once __DIR__.'/../../../repository/CategoryRepository.php';

class CategoryRepositoryTests extends TestClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function categoryRepositoryInsertTests(): void {
        $data = ['name' => 'School'];
        $result = CategoryRepository::insertCategory($this->conn, $data);
        $result2 = CategoryRepository::getCategory($this->conn, $data);
        self::assertEquals(true, $result, 'Must be successful.');
        self::assertNotNull($result2, 'Category must exist in database.');
    }

    /** @test */
    public function categoryRepositoryDeleteTests(): void {
        $data = ['name' => 'Yuri'];
        CategoryRepository::insertCategory($this->conn, $data);
        $result = CategoryRepository::deleteCategory($this->conn, ['name' => $data['name']]);
        $result2 = CategoryRepository::getCategory($this->conn, $data);
        self::assertEquals(true, $result, 'Must be successful.');
        self::assertNull($result2, 'Category must not exist in database.');
    }

//    /** @test */
//    public function categoryRepositoryGetByMultipleIdsTests(): void {
//        $data = [
//            ['name' => 'Drama'],
//            ['name' => 'Romance'],
//            ['name' => 'Adventure'],
//        ];
//
//        $data_ids = [];
//
//        foreach($data as $category) {
//            CategoryRepository::insertCategory($this->conn, ['name' => $category['name']]);
//            $result = CategoryRepository::getCategory($this->conn, ['name' => $category['name']], ['id']);
//            array_push($data_ids, ['category_id' => $result['id']]);
//        }
//
//        $result = CategoryRepository::getCategoriesByMultipleIds($this->conn, $data_ids);
//
//        $this->conn->updateQuery('DELETE FROM categories WHERE id > 100');
//
//        self::assertIsArray($result, 'Must be successful.');
//    }
}