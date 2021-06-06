<?php


namespace Repository;

use DatabaseConnection;

require_once __DIR__.'/Repository.php';
require_once __DIR__.'/../utils/utils.php';

class ContributorRepository extends Repository {
    private const table = 'contributors';

    public static function getContributor(
        DatabaseConnection $conn, array $selectors, array $columns = ['*']
    ): ?array {

        return self::selectFirstQuery($conn, self::table, $selectors, $columns);
    }

    public static function getContributorById(
        DatabaseConnection $conn, int $id, array $select = ['*']
    ): ?array {

        return self::getContributor($conn, ['id' => $id], $select);
    }

    public static function getAllContributors(
        DatabaseConnection $conn
    ): array {

        return $conn->selectQuery('SELECT * FROM contributors');
    }

    public static function getContributors(
        DatabaseConnection $conn, array $selectors, array $columns = ['*']
    ): ?array {

        return self::selectQuery($conn, self::table, $selectors, $columns);
    }

    public static function getContributorsMultipleIds(
        DatabaseConnection $conn, array $selectors, array $columns = ['*']
    ): ?array {

        return self::selectQueryByMultipleIds($conn, self::table, $selectors, $columns);
    }

    public static function updateContributor(
        DatabaseConnection $conn, array $selectors, array $values
    ): bool {

        return self::updateQuery($conn, self::table, $selectors, $values);
    }

    public static function updateContributorById(
        DatabaseConnection $conn, int $id, array $values
    ): bool {

        return self::updateQuery($conn, self::table, ['id' => $id], $values);
    }

    public static function deleteContributor(
        DatabaseConnection $conn, array $selectors
    ): bool {

        return self::deleteQuery($conn, self::table, $selectors);
    }

    public static function deleteContributorById(
        DatabaseConnection $conn, int $id
    ): bool {

        return self::deleteQuery($conn, self::table, ['id' => $id]);
    }

    public static function insertContributor(
        DatabaseConnection $conn, array $data
    ): bool {

        return self::insertQuery($conn, self::table, $data);
    }

    public static function cleanUpUnreferenced(
        DatabaseConnection $conn
    ): void {

        /* Delete all contributors that are not referenced in the relational table. */
        $conn->updateQuery('DELETE FROM contributors WHERE id NOT IN (
            SELECT contributor_id FROM entries_contributors 
        );');
    }
}