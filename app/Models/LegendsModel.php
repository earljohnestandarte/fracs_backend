<?php

namespace App\Models;
use CodeIgniter\Model;

class LegendsModel extends Model
{
    protected $table = 'legends';

    public function getLegends()
    {
        return $this->findAll();
    }

    public function getLegendById($id)
    {
        return $this->where('id', $id)->first();
    }

    public function getOrganizationLegends($organizationId)
    {
        return $this->where('organization_id', $organizationId)
            ->findAll();
    }
}