<?php

namespace App\Libraries;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTService
{
    private $key;
    private $algo = 'HS256';

    public function __construct()
    {
        // get the key from .env
        $this->key = getenv('encryption.key');
    }

    /**
     * Generate a JWT token with payload
     */
    public function generateToken(array $payload)
    {
        return JWT::encode($payload, $this->key, $this->algo);
    }

    /**
     * Validate a JWT token and return decoded data
     */
    public function validateToken(string $token)
    {
        try {
            return JWT::decode($token, new Key($this->key, $this->algo));
        } catch (\Exception $e) {
            // optionally log $e->getMessage()
            return false;
        }
    }

    public function decodeToken(string $token)
    {
        try {
            return JWT::decode($token, new Key($this->key, 'HS256'));
        } catch (\Exception $e) {
            return null;
        }
    }

}
