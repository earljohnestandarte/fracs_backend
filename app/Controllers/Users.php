<?php

namespace App\Controllers;

use App\Models\UsersModel;
use CodeIgniter\API\ResponseTrait;

class Users extends BaseController
{
    protected $userModel;

    use ResponseTrait;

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

    public function getUsersByOrganization($organizationId)
    {
        $users = $this->userModel->getUsersByOrganization($organizationId);

        if(empty($users)) {
            return $this->failNotFound("No users found for Organization ID $organizationId");
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Users retrieved successfully',
            'data'    => $users,
        ]);
    }
}   