<?php

use Controllers\AdminController\CompanyController;
use Middlewares\RoleAuth;

require_once __DIR__ . '/../pre_process.php';
require_once __DIR__.'/../middlewares/RoleAuth.php';
require_once __DIR__.'/../controllers/AdminController/CompanyController.php';

[$conn, $headers, $body] = setup();

switch($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        if(isset($_GET['id'])) {
            get_by_id_handler($conn, $headers, $_GET['id']);
        } else {
            get_all_handler($conn, $headers);
        }
        break;
    default:
        http_response_code(404);
}

function get_all_handler($conn, $headers) {

    $roleAuth = new RoleAuth($conn, $headers);

    if(!$roleAuth->isAuthRole(2)) {
        http_response_code(404);
        return;
    }

    CompanyController::getCompanies($conn);
}

function get_by_id_handler($conn, $headers, $id) {

    $roleAuth = new RoleAuth($conn, $headers);

    if(!$roleAuth->isAuthRole(2)) {
        http_response_code(404);
        return;
    }

   CompanyController::getCompanyById($conn, $id);
}