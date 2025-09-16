<?php

namespace App\Models;

use CodeIgniter\Model;

class OrganizationsModel extends Model
{
    protected $table = 'organizations';

    public function findOrganizations()
    {
        return $this->select('id, organization_name, description')
                    ->findAll();
    }
    
    public function findOrganizationById($id)
    {
        return $this->where('id', $id)
                    ->first();
    }
}