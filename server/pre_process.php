<?php

require_once __DIR__.'/vendor/autoload.php';
require_once __DIR__.'/classes/DatabaseConnection.php';

function setup(): array {
    session_start();

    /* Environment variables */
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__, '.env');
    $dotenv->load();

    /* Database connection */
    $conn = new DatabaseConnection();

    /* Get headers */
    $headers = getallheaders();

    /* Get body */
    $body = json_decode(file_get_contents('php://input'), JSON_THROW_ON_ERROR);

    /* Setup response headers */
//    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Allow-Origin: http://localhost:3000");
    header("Access-Control-Allow-Headers: X-Requested-With");
    header("Access-Control-Allow-Methods: POST, GET, PATCH, DELETE");
    header("Content-Type: application/json; charset=UTF-8");
    header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

    return [$conn, $headers, $body];
}