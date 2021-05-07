<?php

namespace Controllers;

use DatabaseConnection;
use Repository\EntryRepository;

require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/../classes/JwtHandler.php';
require_once __DIR__.'/../repository/EntryRepository.php';

class CompanyController {
    public static function newEntry(DatabaseConnection $conn, array $body): void {
        $result = EntryRepository::getEntry($conn, ['name' => $body['name']]);

        if($result) {
            echo 'alsjdakladjlfsdf';
            http_response_code(409);
            return;
        }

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

        if($result) {
            http_response_code(409);
            return;
        }

        $result = EntryRepository::updateEntryFull($conn, $id, $body);

        if(!$result) {
            http_response_code(500);
            return;
        }

        http_response_code(200);
    }
}