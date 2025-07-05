<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\UsersModel;
use App\Libraries\JWTService;

class Auth extends ResourceController
{
    public function login()
    {
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $userModel = new UsersModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return $this->failUnauthorized('User not found.');
        }

        // check password
        if (!password_verify($password, $user['password'])) {
            return $this->failUnauthorized('Invalid password.');
        }

        $jwt = new JWTService();
        $payload = [
            'id'       => $user['id'],
            'email' => $user['email'],
            'iat'      => time(),
            'exp'      => time() + 3600
        ];

        $token = $jwt->generateToken($payload);

        return $this->respond(['token' => $token]);
    }
}
