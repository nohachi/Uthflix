<?php

namespace Controllers;

use DatabaseConnection;
use Repository\UserRepository;

require_once __DIR__.'/SessionController.php';
require_once __DIR__.'/../classes/JwtHandler.php';

class SearchController {
    public static function search(
        DatabaseConnection $conn,
        ?string $string_query,
        ?int $startDate,
        ?int $endDate,
        array $contributors_ids,
        array $categories_ids,
        int $page
    ): void {

        $selectors_array = [];

        if(isset($string_query)) {
            array_push($selectors_array, 'name like \'%'.$string_query.'%\'');
        }

        if(isset($startDate)) {
            array_push($selectors_array, 'release_year > '.$startDate);
        }

        if(isset($endDate)) {
            array_push($selectors_array, 'release_year < '.$endDate);
        }

        $contributors = count($contributors_ids) ? '
            id IN (
                SELECT entries_contributors.entry_id 
                FROM entries_contributors 
                WHERE entries_contributors.contributor_id 
                    IN ('.implode(', ', $contributors_ids).')
                )
        ' : null;

        $categories = count($categories_ids) ? '
            id IN (
                SELECT entries_categories.entry_id 
                FROM entries_categories 
                WHERE entries_categories.category_id 
                    IN ('.implode(', ', $categories_ids).')
                )
        ' : null;

        if($contributors) {
            array_push($selectors_array, $contributors);
        }

        if($categories) {
            array_push($selectors_array, $categories);
        }

        $selectors = implode(' AND ', $selectors_array);

        $result = $conn->selectQuery('SELECT id, name FROM entries WHERE '.$selectors.' LIMIT 20 OFFSET '.($page * 20).';');

        echo json_encode($result);
    }
}