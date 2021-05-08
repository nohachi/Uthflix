<?php

use Controllers\CompanyController;
use Middlewares\CompanyValidate;
use Middlewares\RoleAuth;

require_once __DIR__.'/../pre_process.php';
require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/../middlewares/RoleAuth.php';
require_once __DIR__.'/../controllers/CompanyController.php';
require_once __DIR__.'/../middlewares/validators/CompanyValidate.php';

[$conn, $headers, $body] = setup();

/* Validate company role middleware. */
$roleAuth = new RoleAuth($conn, $headers);

if(!$roleAuth->isAuthRole(1)) {
    http_response_code(401);
    return;
}

switch($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        post_handler($conn, $roleAuth, $body);
        break;
    case 'GET':
        get_entries($conn, $roleAuth);
        break;
    case 'PATCH':
        if(isset($_GET['id'])) {
            update_handler($conn, $roleAuth, $_GET['id'], $body);
            return;
        }
        http_response_code(404);
        break;
    case 'DELETE':
        if(isset($_GET['id'])) {
            delete_entry($conn, $roleAuth, $_GET['id']);
            return;
        }
        http_response_code(404);
        break;
    default:
        http_response_code(404);
}

function post_handler(
    DatabaseConnection $conn, RoleAuth $roleAuth, ?array $body
): void {

    if(!$body) {
        http_response_code(400);
        return;
    }

    if(!CompanyValidate::newEntry($body)) {
        http_response_code(422);
        return;
    }

    $body['company_id'] = $roleAuth->getTokenId();

    CompanyController::newEntry($conn, $body);
}

function update_handler(
    DatabaseConnection $conn, RoleAuth $roleAuth, int $entry_id, ?array $body
): void {

    if(!$body) {
        http_response_code(400);
        return;
    }

    if(!CompanyValidate::newEntry($body)) {
        http_response_code(422);
        return;
    }

    $company_id = $roleAuth->getTokenId();

    CompanyController::updateEntry($conn, $company_id, $entry_id, $body);
}

function get_entries(
    DatabaseConnection $conn, RoleAuth $roleAuth
): void {

    $company_id = $roleAuth->getTokenId();

    CompanyController::getEntries($conn, $company_id);
}

function delete_entry(
    DatabaseConnection $conn, RoleAuth $roleAuth, $entry_id
): void {

    $company_id = $roleAuth->getTokenId();

    CompanyController::deleteEntry($conn, $company_id, $entry_id);
}