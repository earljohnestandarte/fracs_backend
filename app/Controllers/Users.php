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
        //return $this->response->setJSON($users);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Users retrieved successfully',
            'data' => $users
        ], 200);

    }

    public function show($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User with ID $id not found.");
        }
        //return $this->response->setJSON($user);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'User retrieved successfully',
            'data' => $user
        ], 200);    

    }

    public function getUsersByOrganization()
    {
        $organizationId = $this->request->getGet('organizationId');

        if(empty($organizationId)) {
            //return $this->failValidationErrors("Organization ID is required");
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "Organization ID is required"]
            ], 400);

        }

        $users = $this->userModel->getUsersByOrganization($organizationId);

        if(empty($users)) {
            //return $this->failNotFound("No users found for Organization ID $organizationId");
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "No users found for Organization ID $organizationId"]
            ], 404);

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
            //return $this->response->setJSON(['status' => 'error', 'message' => 'User ID and roleId are required']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'User ID and roleId are required']
            ], 400);

        }

        $roleId = $input['roleId'];
        error_log("Now the ROLEEEE Id: $roleId");
        error_log("NOW THEEEEE userId: $userId");

        if ($this->userModel->updateRole($userId, $roleId)) {
            //return $this->response->setJSON(['status' => 'success', 'message' => 'Role updated successfully']);
            return $this ->respond([
                'status' => 'success',
                'messages' => 'Role updated successfully'
            ], 200);

        } else {
            //return $this->response->setJSON(['status' => 'error', 'message' => 'No changes made or user not found']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'No changes made or user not found']
            ], 400);

        }
    }

    public function getUserInAnOrganization()
    {
        $userId = $this->request->getGet('userId');
        $organizationId = $this->request->getGet('organizationId');

        if (!$userId || !$organizationId) {
            //return $this->failValidationErrors("Both 'userId' and 'organizationId' are required");
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "Both 'userId' and 'organizationId' are required"]
            ], 400);

        }

        // Call the model method to get the user in the organization
    
        $user = $this->userModel->getUserInAnOrganization($userId, $organizationId);

        if(empty($user)) {
            //return $this->failNotFound("No user found for Organization ID $organizationId");
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "No user found for Organization ID $organizationId"]
            ], 404);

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
            //return $this->failValidationErrors("Both 'query' and 'organizationId' are required");
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "Both 'query' and 'organizationId' are required"]
            ], 400);

        }

        // Call the model method to search users
        $users = $this->userModel->searchUsersInOrganization($query, $organizationId);

        if (empty($users)) {
            //return $this->failNotFound("No users found matching '$query' in Organization ID $organizationId");
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "No users found matching '$query' in Organization ID $organizationId"]
            ], 404);
            
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Users retrieved successfully',
            'data'    => $users,
        ]);
    }

}   