<?php


namespace Repository;

use DatabaseConnection;

require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/Repository.php';
require_once __DIR__.'/CategoryRepository.php';
require_once __DIR__.'/ContributorRepository.php';
require_once __DIR__.'/../utils/utils.php';

function prepare_category_entries_data(int $entry_id, array $categories): array {
    return array_map(function(int $category) use($entry_id) {
        return [
            'entry_id' => $entry_id,
            'category_id' => $category,
        ];
    }, $categories);
}

function prepare_contributor_entries_data(int $entry_id, array $contributors): array {
    return array_map(function(array $contributor) use($entry_id) {
        return [
            'entry_id' => $entry_id,
            'contributor_id' => $contributor['id'],
            'type' => $contributor['type'],
        ];
    }, $contributors);
}

class EntryRepository extends Repository {
    private const table = 'entries';
    private const cat_reltable = 'entries_categories';
    private const contr_reltable = 'entries_contributors';

    public static function getEntry(
        DatabaseConnection $conn, array $selectors, array $columns = ['*']
    ): ?array {

        return self::selectFirstQuery($conn, self::table, $selectors, $columns);
    }

    public static function getEntryById(
        DatabaseConnection $conn, int $id, array $select = ['*']
    ): ?array {

        return self::getEntry($conn, ['id' => $id], $select);
    }

    public static function getEntryFull(
        DatabaseConnection $conn, array $selector
    ): ?array {

        $entry = self::getEntry($conn, $selector);

        if(!$entry) {
            return null;
        }

        $entry['categories'] = self::getEntrysCategories($conn, $entry['id']);
        $entry['contributors'] = self::getEntrysContributors($conn, $entry['id']);

        return $entry;
    }

    public static function getEntriesByCompany(
        DatabaseConnection $conn, int $company_id
    ): ?array {

        $entries = self::getEntries($conn, ['company_id' => $company_id]);

        foreach($entries as $k => $entry) {
            $entries[$k]['categories'] = self::getEntrysCategories($conn, $entry['id']);
            $entries[$k]['contributors'] = self::getEntrysContributors($conn, $entry['id']);
        }
        return $entries;
    }

    public static function getEntries(
        DatabaseConnection $conn, array $selectors, array $columns = ['*']
    ): ?array {

        return self::selectQuery($conn, self::table, $selectors, $columns);
    }

    /*
     * Categories.
    */
    public static function getEntriesByCategory(
        DatabaseConnection $conn, int $category, array $select = ['*']
    ): ?array {

        /* TODO */
    }

    public static function getEntrysCategories(
        DatabaseConnection $conn, $entry_id
    ): ?array {

        $categories_ids = self::selectQuery(
            $conn,
            self::cat_reltable,
            ['entry_id' => $entry_id],
            ['category_id']
        );
        return CategoryRepository::getCategoriesByMultipleIds(
            $conn,
            $categories_ids
        );
    }

    /*
     * Contributors.
    */
    public static function getEntriesByContributors(
        DatabaseConnection $conn, int $entry_id
    ): ?array {

        $contributors_ids = self::selectQuery(
            $conn,
            self::cat_reltable,
            ['entry_id' => $entry_id],
            ['contributor_id']
        );
        return ContributorRepository::getContributorsMultipleIds(
            $conn,
            $contributors_ids
        );
    }

    public static function getEntrysContributors(
        DatabaseConnection $conn, string $entry_id
    ): ?array {

        $contributors = self::selectQuery(
            $conn,
            self::contr_reltable,
            ['entry_id' => $entry_id],
            ['contributor_id', 'type']
        );

        $contributor_ids = [];
        foreach($contributors as $contributor) {
            array_push($contributor_ids, ['contributor_id' => $contributor['contributor_id']]);
        }

        $result = CategoryRepository::selectQueryByMultipleIds(
            $conn,
            'contributors',
            $contributor_ids,
            ['*']
        );

        if(is_array($result) || is_object($result)) {
            foreach($result as $k => $v) {
                $result[$k]['type'] = $contributors[$k]['type'];
            }
        }

        return $result;
    }

    public static function updateEntry(
        DatabaseConnection $conn, array $selectors, array $values
    ): bool {

        return self::updateQuery($conn, self::table, $selectors, $values);
    }

    public static function updateEntryFull(
        DatabaseConnection $conn, int $entry_id, array $values
    ): bool {

        [$entry, $categories, $contributors] = self::separateRelationalData($values);

        if(!self::updateEntryById($conn, $entry_id, $entry)) {
            return false;
        }

        self::deleteQuery($conn, self::cat_reltable, ['entry_id' => $entry_id]);
        self::deleteQuery($conn, self::contr_reltable, ['entry_id' => $entry_id]);

        $rel_data = prepare_category_entries_data($entry_id, $categories);
        if(!self::insertMultiple($conn, self::cat_reltable, $rel_data)) {
            return false;
        }
        $contributors_entries = prepare_contributor_entries_data($entry_id, $contributors);

        return self::insertMultiple($conn, self::contr_reltable, $contributors_entries);
    }

    public static function updateEntryById(
        DatabaseConnection $conn, int $id, array $values
    ): bool {

        return self::updateQuery($conn, self::table, ['id' => $id], $values);
    }

    public static function deleteEntry(
        DatabaseConnection $conn, array $selectors
    ): bool {

        return self::deleteQuery($conn, self::table, $selectors);
    }

    public static function deleteEntryById(
        DatabaseConnection $conn, int $id
    ) : bool {

        return self::deleteQuery($conn, self::table, ['id' => $id]);
    }

    public static function insertEntry(
        DatabaseConnection $conn, array $data
    ): bool {

        return self::insertQuery($conn, self::table, $data);
    }

    private static function separateRelationalData($data): array {
        $categories = $data['categories'];
        $contributors = $data['contributors'];

        $entry = array_filter($data, function($v, $k) {
            return $k != 'categories' && $k != 'contributors';
        }, ARRAY_FILTER_USE_BOTH);

        return [$entry, $categories, $contributors];
    }

    public static function insertEntryFull(
        DatabaseConnection $conn, array $data
    ): bool {

        [$entry, $categories, $contributors] = self::separateRelationalData($data);

        if(!self::insertEntry($conn, $entry)) {
            return false;
        }

        $entry_id = self::selectFirstQuery(
            $conn,
            self::table,
            ['name' => $entry['name']],
            ['id']
        )['id'];

        $categories_entries = prepare_category_entries_data($entry_id, $categories);
        if(!self::insertMultiple($conn, self::cat_reltable, $categories_entries)) {
            return false;
        }

        $contributors_entries = prepare_contributor_entries_data($entry_id, $contributors);

        if(!self::insertMultiple(
            $conn,
            self::contr_reltable,
            $contributors_entries
        )) {
            return false;
        }

        return true;
    }
}