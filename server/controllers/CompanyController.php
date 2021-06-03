<?php

namespace Controllers;

use DatabaseConnection;
use Repository\ContributorRepository;
use Repository\EntryRepository;

require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/../repository/EntryRepository.php';
require_once __DIR__.'/../repository/ContributorRepository.php';

class CompanyController {
    private static function getNewContributorsIds(DatabaseConnection $conn, $new_contributors): array {

        $contributor_ids = [];
        foreach($new_contributors as $contributor) {
            $result = ContributorRepository::getContributor(
                $conn, [
                'name' => $contributor['name'],
                'type' => $contributor['type'],
            ],
                ['id']
            );
            array_push($contributor_ids, $result['id']);
        }
        return $contributor_ids;
    }

    public static function newEntry(DatabaseConnection $conn, array $body): void {
        $result = EntryRepository::getEntry($conn, ['name' => $body['name']]);

        if($result) {
            http_response_code(409);
            return;
        }

        if(isset($body['new_contributors']) && !ContributorRepository::insertMultiple($conn, 'contributors', $body['new_contributors'])) {
            http_response_code(500);
            return;
        }

        /* Get the ids of the new added contributors. */
        $new_contributors = $body['new_contributors'];

        unset($body['new_contributors']);

        $contributor_ids = self::getNewContributorsIds($conn, $new_contributors);

        /* Prepare new contributors' data */
        $contributors_types = array_map(function($new_contributor) {
            return $new_contributor['type'];
        }, $new_contributors);

        $new_contributors = array_map(function($id, $i) use($contributors_types) {
            return [
                'contributor_id' => $id,
                'type' => $contributors_types[$i],
            ];
        }, $contributor_ids);

        /* Merge new contributors with already existing ones. */
        $body['contributors'] = array_merge($body['contributors'], $new_contributors);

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

        if(isset($body['new_contributors']) && !ContributorRepository::insertMultiple($conn, 'contributors', $body['new_contributors'])) {
            http_response_code(500);
            return;
        }

        /* Get the ids of the new added contributors. */
        $new_contributors = $body['new_contributors'];
        unset($body['new_contributors']);

        $contributor_ids = self::getNewContributorsIds($conn, $new_contributors);

        /* Prepare new contributors' data */
        $contributors_types = array_map(function($new_contributor) {
            return $new_contributor['type'];
        }, $new_contributors);

        $new_contributors = array_map(function($id, $i) use($contributors_types) {
            return [
                'contributor_id' => $id,
                'type' => $contributors_types[$i],
            ];
        }, $contributor_ids);

        /* Merge new contributors with already existing ones. */
        $body['contributors'] = array_merge($body['contributors'], $new_contributors);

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