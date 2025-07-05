<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Config\Services;
use App\Libraries\JWTService;

class JWTAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (!$authHeader) {
            return Services::response()
                ->setStatusCode(401)
                ->setJSON(['message' => 'Missing Authorization header']);
        }

        $token = str_replace('Bearer ', '', $authHeader);

        $jwt = new JWTService();
        $data = $jwt->validateToken($token);

        if (!$data) {
            return Services::response()
                ->setStatusCode(401)
                ->setJSON(['message' => 'Invalid or expired token']);
        }

        // optionally set user data for later use:
        $request->user = $data;

        return; // proceed
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // do nothing after
    }
}
