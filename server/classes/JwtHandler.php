<?php

use Firebase\JWT\BeforeValidException;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\SignatureInvalidException;
use JetBrains\PhpStorm\ArrayShape;

require_once __DIR__.'/../vendor/autoload.php';

class JwtHandler {
    protected string $jwtSecret;
    protected ?array $tokenData;
    protected int $issuedAt;
    protected int $expire;
    protected string $jwt;

    public function __construct() {
        /* Set default time-zone. */
        date_default_timezone_set('Europe/Athens');
        $this->issuedAt = time();

        /* Token validity (3600 second = 1hr). */
        $this->expire = $this->issuedAt + 3600;

        /* Set secret or signature. */
        $this->jwtSecret = $_ENV['JWT_SECRET'];
    }

    public function jwtEncodeData(array $data): string {
        $iss = $_ENV['DB_HOST'];

        $this->tokenData = [
            /* Adding the identifier to the token (who issue the token). */
            "iss" => $iss,
            "aud" => $iss,
            /*
             * Adding the current timestamp to the token, for identifying that
             * when the token was issued.
             */
            "iat" => $this->issuedAt,
            /* Token expiration. */
            "exp" => $this->expire,
            /* Payload. */
            "data"=> $data
        ];

        $this->jwt = JWT::encode($this->tokenData, $this->jwtSecret);

        return $this->jwt;
    }

    #[ArrayShape(["auth" => "int", "message" => ""])]
    protected function errorMsg($msg): array {
        return [
            "auth" => 0,
            "message" => $msg,
        ];
    }

    #[ArrayShape(["auth" => "int", "exp" => "mixed", "data" => "mixed"])]
    public function jwtDecodeData(string $jwt_token): ?array {
        try{
            $data = JWT::decode($jwt_token, $this->jwtSecret, array('HS256'));

            return [
                "auth" => 1,
                "exp" => $data->exp,
                "data" => $data->data,
            ];
        } catch(
            ExpiredException |
            SignatureInvalidException |
            DomainException |
            UnexpectedValueException |
            BeforeValidException |
            InvalidArgumentException $e
        ){ }

        return null;
    }
}