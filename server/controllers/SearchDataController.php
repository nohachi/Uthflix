<?php

namespace Controllers;

use DatabaseConnection;
use Repository\CategoryRepository;
use Repository\ContributorRepository;

require_once __DIR__.'/../repository/UserRepository.php';
require_once __DIR__.'/../repository/ContributorRepository.php';
require_once __DIR__.'/../repository/CategoryRepository.php';

class SearchDataController {
    public static function getContributors(DatabaseConnection $conn): void {
        $result = ContributorRepository::getAllContributors($conn);

        echo json_encode($result);
    }

    public static function getCategories(DatabaseConnection $conn): void {
        $result = CategoryRepository::getAllCategories($conn);

        echo json_encode($result);
    }
}