<?php


namespace UnitTests\RepositoryTests;

use DatabaseConnection;
use Dotenv\Dotenv;
use PHPUnit\Framework\TestCase;

require_once __DIR__.'/../../../vendor/autoload.php';
require_once __DIR__.'/../../../classes/DatabaseConnection.php';

abstract class RepositoryTestsClass extends TestCase {
    protected DatabaseConnection $conn;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);

        /* Environment variables */
        $dotenv = Dotenv::createImmutable(__DIR__, '/../../../.env');
        $dotenv->load();

        $this->conn = new DatabaseConnection();
    }
}