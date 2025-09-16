<?php

namespace App\Models;

use CodeIgniter\Model;

class EventImportancesModel extends Model
{
    protected $table = 'event_importances';

    public function findEventImportances()
    {
        return $this->findAll();
    }

    public function findEventImportanceById($id)
    {
        return $this->where('id', $id)->first();
    }

    public function findEventImportancesByOrganization($organizationId){
        return $this->where('organization_id', $organizationId)->findAll();
    }
}