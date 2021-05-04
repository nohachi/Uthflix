<?php


namespace UnitTests\RepositoryTests\UserRepositoryTests;

use Repository\CategoryRepository;
use Repository\Repository;
use Repository\UserRepository;
use UnitTests\RepositoryTests\RepositoryTestsClass;

require_once __DIR__ . '/RepositoryTestsClass.php';
require_once __DIR__ . '/../../../repository/CategoryRepository.php';

class CategoryRepositoryTests extends RepositoryTestsClass {
    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);
    }

    /** @test */
    public function categoryRepositoryInsertTests(): void {
        $data = ['category' => 'Drama2'];

        $result = CategoryRepository::insertCategory($this->conn, $data);

        CategoryRepository::deleteCategory($this->conn, ['category' => $data['category']]);

        self::assertEquals(true, $result, 'Must be successful.');
    }

    /** @test */
    public function categoryRepositoryDeleteTests(): void {
        $data = ['category' => 'Drama2'];

        CategoryRepository::insertCategory($this->conn, $data);

        $result = CategoryRepository::deleteCategory($this->conn, ['category' => $data['category']]);

        self::assertEquals(true, $result, 'Must be successful.');
    }

    /** @test */
    public function categoryRepositoryGetByMultipleIdsTests(): void {
        $data = [
            ['category' => 'Drama'],
            ['category' => 'Romance'],
            ['category' => 'Adventure'],
        ];

        $data_ids = [];

        foreach($data as $category) {
            CategoryRepository::insertCategory($this->conn, ['category' => $category['category']]);
            $result = CategoryRepository::getCategory($this->conn, ['category' => $category['category']], ['id']);
            array_push($data_ids, ['category_id' => $result['id']]);
        }

        $result = CategoryRepository::getCategoriesByMultipleIds($this->conn, $data_ids);

        $this->conn->updateQuery('DELETE FROM categories WHERE id > 100');

        self::assertIsArray($result, 'Must be successful.');
    }
}