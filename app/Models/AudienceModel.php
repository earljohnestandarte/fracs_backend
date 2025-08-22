<?php

namespace App\Models;

use CodeIgniter\Model;

class AudienceModel extends Model
{
    protected $table = 'audience';

    public function getAllAudiences()
    {
        return $this->findAll();
    }

    public function getAudienceByOrganizationId($organizationId)
    {
        return $this->where('organization_id', $organizationId)->findAll();
    }

    public function createAudiencePerDepartment($data)
    {
        if (isset($data['target']) && isset($data['type']) && isset($data['organization_id'])) {
            return $this->insert($data);
        }
        return false; // or throw an exception
    }

    public function updateAudiencePerOrganization($audienceId, $data)
    {
        if ($this->find($audienceId)) {
            return $this->update($audienceId, $data);
        }
        return false; // or throw an exception
    }

    public function deleteAudiencePerOrganization($audienceId)
    {
        if ($this->find($audienceId)) {
            return $this->delete($audienceId);
        }
        return false; // or throw an exception
    }
    
}