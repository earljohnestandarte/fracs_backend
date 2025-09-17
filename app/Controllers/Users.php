<?php

namespace App\Controllers;

use App\Models\UsersModel;
use CodeIgniter\API\ResponseTrait;

class Users extends BaseController
{
    use ResponseTrait;

    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UsersModel();
    }

    // GET /users
    public function index()
    {
        $roleId = $this->request->getGet('roleId');

        if ($roleId == 5) { // Admin
            return $this->respond([
                'status'  => 'success',
                'message' => 'Users retrieved successfully',
                'data'    => $this->userModel->findAll()
            ]);
        }

        return $this->respond([
            'status'  => 'error',
            'message' => 'You do not have permission to view all users.',
        ], 403);
    }

    public function indexByOrganization()
    {
        $organizationId = $this->request->getGet('organizationId');
        $roleId         = $this->request->getGet('roleId');

        if (!$organizationId) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'Organization ID is required.',
            ], 400);
        }

        if (in_array($roleId, [2, 3, 4])) { // Student Officer, Faculty, Faculty Adviser
            return $this->respond([
                'status'  => 'success',
                'message' => 'Users retrieved successfully',
                'data'    => $this->userModel->findUsersByOrganizationId($organizationId)
            ]);
        }

        return $this->respond([
            'status'  => 'error',
            'message' => 'You do not have permission to view users in this organization.',
        ], 403);
    }


    // GET /users/{id}
    public function show($id)
    {
        $organizationId = $this->request->getGet('organizationId');
        $user = $organizationId
            ? $this->userModel->findUserInAnOrganization($id, $organizationId)
            : $this->userModel->find($id);

        if (!$user) {
            return $this->failNotFound("User not found.");
        }

        return $this->respond([
            'status' => 'success',
            'message' => 'User retrieved successfully',
            'data' => $user
        ]);
    }

    // GET /users/search
    public function search()
    {
        $query = $this->request->getGet('query');
        $organizationId = $this->request->getGet('organizationId');

        if (!$query || !$organizationId) {
            return $this->failValidationErrors("Both 'query' and 'organizationId' are required");
        }

        $users = $this->userModel->searchUsersInOrganization($query, $organizationId);

        if (empty($users)) {
            return $this->failNotFound("No users found matching '$query'");
        }

        return $this->respond([
            'status' => 'success',
            'message' => 'Users retrieved successfully',
            'data' => $users
        ]);
    }

    // PUT /users/{id}/role
    public function updateRole($id)
    {
        $input = $this->request->getJSON(true);
        if (!$id || !isset($input['roleId'])) {
            return $this->failValidationErrors('User ID and roleId are required');
        }

        if ($this->userModel->updateUserRole($id, $input['roleId'])) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Role updated successfully'
            ]);
        }

        return $this->fail('No changes made or user not found');
    }
}
