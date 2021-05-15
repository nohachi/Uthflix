<?php

namespace Middlewares;

use DatabaseConnection;
use JwtHandler;
use PDOException;
use Repository\UserRepository;

require_once __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../classes/JwtHandler.php';
require_once __DIR__ . '/../repository/UserRepository.php';
require_once __DIR__.'/../utils.php';

class Auth extends JwtHandler {
    protected DatabaseConnection $conn;
    protected array $headers;
    protected ?string $token;

    public function __construct(DatabaseConnection $conn, array $headers) {
        parent::__construct();
        $this->conn = $conn;
        $this->headers = $headers;
    }

    public function isAuth(): bool {
        $this->token = $this->getToken($this->headers);

        if(isset($this->token) && !empty(trim($this->token))) {
            $data = $this->jwtDecodeData($this->token);

            if(!isset($data['exp']) || time() > $data['exp']) {
                return false;
            }

            if(isset($data['auth']) &&
                isset($data['data']->id) &&
                $data['auth']
            ) {
                if($this->userExists($data['data']->id)) {
                    /* Update expiration date. */
                    $jwt = new JwtHandler();
                    header('Token: '.$jwt->jwtEncodeData((array)$data['data']));
                    return true;
                }
            }
        }

        return false;
    }

    protected function userExists(int $id): bool {
        try {
            return (bool)UserRepository::getUser($this->conn, [
                'id' => $id,
                'banned' => 0,
            ]);
        } catch(PDOException $e) { }
        return false;
    }

    public function getTokenId(): ?int {
        $this->token = $this->getToken($this->headers);

        if(isset($this->token) && !empty(trim($this->token))) {
            $data = $this->jwtDecodeData($this->token);

            if(isset($data['data']->id) && !empty($data['data']->id)) {
                return $data['data']->id;
            }
        }

        return null;
    }

    private function getToken(array $headers): ?string {
        if(
            array_key_exists('Authorization', $headers) &&
            !empty(trim($headers['Authorization']))
        ) {
            return explode(' ', trim($headers['Authorization']))[1];
        }

        return null;
    }

    public function isBanned(): bool {

        if(!$this->getTokenId()) {
            return false;
        }

        try {
            /* Temp hazaplast. */
            $user = UserRepository::getUserById($this->conn, $this->getTokenId());

            if($user['banned'] == 1) {
                return true;
            }
        } catch(PDOException $e) { }
        return false;
    }
}