<?php

namespace App\Models;

use CodeIgniter\Model;

class RolesModel extends Model
{
    protected $table = 'roles';

    public function findRoles()
    {
        return $this->findAll();
    }

    public function findRoleById($id)
    {
        return $this->where('id', $id)->first();
    }
}