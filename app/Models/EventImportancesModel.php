<?php

namespace App\Models;

use CodeIgniter\Model;

class EventImportancesModel extends Model
{
    protected $table = 'event_importances';

    public function getEventImportances()
    {
        return $this->findAll();
    }

    public function getEventImportanceById($id)
    {
        return $this->where('id', $id)->first();
    }

    public function getEventImportancesByOrganization($organizationId){
        return $this->where('organization_id', $organizationId)->findAll();
    }
}