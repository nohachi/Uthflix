<?php

use Controllers\SearchDataController;

require_once __DIR__.'/pre_process.php';
require_once __DIR__.'/classes/DatabaseConnection.php';
require_once __DIR__.'/controllers/SearchDataController.php';

[$conn, $headers, $body] = setup();

$type = $_GET['type'] ?? null;

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        switch($type) {
            case 'categories':
                get_categories_handler($conn);
                break;
            case 'contributors':
                get_contributors_handler($conn);
                break;
            default:
                http_response_code(400);
                return;
        }
        break;
    default:
        http_response_code(404);
}

/* Handlers */
function get_categories_handler(DatabaseConnection $conn): void {
    SearchDataController::getCategories($conn);
}

function get_contributors_handler(DatabaseConnection $conn): void {
    SearchDataController::getContributors($conn);
}