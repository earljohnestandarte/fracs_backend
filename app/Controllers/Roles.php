<?php

namespace App\Controllers;
use App\Models\RolesModel;

class Roles extends BaseController
{
    protected $rolesModel;

    public function __construct()
    {
        $this->rolesModel = new RolesModel();
    }

    public function index()
    {
        $roles = $this->rolesModel->getRoles();
        return $this->response->setJSON($roles);
    }

    public function show($id)
    {
        $role = $this->rolesModel->getRoleById($id);
        if (!$role) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Role with ID $id not found.");
        }
        return $this->response->setJSON($role);
    }
}