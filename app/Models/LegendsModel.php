<?php

namespace App\Models;
use CodeIgniter\Model;

class LegendsModel extends Model
{
    protected $table = 'legends';

    public function findLegends()
    {
        return $this->findAll();
    }

    public function findLegendById($id)
    {
        return $this->where('id', $id)->first();
    }

    public function findOrganizationLegends($organizationId)
    {
        return $this->where('organization_id', $organizationId)
            ->findAll();
    }
}