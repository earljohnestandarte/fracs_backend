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
        return $this->select('
                event_excuses.id,
                event_excuses.event_id,
                events.title AS event_title,
                event_excuses.user_id,
                users.email AS email,
                event_excuses.title,
                event_excuses.reason,
                event_excuses.file_path,
                event_excuses.status,
                event_excuses.created_at
            ')
            ->join('events', 'events.id = event_excuses.event_id', 'left')
            ->join('users', 'users.id = event_excuses.user_id', 'left')
            ->where('events.organization_id', $organizationId)
            ->orderBy('event_excuses.created_at', 'DESC')
            ->findAll();
    }


    public function getExcuseByStudentId($studentId)
    {
        return $this->select('
                event_excuses.id,
                event_excuses.event_id,
                event_excuses.user_id,      
                event_excuses.title,
                event_excuses.reason,
                event_excuses.status,
                event_excuses.file_path,
                event_excuses.created_at,
                users.email AS email,
                events.title AS event_title
            ')
            ->join('events', 'events.id = event_excuses.event_id', 'left')
            ->join('users', 'users.id = event_excuses.user_id', 'left')
            ->where('event_excuses.user_id', $studentId)
            ->findAll();
    }

    public function approveExcuse($excuseId)
    {
        return $this->update($excuseId, ['status' => 'approved']);
    }
    


}
