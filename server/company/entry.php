<?php

use Controllers\CompanyController;
use Middlewares\CompanyValidate;

require_once __DIR__.'/../pre_process.php';
require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/../controllers/CompanyController.php';
require_once __DIR__.'/../middlewares/validators/CompanyValidate.php';

[$conn, $headers, $body] = setup();

/* Validate company role middleware. */
if(
    (!isset($_SESSION['id']) ||
    !authRole($conn, $_SESSION['id'], 1)) &&
    $_SERVER['REQUEST_METHOD'] != 'OPTIONS'
) {
    http_response_code(401);
    return;
}

$id = $_SESSION['id'] ?? null;

switch($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        post_handler($conn, $id, $body);
        break;
    case 'GET':
        get_entries($conn, $id);
        break;
    case 'PATCH':
        if(isset($_GET['id'])) {
            update_handler($conn, $id, $_GET['id'], $body);
            return;
        }
        http_response_code(404);
        break;
    case 'DELETE':
        if(isset($_GET['id'])) {
            delete_entry($conn, $id, $_GET['id']);
            return;
        }
        http_response_code(404);
        break;
    case 'OPTIONS':
        options_handler();
        break;
    default:
        http_response_code(404);
}

function post_handler(
    DatabaseConnection $conn, int $id, ?array $body
): void {

    if(!$body) {
        http_response_code(400);
        return;
    }

    if(!CompanyValidate::newEntry($body)) {
        http_response_code(422);
        return;
    }

    $body['company_id'] = $id;

    CompanyController::newEntry($conn, $body);
}

function update_handler(
    DatabaseConnection $conn, int $id, int $entry_id, ?array $body
): void {

    if(!$body) {
        http_response_code(400);
        return;
    }

    if(!CompanyValidate::newEntry($body)) {
        http_response_code(422);
        return;
    }

    CompanyController::updateEntry($conn, $id, $entry_id, $body);
}

function get_entries(
    DatabaseConnection $conn, int $id
): void {

    CompanyController::getEntries($conn, $id);
}

function delete_entry(
    DatabaseConnection $conn, int $id, $entry_id
): void {

    CompanyController::deleteEntry($conn, $id, $entry_id);
}

function options_handler(): void {
    header('Access-Control-Allow-Origin','http://localhost:3000');
    header('Access-Control-Allow-Methods','GET, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Credentials', 'true');

    header('Access-Control-Allow-Headers','Content-Type, Cookie, Set-Cookie');

    http_response_code(204);
}