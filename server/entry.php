<?php

use Controllers\EntryController;

require_once __DIR__.'/pre_process.php';
require_once __DIR__.'/classes/DatabaseConnection.php';
require_once __DIR__.'/controllers/EntryController.php';

[$conn, $headers, $body] = setup();

$user_id = $_SESSION['id'] ?? null;

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        if(isset($_GET['id'])) {
            get_entry_handler($conn, $_GET['id'], $user_id);
        } else if(isset($_GET['type'])) {
            get_type_handler($conn, $_GET['type']);
        }
        break;
    default:
        http_response_code(404);
}

/* Handlers */
function get_entry_handler(DatabaseConnection $conn, int $id, ?int $user_id): void {
    EntryController::getEntry($conn, $id, $user_id);
}

function get_type_handler(DatabaseConnection $conn, int $type): void {
    EntryController::getEntriesByType($conn, $type);
}