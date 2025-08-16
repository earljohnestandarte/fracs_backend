<?php

namespace App\Models;

use CodeIgniter\Model;

class EventExcuseModel extends Model
{
    protected $table = 'event_excuses';
    protected $allowedFields = ['event_id', 'user_id', 'title', 'reason', 'file_path', 'created_at'];

    public function getAllExcuses()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    public function saveExcuse($data)
    {
        $this->insert($data);
        return $this->insertID();
    }

    public function getExcusesByOrganizationId($organizationId)
    {
        return $this->where('organization_id', $organizationId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

}
