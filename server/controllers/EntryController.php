<?php

namespace Controllers;

use DatabaseConnection;
use Repository\ContributorRepository;
use Repository\EntryRepository;
use Repository\FavouritesRepository;
use Repository\UserRepository;

require_once __DIR__.'/SessionController.php';
require_once __DIR__.'/../repository/EntryRepository.php';
require_once __DIR__.'/../repository/UserRepository.php';
require_once __DIR__.'/../repository/FavouritesRepository.php';

class EntryController {
    public static function getEntry(
        DatabaseConnection $conn,
        int $entry_id,
        ?int $user_id
    ): void {

        $result = EntryRepository::getEntryFull($conn, ['id' => $entry_id]);

        if(!$result) {
            http_response_code(404);
            return;
        }


        $company = UserRepository::getUserById($conn, $result['company_id'], ['username', 'name']);

        if(!$company) {
            http_response_code(404);
            return;
        }

        unset($result['company_id']);
        $result['company'] = $company;


        $favourite = $user_id && FavouritesRepository::getFavourite($conn, [
                'user_id' => $user_id,
                'entry_id' => $entry_id,
            ]);
        $result['favourite'] = $favourite;

        echo json_encode($result);
    }

    public static function getEntriesByType(DatabaseConnection $conn, int $type): void {

        if($type == 0) {
            $result = $conn->selectQuery('SELECT * FROM entries WHERE episodes IS NULL;');

        } else {
            $result = $conn->selectQuery('SELECT * FROM entries WHERE episodes IS NOT NULL;');
        }

        foreach($result as $k => $v) {
            $company = UserRepository::getUserById($conn, $v['company_id'], ['username', 'name']);

            $result[$k]['company'] = $company;
            unset($result[$k]['company_id']);
        }

        echo json_encode($result);
    }
}