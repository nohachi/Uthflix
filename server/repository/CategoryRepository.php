<?php


namespace Repository;

use DatabaseConnection;

require_once __DIR__.'/Repository.php';
require_once __DIR__.'/../utils/utils.php';

class CategoryRepository extends Repository {
    private const table = 'categories';

    public static function getCategory(
        DatabaseConnection $conn, array $selectors, array $columns = ['*']
    ): ?array {

        return self::selectFirstQuery($conn, self::table, $selectors, $columns);
    }

    public static function getCategoryById(
        DatabaseConnection $conn, int $id, array $select = ['*']
    ): ?array {

        return self::getEntry($conn, ['id' => $id], $select);
    }

    public static function getAllCategories(
        DatabaseConnection $conn
    ): array {

        return $conn->selectQuery('SELECT * FROM categories');
    }

    public static function getCategories(
        DatabaseConnection $conn, array $selectors, array $columns = ['*']
    ): ?array {

        return self::selectQuery($conn, self::table, $selectors, $columns);
    }

    public static function getCategoriesByMultipleIds(
        DatabaseConnection $conn, array $selectors, array $columns = ['*']
    ): ?array {

        return self::selectQueryByMultipleIds($conn, self::table, $selectors, $columns);
    }

    public static function updateCategory(
        DatabaseConnection $conn, array $selectors, array $values
    ): bool {

        return self::updateQuery($conn, self::table, $selectors, $values);
    }

    public static function updateCategoryById(
        DatabaseConnection $conn, $id, array $values
    ): bool {

        return self::updateQuery($conn, self::table, ['id' => $id], $values);
    }

    public static function deleteCategory(
        DatabaseConnection $conn, array $selectors
    ): bool {

        return self::deleteQuery($conn, self::table, $selectors);
    }

    public static function deleteCategoryById(
        DatabaseConnection $conn, int $id
    ): bool {

        return self::deleteQuery($conn, self::table, ['id' => $id]);
    }

    public static function insertCategory(
        DatabaseConnection $conn, array $data
    ): bool {

        return self::insertQuery($conn, self::table, $data);
    }
}