<?php

namespace Controllers;

use DatabaseConnection;
use Repository\ContributorRepository;
use Repository\EntryRepository;

require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/../repository/EntryRepository.php';
require_once __DIR__.'/../repository/ContributorRepository.php';

function filter_by_key(array $contributors, string $key): array {
    return array_map(function($new_contributor) use($key) {
        return [$key => $new_contributor[$key]];
    }, $contributors);
}

function add_new_contributors(DatabaseConnection $conn, array $contributors): bool {

    return !ContributorRepository::insertMultiple(
        $conn,
        'contributors',
        $contributors
    );
}

function get_new_contributors_ids(
    DatabaseConnection $conn,
    array $new_contributors
): array {

    echo json_encode($new_contributors);
    return array_map(function($contributor) use($conn) {
        return ContributorRepository::getContributor(
            $conn, [
            'name' => $contributor,
        ],
            ['id']
        )['id'];
    }, $new_contributors);
}

function handle_new_contributors(
    DatabaseConnection $conn,
    array $new_contributors
): ?array {

    $new_contributors_names = filter_by_key($new_contributors, 'name');

    add_new_contributors($conn, $new_contributors_names);

    /* TODO: Find a better method to get inserted rows' ids */
    $new_contributors_names = array_map(function($contributor) {
        return $contributor['name'];
    }, $new_contributors);

    $contributor_ids = get_new_contributors_ids($conn, $new_contributors_names) ?? [];

    /* Prepare new contributors' data */
    return array_map(function($id, $new_contributor) {
        return [
            'id' => $id,
            'type' => $new_contributor['type'],
        ];
    }, $contributor_ids, $new_contributors);
}

class CompanyController {

    /* TODO: Clean-up this mess. */
    public static function newEntry(DatabaseConnection $conn, array $body): void {
        $result = EntryRepository::getEntry($conn, ['name' => $body['name']]);

        if($result) {
            http_response_code(409);
            return;
        }

        $new_contributors_rel = handle_new_contributors($conn, $body['new_contributors']);
        if(!isset($new_contributors_rel)) {
            http_response_code(409);
            return;
        }
        unset($body['new_contributors']);

        /* Merge new contributors with already existing ones. */
        $body['contributors'] = array_merge($body['contributors'], $new_contributors_rel);
        $result = EntryRepository::insertEntryFull($conn, $body);

        if(!$result) {
            http_response_code(500);
            return;
        }

        http_response_code(200);
    }

    public static function updateEntry(
        DatabaseConnection $conn, int $company_id, int $id, array $body
    ): void {

        $result = EntryRepository::getEntryById($conn, $id, ['company_id']);

        if(!$result) {
            http_response_code(404);
            return;
        }

        if($result['company_id'] != $company_id) {
            http_response_code(401);
            return;
        }

        $result = EntryRepository::getEntry($conn, ['name' => $body['name']], ['id']);

        if($result && $result['id'] != $id) {
            http_response_code(409);
            return;
        }

        $new_contributors_rel = handle_new_contributors($conn, $body['new_contributors']);
        if(!isset($new_contributors_rel)) {
            http_response_code(409);
            return;
        }
        unset($body['new_contributors']);

        /* Merge new contributors with already existing ones. */
        $body['contributors'] = array_merge($body['contributors'], $new_contributors_rel);

        $result = EntryRepository::updateEntryFull($conn, $id, $body);

        if(!$result) {
            http_response_code(500);
            return;
        }

        ContributorRepository::cleanUpUnreferenced($conn);

        http_response_code(200);
    }

    public static function getEntries(
        DatabaseConnection $conn, int $company_id
    ): void {

        $result = EntryRepository::getEntriesByCompany($conn, $company_id);

        if(is_null($result)) {
            http_response_code(500);
            return;
        }

        echo json_encode($result);
    }

    public static function deleteEntry(
        DatabaseConnection $conn, int $company_id, $entry_id
    ): void {

        $result = EntryRepository::deleteEntry($conn, [
            'id' => $entry_id,
            'company_id' => $company_id
        ]);

        if(!$result) {
            http_response_code(404);
            return;
        }

        ContributorRepository::cleanUpUnreferenced($conn);

        http_response_code(200);
    }
}