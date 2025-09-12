<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\Api\ResponseTrait;
use App\Models\UsersModel;
use App\Libraries\JWTService;

class Auth extends ResourceController
{
    use ResponseTrait;
    public function login()
    {
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        if (!$email || !$password) {
            //return $this->failValidationErrors('Email and password are required.');
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Email and password are required.']
            ], 400);
        }

        $userModel = new UsersModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            //return $this->failUnauthorized('User not found.');
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'User not found.']
            ], 401);
        }

        // check password
        if ($user['password'] !== md5($password)) {
            //return $this->failUnauthorized('Invalid password.');
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Invalid password.']
            ], 401);
        }

        $jwt = new JWTService();
        $payload = [
            'id'       => $user['id'],
            'email' => $user['email'],
            'iat'      => time(),
            'exp'      => time() + 3600
        ];

        $token = $jwt->generateToken($payload);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Login successful',
            'data'    => $user,  // full query results
            'token'   => $token
        ]);
    }
}
