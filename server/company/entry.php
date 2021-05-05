<?php

use Middlewares\RoleAuth;

require_once __DIR__.'/../pre_process.php';
require_once __DIR__.'/../classes/DatabaseConnection.php';
require_once __DIR__.'/../middlewares/RoleAuth.php';
require_once __DIR__.'/../middlewares/validators/AdminValidate.php';
require_once __DIR__.'/../controllers/AdminController/AdminUserController.php';

[$conn, $headers, $body] = setup();

/* Admin middleware. */
$roleAuth = new RoleAuth($conn, $headers);

if($roleAuth->isAuthRole(0)) {
    http_response_code(404);
    return;
}

switch($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        break;
    case 'GET':
        break;
    case 'PATCH':
        if(isset($_GET['id'])) { }
        break;
    case 'DELETE':
        if(isset($_GET['id'])) { }
        break;
    default:
        http_response_code(404);
}

function post_handler(
    DatabaseConnection $conn, ?array $body, RoleAuth $roleAuth
): void {

    if($roleAuth->isAuthRole(1)) {

    }
}