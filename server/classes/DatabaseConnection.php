<?php

require_once __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../utils/utils.php';

class DatabaseConnection {
    private PDO $conn;

    private string $dbHost;
    private string $dbName;
    private string $dbUsername;
    private string $dbPassword;

    public function __construct() {
        $this->dbHost = $_ENV['DB_HOST'];
        $this->dbName = $_ENV['ENV'] == 'prod' ? $_ENV['DB_NAME'] : $_ENV['DB_DEV'];
        $this->dbUsername = $_ENV['DB_USERNAME'];
        $this->dbPassword = $_ENV['DB_PASSWORD'];

        try {
            $this->conn = new PDO(
                'mysql:host='.$this->dbHost.';dbname='.$this->dbName,
                $this->dbUsername,
                $this->dbPassword,
                [PDO::MYSQL_ATTR_FOUND_ROWS => true],
            );

        } catch(PDOException $e) {
            http_response_code(500);
        }
    }

    public function selectQuery(string $sql, array $args = []): array {
        $query = $this->conn
            ->prepare($sql, array(PDO::ATTR_CURSOR => PDO::CURSOR_FWDONLY));
        $query->execute($args);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function selectFirstQuery(string $sql, array $args = []): ?array {
        $result = $this->selectQuery($sql, $args);

        return array_key_exists(0, $result) ? $result[0] : null;
    }

    public function insertQuery(string $sql, array $args = []): bool {
        $query = $this->conn
            ->prepare($sql, [PDO::ATTR_CURSOR => PDO::CURSOR_FWDONLY]);
        $query->execute($args);

        return $query->errorCode() === '00000';
    }

    public function updateQuery(string $sql, array $args = []): int {
        $query = $this->conn
            ->prepare($sql, [PDO::ATTR_CURSOR => PDO::CURSOR_FWDONLY]);
        $query->execute($args);

        return $query->rowCount();
    }
}