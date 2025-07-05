<?php

namespace App\Models;

use CodeIgniter\Model;

class RolesModel extends Model
{
    protected $table = 'roles';

    public function getRoles()
    {
        return $this->findAll();
    }

    public function getRoleById($id)
    {
        return $this->where('id', $id)->first();
    }
}