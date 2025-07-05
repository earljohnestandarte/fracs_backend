<?php

namespace App\Controllers;
use App\Models\UsersModel;

class Users extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UsersModel();
    }

    public function index()
    {
        $users = $this->userModel->findAll();
        return $this->response->setJSON($users);
    }

    public function show($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User with ID $id not found.");
        }
        return $this->response->setJSON($user);
    }
}   