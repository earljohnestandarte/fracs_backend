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
    
    public function updateRole($userId) 
    {
        $input = $this->request->getJSON(true); // cleaner than raw php://input
        error_log("Payload received: " . print_r($input, true));
        error_log("Updating userId: $userId");

        if (!$userId || !isset($input['roleId'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User ID and roleId are required']);
        }

        $roleId = $input['roleId'];
        error_log("Now the ROLEEEE Id: $roleId");
        error_log("NOW THEEEEE userId: $userId");

        if ($this->userModel->updateRole($userId, $roleId)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Role updated successfully']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'No changes made or user not found']);
        }
    }

    public function getUserInAnOrganization($userId, $organizationId)
    {
        $user = $this->userModel->getUserInAnOrganization($userId, $organizationId);

        if(empty($user)) {
            return $this->failNotFound("No user found for Organization ID $organizationId");
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'User retrieved successfully',
            'data'    => $user,
        ]);
    }

    public function searchUserInAnOrganization()
    {
        $query = $this->request->getGet('query');
        $organizationId = $this->request->getGet('organizationId');

        if (!$query || !$organizationId) {
            return $this->failValidationErrors("Both 'query' and 'organizationId' are required");
        }

        // Call the model method to search users
        $users = $this->userModel->searchUsersInOrganization($query, $organizationId);

        if (empty($users)) {
            return $this->failNotFound("No users found matching '$query' in Organization ID $organizationId");
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Users retrieved successfully',
            'data'    => $users,
        ]);
    }

}   