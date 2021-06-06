<?php

namespace Tests;

use DatabaseConnection;
use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;
use Dotenv\Dotenv;

require_once __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../classes/DatabaseConnection.php';

abstract class TestClass extends TestCase {
    protected string $host;
    protected DatabaseConnection $conn;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);

        /* Environment variables */
        $dotenv = Dotenv::createImmutable(__DIR__, '/../.env');
        $dotenv->load();

        $this->host = 'http://'.$_ENV['DB_HOST'].':8000';
    }

    protected function setUp(): void {
        /* Initialise test database. */
        try {
            $db = new PDO(
                'mysql:host='.$_ENV['DB_HOST'],
                $_ENV['DB_USERNAME'],
                $_ENV['DB_PASSWORD'],
                [PDO::MYSQL_ATTR_FOUND_ROWS => true],
            );

            $dbName = $_ENV['DB_DEV'];

            $db->exec(
                "
                DROP DATABASE IF EXISTS `$dbName`;
                CREATE DATABASE `$dbName`;
                "
            );

            $this->conn = new DatabaseConnection();

            $this->initialiseTables();
        } catch(PDOException $e) {
            debug_print($e);
        }
    }

    protected function tearDown(): void {
        /* Remove test database. */
        try {
            $db = new PDO(
                'mysql:host='.$_ENV['DB_HOST'],
                $_ENV['DB_USERNAME'],
                $_ENV['DB_PASSWORD'],
                [PDO::MYSQL_ATTR_FOUND_ROWS => true],
            );

            $dbName = $_ENV['DB_DEV'];

//            $db->exec("DROP DATABASE IF EXISTS `$dbName`;");

            $this->initialiseTables();
        } catch(PDOException $e) {
            debug_print($e);
        }
    }

    private function initialiseTables() {
        $sql = file_get_contents(__DIR__.'/../../DatabaseSchema.sql');
        $data = file_get_contents(__DIR__.'/../../DummyData.sql');

        $this->conn->insertQuery($sql);
        $this->conn->insertQuery($data);
    }
}