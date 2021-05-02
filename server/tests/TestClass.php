<?php

use PHPUnit\Framework\TestCase;

class TestClass extends TestCase {
    protected string $host;

    public function __construct(?string $name = null, array $data = [], $dataName = '') {
        parent::__construct($name, $data, $dataName);

        /* Environment variables */
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__, '/../.env');
        $dotenv->load();

        $this->host = 'http://'.$_ENV['DB_HOST'].':8000';
    }
}