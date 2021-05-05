<?php

namespace Tests;

use DatabaseConnection;
use PDO;
use PHPUnit\Framework\TestCase;
use Dotenv\Dotenv;

require_once __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../classes/DatabaseConnection.php';

abstract class TestClass extends TestCase {
    protected string $host;
    protected PDO $db;
    protected DatabaseConnection $conn;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);

        /* Environment variables */
        $dotenv = Dotenv::createImmutable(__DIR__, '/../.env');
        $dotenv->load();

        $this->conn = new DatabaseConnection();

        /* Initialise test database. */
        try {
            $this->db = new PDO(
                'mysql:host='.$_ENV['DB_HOST'],
                $_ENV['DB_USERNAME'],
                $_ENV['DB_PASSWORD'],
                [PDO::MYSQL_ATTR_FOUND_ROWS => true],
            );

            $dbName = $_ENV['DB_DEV'];

            $this->db->exec(
                "
                DROP DATABASE `$dbName`;
                CREATE DATABASE `$dbName`;
                "
            );

            $this->initialiseTables();
        } catch(PDOException $e) {
            debug_print($e);
        }

        $this->host = 'http://'.$_ENV['DB_HOST'].':8000';
    }

    private function initialiseTables() {
        $sql = file_get_contents(__DIR__.'/../../DatabaseSchema.sql');
        $data = file_get_contents(__DIR__ . '/../../DummyData.sql');

        $this->conn->insertQuery($sql);
        $this->conn->insertQuery($data);
    }
}