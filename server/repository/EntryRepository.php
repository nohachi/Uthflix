<?php


namespace Repository;

use DatabaseConnection;

require_once __DIR__.'/Repository.php';
require_once __DIR__.'/../utils.php';
require_once __DIR__.'/CategoryRepository.php';
require_once __DIR__.'/ContributorRepository.php';

class EntryRepository extends Repository {
    private const table = 'entries';
    private const cat_reltable = 'categories_entries';
    private const contr_reltable = 'contributors_entries';

    public static function getEntry(DatabaseConnection $conn, array $selectors, array $columns = ['*']): ?array {
        return self::selectFirstQuery($conn, self::table, $selectors, $columns);
    }

    public static function getEntryById(DatabaseConnection $conn, int $id, array $select = ['*']): ?array {
        return self::getEntry($conn, ['id' => $id], $select);
    }

    public static function getEntries(DatabaseConnection $conn, array $selectors, array $columns = ['*']): ?array {
        return self::selectQuery($conn, self::table, $selectors, $columns);
    }

    /*
     * Categories.
    */
    public static function getEntriesByCategory(DatabaseConnection $conn, int $category, array $select = ['*']): ?array {
        return self::selectQuery($conn, self::cat_reltable, ['category' => $category], $select);
    }

    public static function getEntrysCategories(DatabaseConnection $conn, int $id) {
        $categories = self::selectQuery($conn, self::cat_reltable, ['entry_id' => $id], ['category_id']);
        return CategoryRepository::selectQueryMultipleIds($conn, 'categories', $categories, ['*']);
    }

    /*
     * Contributors.
    */
    public static function getEntriesByContributor(DatabaseConnection $conn, int $contributor, array $select = ['*']): ?array {
        return self::selectQuery($conn, self::contr_reltable, ['contributor' => $contributor], $select);
    }

    public static function getEntrysContributors(DatabaseConnection $conn, int $id) {
        $contributors = self::selectQuery($conn, self::contr_reltable, ['entry_id' => $id], ['contributor_id']);
        return ContributorRepository::selectQueryMultipleIds($conn, 'categories', $contributors, ['*']);
    }

    public static function updateEntry(DatabaseConnection $conn, array $selectors, array $values): bool {
        return self::updateQuery($conn, self::table, $selectors, $values);
    }

    public static function updateEntryById(DatabaseConnection $conn, $id, array $values): bool {
        return self::updateQuery($conn, self::table, ['id' => $id], $values);
    }

    public static function deleteEntry(DatabaseConnection $conn, array $selectors): bool {
        return self::deleteQuery($conn, self::table, $selectors);
    }

    public static function deleteEntryById(DatabaseConnection $conn, $id): bool {
        return self::deleteQuery($conn, self::table, ['id' => $id]);
    }

    public static function insertEntry(DatabaseConnection $conn, array $data): bool {
        return self::insertQuery($conn, self::table, $data);
    }

    public static function insertEntryFull(DatabaseConnection $conn, array $data): bool {
        $categories = $data['categories'];
        $contributors = $data['contributors'];

        $entry = array_filter($data, function($v, $k) {
            return $k != 'categories' && $k != 'contributors';
        });

        foreach($categories as $category) {
            /* TODO: Category Entry Repository. */
        }

        foreach($contributors as $contributor) {
            /* TODO: Contributor Entry Repository. */
        }

        return self::insertQuery($conn, self::table, $entry);
    }
}