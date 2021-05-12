<?php

use Controllers\SearchController;

require_once __DIR__.'/pre_process.php';
require_once __DIR__.'/classes/DatabaseConnection.php';
require_once __DIR__.'/controllers/SearchController.php';

[$conn, $headers, $body] = setup();

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $string_query = $_GET['q'] ?? null;
        $startDate = $_GET['start'] ?? null;
        $endDate = $_GET['end'] ?? null;
        $contributors = $_GET['con'] ?? [];
        $categories = $_GET['cat'] ?? [];
        $page = $_GET['page'] ?? 0;

        get_handler(
            $conn,
            $string_query,
            $startDate,
            $endDate,
            $categories,
            $contributors,
            $page
        );

        break;
    default:
        http_response_code(404);
}

/* Handlers */
function get_handler(
    DatabaseConnection $conn,
    ?string $query,
    ?int $startDate,
    ?int $endDate,
    array $contributors,
    array $categories,
    int $page
): void {

    SearchController::search(
        $conn,
        $query,
        $startDate,
        $endDate,
        $contributors,
        $categories,
        $page
    );
}