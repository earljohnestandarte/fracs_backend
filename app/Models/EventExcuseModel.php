<?php

namespace App\Models;

use CodeIgniter\Model;

class EventExcuseModel extends Model
{
    protected $table = 'event_excuses';
    protected $allowedFields = ['event_id', 'user_id', 'title', 'reason', 'file_path','status', 'created_at', 'timestamp', 'status_id', 'remarks', 'attachments', 'recorded_by'];

    public function findAllExcuses()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    public function insertExcuse($data)
    {
        $this->insert($data);
        return $this->insertID();
    }

    public function findExcusesByOrganizationId($organizationId)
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


    public function findExcusesByStudentId($studentId)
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

    public function updateExcuseStatus($excuseId, $status)
    {
        return $this->update($excuseId, ['status' => $status]);
    }

    
    public function findExcuseById($excuseId)
    {
        return $this->db->table('event_excuses ee')
            ->select('ee.*, u.email, e.title AS event_title, e.organization_id')
            ->join('users u', 'u.id = ee.user_id', 'left')
            ->join('events e', 'e.id = ee.event_id', 'left')
            ->where('ee.id', $excuseId)
            ->get()
            ->getRowArray();
    }
    
    public function insertAttendanceFromExcuse($excuse, $recordedBy)
    {
        $db = \Config\Database::connect();

        // Get Excused legend for the user's organization
        $legend = $db->table('legends')
            ->where('organization_id', $excuse['organization_id'])
            ->where('value', 'E')
            ->get()
            ->getRowArray();

        if (!$legend) {
            throw new \Exception("Excused legend not found for organization.");
        }

        $attendanceData = [
            'user_id' => $excuse['user_id'],
            'event_id' => $excuse['event_id'],
            'status_id' => $legend['id'],
            'remarks' => $excuse['reason'],
            'attachments' => $excuse['file_path'],
            'recorded_by' => $recordedBy, 
        ];

        return $db->table('attendances')->insert($attendanceData);
    }

    // Delete an excuse by ID
    public function deleteExcuseById($excuseId)
    {
        return $this->delete($excuseId);
    }



}
