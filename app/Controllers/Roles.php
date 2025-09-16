<?php

namespace App\Controllers;
use App\Models\RolesModel;
use CodeIgniter\Api\ResponseTrait;
class Roles extends BaseController
{
    use ResponseTrait;
    protected $rolesModel;

    public function __construct()
    {
        $this->rolesModel = new RolesModel();
    }

    public function index()
    {
        $roles = $this->rolesModel->findRoles();
        //return $this->response->setJSON($roles);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Roles retrieved successfully',
            'data' => $roles
        ], 200);

    }

    public function show($id)
    {
        $role = $this->rolesModel->findRoleById($id);
        if (!$role) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Role with ID $id not found.");
        }
        //return $this->response->setJSON($role);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Role retrieved successfully',
            'data' => $role
        ], 200);
        
    }
}